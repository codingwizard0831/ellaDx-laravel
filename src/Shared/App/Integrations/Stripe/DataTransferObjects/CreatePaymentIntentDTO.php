<?php

declare(strict_types=1);

namespace Lightit\Shared\App\Integrations\Stripe\DataTransferObjects;

final readonly class CreatePaymentIntentDTO
{
    public function __construct(
        public string $confirmationTokenId,
        public int $amountInCents,
        public string $currency = 'usd',
        public array $metadata = [],
        public string|null $description = null,
        public string|null $returnUrl = null,
    ) {
    }
}
