<?php

declare(strict_types=1);

namespace Lightit\Fifty410\Products\App\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;
use Lightit\Fifty410\Products\Domain\Models\ProductType;

/**
 * @mixin ProductType
 */
final class ProductTypeResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'category' => $this->category->value,
            'description' => $this->description,
            'starting_price' => $this->whenLoaded('products', fn () => $this->products->min('price_in_cents')),
        ];
    }
}
