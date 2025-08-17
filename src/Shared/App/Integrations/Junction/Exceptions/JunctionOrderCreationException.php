<?php

declare(strict_types=1);

namespace Lightit\Shared\App\Integrations\Junction\Exceptions;

use Exception;

final class JunctionOrderCreationException extends Exception
{
    public function __construct(
        string $message = 'Junction order creation FAILED requires manual intervention',
        Exception|null $previous = null,
    ) {
        parent::__construct($message, 0, $previous);
    }
}
