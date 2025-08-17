<?php

declare(strict_types=1);

namespace Lightit\Fifty410\IntakeForms\App\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;
use Lightit\Shared\App\Integrations\Stripe\DataTransferObjects\PaymentRequiresActionDTO;

/**
 * @property PaymentRequiresActionDTO $resource
 */
final class PaymentRequiresActionResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'client_secret' => $this->resource->clientSecret,
        ];
    }
}
