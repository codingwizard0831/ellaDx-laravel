<?php

declare(strict_types=1);

namespace Lightit\Fifty410\IntakeForms\Domain\DataTransferObjects;

use Illuminate\Support\Carbon;

final readonly class PersonalInfoDTO
{
    public function __construct(
        public string $firstName,
        public string $lastName,
        public Carbon $dob,
        public string $phoneNumber,
        public string $gender,
        public string $email,
    ) {
    }
}
