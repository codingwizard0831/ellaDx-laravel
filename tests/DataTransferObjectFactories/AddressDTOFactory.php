<?php

declare(strict_types=1);

namespace Tests\DataTransferObjectFactories;

use Lightit\Fifty410\Patients\Domain\DataTransferObjects\AddressDTO;

/**
 * @phpstan-type State array{
 *   id?: string,
 *   street?: string,
 *   city?: string,
 *   state?: string,
 *   zipCode?: string,
 *   country?: string,
 *   apartmentUnit?: string,
 * }
 */
abstract class AddressDTOFactory
{
    /**
     * @param State $attributes
     */
    public static function make(array $attributes = []): AddressDTO
    {
        /** @var string $state */
        $state = $attributes['state'] ?? fake()->randomElement(self::licensedStates());

        return new AddressDTO(
            id: $attributes['id'] ?? fake()->uuid(),
            street: $attributes['street'] ?? fake()->streetAddress,
            city: $attributes['city'] ?? fake()->city,
            state: $state,
            zipCode: $attributes['zipCode'] ?? fake()->postcode,
            country: $attributes['country'] ?? fake()->country,
            apartmentUnit: $attributes['apartmentUnit'] ?? fake()->streetSuffix
        );
    }

    private static function licensedStates(): array
    {
        return [
            'AZ', 'CA', 'CO', 'CT', 'DE', 'FL', 'GA', 'IA', 'ID', 'IL', 'KS', 'KY', 'LA', 'MD', 'MI', 'MT', 'NC', 'ND', 'NE', 'NH', 'NJ', 'NM', 'NV', 'OH', 'OK', 'OR', 'SD', 'TN', 'TX', 'UT', 'VA', 'VT', 'WA', 'WV', 'WY',
        ];
    }
}
