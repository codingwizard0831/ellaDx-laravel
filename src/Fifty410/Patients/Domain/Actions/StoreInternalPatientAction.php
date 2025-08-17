<?php

declare(strict_types=1);

namespace Lightit\Fifty410\Patients\Domain\Actions;

use Illuminate\Contracts\Events\Dispatcher;
use Lightit\Fifty410\Authentication\Domain\Actions\SendChangePasswordEmailAction;
use Lightit\Fifty410\Patients\Domain\Contracts\PatientServiceInterface;
use Lightit\Fifty410\Patients\Domain\DataTransferObjects\PatientDTO;
use Lightit\Fifty410\Patients\Domain\Events\PatientCreatedEvent;
use Lightit\Fifty410\Patients\Domain\Models\Patient;

final readonly class StoreInternalPatientAction
{
    public function __construct(
        private Dispatcher $dispatcher,
        private PatientServiceInterface $ehrService,
        private SendChangePasswordEmailAction $setPassword,
    ) {
    }

    public function execute(string $ehrPatientId): Patient
    {
        /** @var PatientDTO $patientDto */
        $patientDto = $this->ehrService->getById($ehrPatientId);

        /** @var Patient $patient */
        $patient = Patient::firstOrCreate([
            'ehr_id' => $ehrPatientId,
            'email' => $patientDto->email,
        ]);

        if ($patient->wasRecentlyCreated) {
            $this->dispatcher->dispatch(new PatientCreatedEvent($ehrPatientId));
            $this->setPassword->execute($patient->email);
        }

        return $patient;
    }
}
