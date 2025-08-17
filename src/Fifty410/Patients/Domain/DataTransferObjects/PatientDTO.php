<?php

declare(strict_types=1);

namespace Lightit\Fifty410\Patients\Domain\DataTransferObjects;

final readonly class PatientDTO
{
    public function __construct(
        public string $id,
        public string $email,
        public string $firstName,
        public string $lastName,
        public string $fullName,
        public string|null $dateOfBirth,
        public string|null $gender,
        public string|null $phoneNumber,
        public AddressDTO|null $address = null,
        public string|null $recordIdentifier = null,
    ) {
    }

    /**
     * @description Send a notification to the patient's email address.'
     */
    public function routeNotificationFor(): string
    {
        return $this->email;
    }
}
