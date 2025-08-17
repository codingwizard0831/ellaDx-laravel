<?php

declare(strict_types=1);

namespace Lightit\Fifty410\Patients\App\Jobs;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Bus\Dispatcher;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Database\Query\JoinClause;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Lightit\Fifty410\Patients\Domain\Contracts\PatientServiceInterface;
use Lightit\Fifty410\Patients\Domain\DataTransferObjects\PatientDTO;

final class InviteToPortalJob implements ShouldQueue
{
    use Dispatchable;
    use InteractsWithQueue;
    use Queueable;
    use SerializesModels;

    protected int $pageSize = 500;

    public function __construct(private readonly int $pageOffset)
    {
    }

    public function handle(
        PatientServiceInterface $patientServiceInterface,
        Dispatcher $dispatcher,
    ): void {
        $offset = $this->pageOffset;
        $size = $this->pageSize;

        /** @var Collection<string, PatientDTO> $allPatients */
        $allPatients = collect();

        /** @var Collection<string, boolean> $patientsByEmail */
        $patientsByEmail = collect();

        $patients = $patientServiceInterface->listPatients($offset, $size);

        foreach ($patients as $patient) {
            if (! $patientsByEmail->has($patient->email)) {
                $allPatients->put($patient->id, $patient);
                $patientsByEmail->put($patient->email, true);
            }
        }

        Log::info('Found ' . count($allPatients) . ' unique patients - Offset: ' . $offset);

        $patientsToInvite = $this->findPatientsNotInDatabase($allPatients);

        Log::info('Found ' . count($patientsToInvite) . ' patients not in the database - Offset: ' . $offset);

        foreach ($patientsToInvite as $patient) {
            $dispatcher->dispatch(new SendSetUpAccountEmailsJob($patient));
        }
    }

    /**
     * @param Collection<string, PatientDTO> $allPatients
     *
     * @return Collection<string, PatientDTO>
     */
    private function findPatientsNotInDatabase(Collection $allPatients): Collection
    {
        $ehrIds = $allPatients->pluck('id')->toArray();
        $emails = $allPatients->pluck('email')->toArray();

        /**
         * @var Collection<int, array{ehr_not_in_database: string}> $results
         */
        $results = DB::table(
            DB::raw("(SELECT unnest(ARRAY['" . implode("','", $ehrIds) . "']::text[]) AS ehr_id,
             unnest(ARRAY['" . implode("','", $emails) . "']::text[]) AS email) as healthie_patients")
        )
            ->leftJoin('patients as database_patient', function (JoinClause $join) {
                $join->on('database_patient.ehr_id', '=', 'healthie_patients.ehr_id')
                    ->orOn('database_patient.email', '=', 'healthie_patients.email');
            })
            ->whereNull('database_patient.id')
            ->whereNull('database_patient.email')
            ->select('healthie_patients.ehr_id as ehr_not_in_database')
            ->get();

        /**
         * @var array<string> $ehrNotInDatabase
         */
        $ehrNotInDatabase = $results->pluck('ehr_not_in_database')->toArray();

        return $allPatients->only($ehrNotInDatabase);
    }
}
