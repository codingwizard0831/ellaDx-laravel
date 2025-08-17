<?php

declare(strict_types=1);

namespace Lightit\Fifty410\Products\App\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;
use Lightit\Fifty410\Products\Domain\Models\Product;

/**
 * @mixin Product
 */
final class ProductResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'display_name' => $this->display_name,
            'price_in_cents' => $this->price_in_cents,
            'type' => new ProductTypeResource($this->whenLoaded('productType')),
        ];
    }
}
