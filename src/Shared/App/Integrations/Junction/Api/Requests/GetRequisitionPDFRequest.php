<?php

declare(strict_types=1);

namespace Lightit\Shared\App\Integrations\Junction\Api\Requests;

use Saloon\Enums\Method;
use Saloon\Http\Request;

final class GetRequisitionPDFRequest extends Request
{
    protected Method $method = Method::GET;

    public function __construct(
        public string $orderId,
    ) {
    }

    public function resolveEndpoint(): string
    {
        return "/order/{$this->orderId}/requisition/pdf";
    }
}
