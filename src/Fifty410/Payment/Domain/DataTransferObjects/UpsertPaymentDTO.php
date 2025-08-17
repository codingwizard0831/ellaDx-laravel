<?php

declare(strict_types=1);

namespace Lightit\Fifty410\Payment\Domain\DataTransferObjects;

use Lightit\Fifty410\Labs\Domain\Models\Lab;
use Lightit\Fifty410\Payment\Domain\Enums\PaymentStatus;

final readonly class UpsertPaymentDTO
{
    public function __construct(
        public string $externalId,
        public Lab $payable,
        public PaymentStatus $status,
        public int $amountInCents,
    ) {
    }
}
