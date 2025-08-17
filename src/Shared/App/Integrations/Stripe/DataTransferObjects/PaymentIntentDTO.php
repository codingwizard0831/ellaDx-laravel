<?php

declare(strict_types=1);

namespace Lightit\Shared\App\Integrations\Stripe\DataTransferObjects;

final readonly class PaymentIntentDTO
{
    public function __construct(
        public string $id,
        public int $amountInCents,
    ) {
    }
}
