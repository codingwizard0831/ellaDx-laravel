<?php

declare(strict_types=1);

namespace Lightit\Shared\Domain\DataTransferObjects\Stripe;

use Lightit\Shared\Domain\Enums\StripeEventTypes;

final readonly class StripeWebhookDTO
{
    public function __construct(
        public string $id,
        public StripeEventTypes $type,
        public StripeObjectDTO $object,
    ) {
    }
}
