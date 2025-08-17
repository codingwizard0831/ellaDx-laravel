<?php

declare(strict_types=1);

namespace Lightit\Shared\App\Integrations\Healthie;

use GraphQL\Query;
use Lightit\Fifty410\Patients\Domain\DataTransferObjects\AddressDTO;
use Lightit\Fifty410\Patients\Domain\DataTransferObjects\PatientDTO;

/**
 * @phpstan-import-type HealthieLocation from EHRPatientService
 * @phpstan-import-type HealthieUser from EHRPatientService
 */
trait InteractWithPatientDto
{
    public function patientFields(): array
    {
        return [
            'id',
            'email',
            'first_name',
            'last_name',
            'full_name',
            'dob',
            'gender',
            'phone_number',
            'record_identifier',
            (new Query('location'))
                ->setSelectionSet($this->locationFields()),
        ];
    }

    public function minimalPatientFields(): array
    {
        return [
            'id',
            'email',
            'first_name',
            'last_name',
            'full_name',
        ];
    }

    /** @param  HealthieUser  $data */
    protected function toPatientDto(array $data): PatientDTO
    {
        $address = isset($data['location']) ? $this->toAddressDTO($data['location']) : null;

        return new PatientDTO(
            id: $data['id'],
            email: $data['email'],
            firstName: $data['first_name'],
            lastName: $data['last_name'],
            fullName: $data['full_name'],
            dateOfBirth: $data['dob'] ?? null,
            gender: $data['gender'] ?? null,
            phoneNumber: $data['phone_number'] ?? null,
            address: $address,
            recordIdentifier: $data['record_identifier'] ?? null,
        );
    }

    protected function locationFields(): array
    {
        return [
            'id',
            'city',
            'country',
            'line1',
            'line2',
            'state',
            'zip',
        ];
    }

    protected function messageFields(): array
    {
        return [
            'message',
            'field',
        ];
    }

    /**
     * @param HealthieLocation $data
     */
    protected function toAddressDTO(array $data): AddressDTO
    {
        return new AddressDTO(
            id: $data['id'],
            street: $data['line1'],
            city: $data['city'],
            state: $data['state'],
            zipCode: $data['zip'],
            country: $data['country'] ?? 'US',
            apartmentUnit: $data['line2'],
        );
    }
}
