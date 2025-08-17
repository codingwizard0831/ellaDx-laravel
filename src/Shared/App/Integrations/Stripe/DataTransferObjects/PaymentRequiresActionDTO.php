<?php

declare(strict_types=1);

namespace Lightit\Shared\App\Integrations\Stripe\DataTransferObjects;

final readonly class PaymentRequiresActionDTO
{
    public function __construct(
        public string $paymentIntentId,
        public string $clientSecret,
    ) {
    }
}
