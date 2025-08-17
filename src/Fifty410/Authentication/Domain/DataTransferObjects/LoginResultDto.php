<?php

declare(strict_types=1);

namespace Lightit\Fifty410\Authentication\Domain\DataTransferObjects;

use Lightit\Fifty410\Patients\Domain\DataTransferObjects\PatientDTO;

final readonly class LoginResultDto
{
    public function __construct(
        public string $accessToken,
        public string $tokenType,
        public int $expiresIn,
        public PatientDTO $patient,
    ) {
    }
}
