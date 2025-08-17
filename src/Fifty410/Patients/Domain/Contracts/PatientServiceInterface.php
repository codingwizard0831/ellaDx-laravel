<?php

declare(strict_types=1);

namespace Lightit\Fifty410\Patients\Domain\Contracts;

use Lightit\Fifty410\Patients\Domain\DataTransferObjects\CreatePatientDTO;
use Lightit\Fifty410\Patients\Domain\DataTransferObjects\PatientDTO;
use Lightit\Fifty410\Patients\Domain\DataTransferObjects\UpdatePatientDTO;

interface PatientServiceInterface
{
    /**
     * @return array<PatientDTO>
     */
    public function listPatients(int $offset, int $size): array;

    public function countPatients(): int;

    public function createPatient(CreatePatientDTO $createPatientDTO): PatientDTO;

    public function getById(string $id): PatientDTO|null;

    public function updatePatient(UpdatePatientDTO $updatePatientDTO): PatientDTO;

    public function getByEmail(string $email): PatientDTO|null;
}
