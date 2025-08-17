<?php

declare(strict_types=1);

namespace Lightit\Shared\Domain\Enums;

enum StripeEventTypes: string
{
    case PaymentIntentSucceeded = 'payment_intent.succeeded';
}
