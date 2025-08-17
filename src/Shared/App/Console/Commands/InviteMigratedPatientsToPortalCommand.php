<?php

declare(strict_types=1);

namespace Lightit\Shared\App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Contracts\Bus\Dispatcher;
use Illuminate\Support\Facades\Log;
use Lightit\Fifty410\Patients\App\Jobs\InviteToPortalJob;
use Lightit\Fifty410\Patients\Domain\Contracts\PatientServiceInterface;

final class InviteMigratedPatientsToPortalCommand extends Command
{
    /**
     * @var string
     */
    protected $signature = 'patients:invite-to-portal';

    /**
     * @var string
     */
    protected $description = 'Invite migrated patients to the portal';

    public function handle(PatientServiceInterface $patientService, Dispatcher $dispatcher): void
    {
        $totalPatients = $patientService->countPatients();

        Log::info("Total patients: {$totalPatients}");

        $chunkSize = 500;

        $totalJobs = ceil($totalPatients / $chunkSize);

        for ($i = 0; $i < $totalJobs; $i++) {
            $offset = $i * $chunkSize;
            $dispatcher->dispatch(new InviteToPortalJob($offset));
        }
    }
}
