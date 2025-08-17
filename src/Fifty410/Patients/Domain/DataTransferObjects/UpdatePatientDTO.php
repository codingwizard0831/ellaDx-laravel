<?php

declare(strict_types=1);

namespace Lightit\Fifty410\Patients\Domain\DataTransferObjects;

use Illuminate\Support\Carbon;
use Lightit\Fifty410\Patients\Domain\Enums\Gender;

final readonly class UpdatePatientDTO
{
    public function __construct(
        public string $id,
        public string $firstName,
        public string $lastName,
        public string $phoneNumber,
        public Carbon $dateOfBirth,
        public Gender $gender,
        public AddressDTO $address,
    ) {
    }
}
