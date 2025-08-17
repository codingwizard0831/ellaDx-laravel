<?php

declare(strict_types=1);

namespace Lightit\Fifty410\IntakeForms\Domain\DataTransferObjects;

final readonly class ShippingAddressDTO
{
    public function __construct(
        public string $street,
        public string|null $apt,
        public string $zipCode,
        public string $city,
        public string $state,
    ) {
    }
}
