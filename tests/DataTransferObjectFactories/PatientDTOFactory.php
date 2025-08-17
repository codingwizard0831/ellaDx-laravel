<?php

declare(strict_types=1);

namespace Tests\DataTransferObjectFactories;

use Lightit\Fifty410\Patients\Domain\DataTransferObjects\PatientDTO;
use Lightit\Fifty410\Patients\Domain\Enums\Gender;

/**
 * @phpstan-import-type State from AddressDTOFactory
 */
abstract class PatientDTOFactory
{
    /**
     * @param array{
     *     id?: string,
     *     email?: string,
     *     firstName?: string,
     *     lastName?: string,
     *     fullName?: string,
     *     dateOfBirth?: string,
     *     gender?: Gender,
     *     phoneNumber?: string,
     *     address?: State
     * } $attributes
     */
    public static function make(array $attributes = []): PatientDTO
    {
        $firstName = fake()->firstName;
        $lastName = fake()->lastName;

        /** @var Gender $gender */
        $gender = fake()->randomElement(Gender::cases());

        return new PatientDTO(
            id: $attributes['id'] ?? fake()->uuid(),
            email: $attributes['email'] ?? fake()->safeEmail,
            firstName: $attributes['firstName'] ?? $firstName,
            lastName: $attributes['lastName'] ?? $lastName,
            fullName: $attributes['fullName'] ?? "$firstName $lastName",
            dateOfBirth: $attributes['dateOfBirth'] ?? fake()->date('Y-m-d'),
            gender: $attributes['gender']->value ?? $gender->value,
            phoneNumber: $attributes['dateOfBirth'] ?? fake()->phoneNumber,
            address: AddressDTOFactory::make($attributes['address'] ?? []),
        );
    }
}
