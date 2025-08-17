<?php

declare(strict_types=1);

namespace Lightit\Fifty410\Patients\Domain\Actions;

use Lightit\Fifty410\Patients\Domain\Contracts\PatientServiceInterface;
use Lightit\Fifty410\Patients\Domain\DataTransferObjects\PatientDTO;

final readonly class GetPatientAction
{
    public function __construct(
        private PatientServiceInterface $patientService,
    ) {
    }

    public function execute(string $ehrPatientId): PatientDTO|null
    {
        return $this->patientService->getById($ehrPatientId);
    }
}
