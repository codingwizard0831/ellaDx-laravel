<?php

declare(strict_types=1);

namespace Lightit\Fifty410\Payment\Domain\Contracts;

use Lightit\Fifty410\Payment\Domain\Enums\StripeEventType;

/**
 * @template TData
 */
interface PaymentEventDtoInterface
{
    /**
     * @return TData
     */
    public function getData();

    public function getType(): StripeEventType;
}
