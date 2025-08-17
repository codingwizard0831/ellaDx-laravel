<?php

declare(strict_types=1);

namespace Lightit\Fifty410\Labs\App\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;
use Lightit\Fifty410\Labs\Domain\Models\Lab;
use Lightit\Fifty410\Payment\App\Resources\PaymentResource;
use Lightit\Fifty410\Products\App\Resources\ProductResource;

/**
 * @mixin Lab
 */
final class LabResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'status' => $this->status->value,
            'product' => new ProductResource($this->whenLoaded('product')),
            'payment' => new PaymentResource($this->whenLoaded('payment')),
            'has_requisition' => $this->has_requisition,
            'created_at' => $this->created_at->toIso8601String(),
            'updated_at' => $this->updated_at->toIso8601String(),
        ];
    }
}
