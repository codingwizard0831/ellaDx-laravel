<?php

declare(strict_types=1);

namespace Lightit\Fifty410\Patients\Domain\DataTransferObjects;

final readonly class CreatePatientDTO
{
    public function __construct(
        public string $email,
        public string $firstName,
        public string $lastName,
        public string $dateOfBirth,
        public string $gender,
        public string $phoneNumber,
        public CreateAddressDTO $address,
        public string $dietitianId,
    ) {
    }
}
