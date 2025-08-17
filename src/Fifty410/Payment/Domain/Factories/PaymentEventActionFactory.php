<?php

declare(strict_types=1);

namespace Lightit\Fifty410\Payment\Domain\Factories;

use Illuminate\Support\Facades\App;
use Lightit\Fifty410\Payment\Domain\Actions\PaymentEventActionInterface;
use Lightit\Fifty410\Payment\Domain\Actions\StripePaymentCompletedAction;
use Lightit\Fifty410\Payment\Domain\Enums\StripeEventType;
use Lightit\Shared\App\Exceptions\InvalidActionException;

abstract class PaymentEventActionFactory
{
    public static function create(StripeEventType $stripeEventType): PaymentEventActionInterface
    {
        /** @var PaymentEventActionInterface $action */
        $action = match ($stripeEventType) {
            /** @phpstan-ignore-next-line */
            StripeEventType::PaymentCompleted => App::make(
                StripePaymentCompletedAction::class
            ),
            default => throw new InvalidActionException(),
        };
        
        return $action;
    }
}
