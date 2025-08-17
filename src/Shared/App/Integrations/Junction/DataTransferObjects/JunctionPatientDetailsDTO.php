<?php

declare(strict_types=1);

namespace Lightit\Shared\App\Integrations\Junction\DataTransferObjects;

final readonly class JunctionPatientDetailsDTO
{
    public function __construct(
        public string $firstName,
        public string $lastName,
        public string $dob,
        public string $gender,
        public string $phoneNumber,
        public string $email,
    ) {
    }
}
