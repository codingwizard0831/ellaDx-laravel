<?php

declare(strict_types=1);

namespace Lightit\Fifty410\Payment\Domain\DataTransferObjects;

final readonly class PaymentRequestDTO
{
    /**
     * @param array<string, string|int|bool|null> $metadata
     */
    public function __construct(
        public array $metadata,
        public string $priceId,
    ) {
    }
}
