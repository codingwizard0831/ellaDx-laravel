<?php

declare(strict_types=1);

namespace Lightit\Shared\Domain\DataTransferObjects\Stripe;

final readonly class StripeObjectDTO
{
    public function __construct(
        public string $id,
        public int $amountInCents,
        public string $status,
        public array $metadata,
    ) {
    }
}
