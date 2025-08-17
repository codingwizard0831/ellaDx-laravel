<?php

declare(strict_types=1);

namespace Lightit\Shared\App\Integrations\Junction\DataTransferObjects;

final readonly class JunctionPatientAddressDTO
{
    public function __construct(
        public string $firstLine,
        public string $city,
        public string $state,
        public string $zipCode,
        public string|null $secondLine,
        public string $country = 'US',
    ) {
    }
}
