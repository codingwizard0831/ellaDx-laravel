<?php

declare(strict_types=1);

namespace Lightit\Shared\Domain\DataTransferObjects;

use Lightit\Fifty410\Patients\Domain\DataTransferObjects\AddressDTO;

final readonly class ProviderDTO
{
    public function __construct(
        public string $id,
        public string $firstName,
        public string $lastName,
        public string $email,
        public string $phoneNumber,
        public string $npi,
        public AddressDTO $address,
    ) {
    }
}
