<?php

declare(strict_types=1);

namespace Lightit\Shared\App\Exceptions;

use Exception;

final class JunctionRequestException extends Exception
{
    public function __construct(
        public string $detail,
        int $code = 400,
    ) {
        parent::__construct($detail, $code);
    }
}
