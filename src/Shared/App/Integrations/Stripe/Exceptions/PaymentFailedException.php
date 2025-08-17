<?php

declare(strict_types=1);

namespace Lightit\Shared\App\Integrations\Stripe\Exceptions;

use Exception;

class PaymentFailedException extends Exception
{
    public function __construct(
        string $message = 'Payment failed',
        Exception|null $previous = null,
    ) {
        parent::__construct($message, 0, $previous);
    }
}
