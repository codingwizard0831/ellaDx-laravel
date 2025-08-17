<?php

declare(strict_types=1);

namespace Lightit\Fifty410\Patients\Domain\Actions;

use Lightit\Fifty410\Patients\Domain\Contracts\PatientServiceInterface;
use Lightit\Fifty410\Patients\Domain\DataTransferObjects\AddressDTO;
use Lightit\Fifty410\Patients\Domain\DataTransferObjects\PatientDTO;
use Lightit\Fifty410\Patients\Domain\DataTransferObjects\UpdatePatientDTO;

final readonly class UpdatePatientAction
{
    public function __construct(
        private PatientServiceInterface $patientService,
    ) {
    }

    public function execute(
        UpdatePatientDTO $newPatientData,
    ): PatientDTO {
        /** @var PatientDTO $existingPatient*/
        $existingPatient = $this->patientService->getById($newPatientData->id);

        return $this->patientService->updatePatient(new UpdatePatientDTO(
            id: $existingPatient->id,
            firstName: $newPatientData->firstName,
            lastName: $newPatientData->lastName,
            dateOfBirth: $newPatientData->dateOfBirth,
            phoneNumber: $newPatientData->phoneNumber,
            gender: $newPatientData->gender,
            address: $existingPatient->address === null ?
            $newPatientData->address :
            new AddressDTO(
                id: $existingPatient->address->id,
                street: $newPatientData->address->street,
                city: $newPatientData->address->city,
                state: $newPatientData->address->state,
                zipCode: $newPatientData->address->zipCode,
                country: $newPatientData->address->country,
                apartmentUnit: $newPatientData->address->apartmentUnit,
            ),
        ));
    }
}
