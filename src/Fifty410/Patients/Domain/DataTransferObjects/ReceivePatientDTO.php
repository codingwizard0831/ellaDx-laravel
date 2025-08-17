<?php

declare(strict_types=1);

namespace Lightit\Fifty410\Patients\Domain\DataTransferObjects;

final readonly class ReceivePatientDTO
{
    public function __construct(
        public string $email,
        public string $firstName,
        public string $lastName,
        public string|null $junctionId = null,
        public string|null $careglpId = null,
    ) {
    }
}
