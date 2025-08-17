<?php

declare(strict_types=1);

namespace Lightit\Fifty410\Orders\Domain\Enums;

enum ErrorType: string
{
    case System = 'system_error';
    case FormatValidation = 'format_error';
}
