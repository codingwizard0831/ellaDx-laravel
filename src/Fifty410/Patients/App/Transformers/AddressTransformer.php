<?php

declare(strict_types=1);

namespace Lightit\Fifty410\Patients\App\Transformers;

use Flugg\Responder\Transformers\Transformer;
use Lightit\Fifty410\Patients\Domain\DataTransferObjects\AddressDTO;

final class AddressTransformer extends Transformer
{
    public function transform(AddressDTO $address): array
    {
        return [
            'street' => $address->street,
            'city' => $address->city,
            'state' => $address->state,
            'zipCode' => $address->zipCode,
            'country' => $address->country,
            'apartmentUnit' => $address->apartmentUnit,
        ];
    }
}
