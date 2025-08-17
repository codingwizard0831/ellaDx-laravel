<?php

declare(strict_types=1);

namespace Lightit\Fifty410\IntakeForms\App\Traits;

use Lightit\Fifty410\IntakeForms\Domain\DataTransferObjects\ShippingAddressDTO;

trait HasShippingAddress
{
    private const ZIP_CODE_PATTERN = '/^\d{5}(-\d{4})?$/';

    private const SHIPPING_ADDRESS = 'shipping_address.';

    public const STREET = self::SHIPPING_ADDRESS . 'street';

    public const APT = self::SHIPPING_ADDRESS . 'apt';

    public const ZIP_CODE = self::SHIPPING_ADDRESS . 'zip_code';

    public const CITY = self::SHIPPING_ADDRESS . 'city';

    public const STATE = self::SHIPPING_ADDRESS . 'state';

    public function shippingAddressRules(): array
    {
        return [
            self::STREET => ['required', 'string', 'max:255'],
            self::APT => ['nullable', 'string', 'max:255'],
            self::ZIP_CODE => ['required', 'string', 'regex:' . self::ZIP_CODE_PATTERN],
            self::CITY => ['required', 'string', 'max:255'],
            self::STATE => ['required', 'string'],
        ];
    }

    public function toShippingAddressDto(): ShippingAddressDTO
    {
        return new ShippingAddressDTO(
            street: $this->string(self::STREET)->toString(),
            apt: $this->stringOrNull(self::APT),
            zipCode: $this->string(self::ZIP_CODE)->toString(),
            city: $this->string(self::CITY)->toString(),
            state: $this->string(self::STATE)->toString(),
        );
    }

    private function stringOrNull(string $key): string|null
    {
        return $this->filled($key) ? $this->string($key)->toString() : null;
    }
}
