<?php

declare(strict_types=1);

namespace Lightit\Shared\App\Integrations\Healthie;

use GraphQL\Mutation;
use GraphQL\Query;
use GraphQL\Variable;
use Illuminate\Support\Facades\Config;
use Lightit\Fifty410\Patients\Domain\Contracts\PatientServiceInterface;
use Lightit\Fifty410\Patients\Domain\DataTransferObjects\CreateAddressDTO;
use Lightit\Fifty410\Patients\Domain\DataTransferObjects\CreatePatientDTO;
use Lightit\Fifty410\Patients\Domain\DataTransferObjects\PatientDTO;
use Lightit\Fifty410\Patients\Domain\DataTransferObjects\UpdatePatientDTO;

/**
 * @phpstan-type HealthieLocation array{id: string, city: string, country: string|null, line1: string, line2: string|null, state: string, zip: string}
 * @phpstan-type HealthieUser array{id: string, email: string, first_name: string, last_name:string, full_name:string, dob: string|null, gender: string|null, phone_number: string|null, location: HealthieLocation|null, record_identifier: string|null}
 */
final class EHRPatientService implements PatientServiceInterface
{
    use InteractWithPatientDto;

    public function __construct(
        protected HealthieClient $client,
    ) {
    }

    public function createPatient(CreatePatientDTO $createPatientDTO): PatientDTO
    {
        $createClientMutation = (new Mutation('createClient'))
            ->setVariables([new Variable('input', 'createClientInput', true)])
            ->setArguments(['input' => '$input'])
            ->setSelectionSet(
                [
                    (new Query('user'))->setSelectionSet($this->patientFields()),
                    (new Query('messages'))->setSelectionSet($this->messageFields()),
                ],
            );

        $input = [
            'first_name' => $createPatientDTO->firstName,
            'last_name' => $createPatientDTO->lastName,
            'email' => $createPatientDTO->email,
            'gender' => $createPatientDTO->gender,
            'phone_number' => $createPatientDTO->phoneNumber,
            'dob' => $createPatientDTO->dateOfBirth,
            'dietitian_id' => $createPatientDTO->dietitianId,
        ];

        $response = $this->client->makeRequest($createClientMutation, ['input' => $input, ], 'createClient');

        /** @var HealthieUser $patient */
        $patient = $response['user'];

        $patient['location'] = $this->createPatientAddress($patient['id'], $createPatientDTO->address);

        return $this->toPatientDto($patient);
    }

    public function updatePatient(UpdatePatientDTO $updatePatientDTO): PatientDTO
    {
        $updateClientMutation = (new Mutation('updateClient'))
            ->setVariables([new Variable('input', 'updateClientInput', true)])
            ->setArguments(['input' => '$input'])
            ->setSelectionSet(
                [
                    (new Query('user'))->setSelectionSet($this->patientFields()),
                    (new Query('messages'))->setSelectionSet($this->messageFields()),
                ],
            );

        $input = array_filter([
            'id' => $updatePatientDTO->id,
            'first_name' => $updatePatientDTO->firstName,
            'last_name' => $updatePatientDTO->lastName,
            'gender' => $updatePatientDTO->gender->value,
            'dob' => $updatePatientDTO->dateOfBirth->toDateString(),
            'phone_number' => $updatePatientDTO->phoneNumber,
            'location' => [
                'id' => $updatePatientDTO->address->id,
                'zip' => $updatePatientDTO->address->zipCode,
                'line1' => $updatePatientDTO->address->street,
                'line2' => $updatePatientDTO->address->apartmentUnit,
                'city' => $updatePatientDTO->address->city,
                'state' => $updatePatientDTO->address->state,
                'country' => $updatePatientDTO->address->country,
            ],
        ]);

        $response = $this->client->makeRequest($updateClientMutation, ['input' => $input, ], 'updateClient');

        /** @var HealthieUser $patient */
        $patient = $response['user'];

        return $this->toPatientDto($patient);
    }

    /**
     * @return HealthieLocation
     */
    private function createPatientAddress(string $userId, CreateAddressDTO $address): array
    {
        $mutation = (new Mutation('createLocation'))
            ->setVariables([new Variable('input', 'createLocationInput', true)])
            ->setArguments(['input' => '$input'])
            ->setSelectionSet([
                (new Query('location'))
                    ->setSelectionSet($this->locationFields()),
                (new Query('messages'))
                    ->setSelectionSet($this->messageFields()),
            ]);

        $input = [
            'city' => $address->city,
            'line1' => $address->street,
            'line2' => $address->apartmentUnit,
            'state' => $address->state,
            'zip' => $address->zipCode,
            'user_id' => $userId,
            'country' => $address->country,
        ];

        $response = $this->client->makeRequest($mutation, [
            'input' => $input,
        ], 'createLocation');

        /** @var HealthieLocation $address */
        $address = $response['location'];

        return $address;
    }

    /**
     * @return array<PatientDTO>
     */
    public function listPatients(int $offset, int $size): array
    {
        $pageSize = Config::string('services.healthie.page_size');

        $pageSize = (int) $pageSize;

        $query = new Query();

        $queries = [];

        $currentOffset = $offset;
        $totalFetched = 0;

        while (true) {
            $queries[] = (new Query('users'))
                ->setArguments([
                    'should_paginate' => true,
                    'active_status' => 'active',
                    'page_size' => $pageSize,
                    'offset' => $currentOffset,
                ])
                ->setSelectionSet($this->minimalPatientFields())
                ->setAlias("users_{$currentOffset}");

            $currentOffset += $pageSize;

            $totalFetched += $pageSize;

            if ($totalFetched >= $size) {
                break;
            }
        }

        $query->setSelectionSet($queries);

        /**
         * @var array<int, HealthieUser> $allPatients
         */
        $allPatients = [];

        /**
         * @var array<int, HealthieUser> $patients
         */
        $patients = $this->client->makeRequest($query);

        foreach ($patients as $users) {
            /** @var array<int, HealthieUser> $allPatients */
            $allPatients = array_merge($allPatients, $users);
        }

        return array_map(fn ($patient) => $this->toPatientDto($patient), $allPatients);
    }

    public function countPatients(): int
    {
        $query = (new Query('usersCount'))
            ->setArguments([
                'active_status' => 'active',
            ]);

        /** @var int $usersCount */
        $usersCount = $this->client->makeRequest($query)['usersCount'];

        return $usersCount;
    }

    public function getById(string $id): PatientDTO|null
    {
        $query = (new Query('user'))
            ->setArguments([
                'id' => $id,
            ])
            ->setSelectionSet($this->patientFields());

        /** @var HealthieUser|null $patient */
        $patient = $this->client->makeRequest($query)['user'];

        return ! is_null($patient) ? $this->toPatientDto($patient) : null;
    }

    public function getByEmail(string $email): PatientDTO|null
    {
        $query = (new Query('users'))
            ->setArguments([
                'keywords' => $email,
            ])
            ->setSelectionSet($this->patientFields());

        /** @var HealthieUser[] $patient */
        $patient = $this->client->makeRequest($query)['users'];

        return ! empty($patient) ? $this->toPatientDto($patient[0]) : null;
    }
}
