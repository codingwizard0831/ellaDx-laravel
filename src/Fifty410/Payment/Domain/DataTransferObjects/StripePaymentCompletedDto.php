<?php

declare(strict_types=1);

namespace Lightit\Fifty410\Payment\Domain\DataTransferObjects;

use Lightit\Fifty410\Payment\Domain\Contracts\PaymentEventDtoInterface;
use Lightit\Fifty410\Payment\Domain\Enums\StripeEventType;

/**
 * @link https://docs.stripe.com/api/events/types#checkout_session_object
 *
 * @template TData of array
 *
 * @phpstan-implements PaymentEventDtoInterface<TData>
 */
final readonly class StripePaymentCompletedDto implements PaymentEventDtoInterface
{
    /**
     * @param TData $data
     */
    public function __construct(public StripeEventType $type, public mixed $data)
    {
    }

    /**
     * @return TData & array
     */
    public function getData(): array
    {
        return $this->data;
    }

    public function getType(): StripeEventType
    {
        return $this->type;
    }
}
