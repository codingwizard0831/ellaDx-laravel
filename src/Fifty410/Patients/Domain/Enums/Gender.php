<?php

declare(strict_types=1);

namespace Lightit\Fifty410\Patients\Domain\Enums;

enum Gender: string
{
    case Male = 'Male';
    case Female = 'Female';

    public static function values(): array
    {
        return array_map(fn ($case) => $case->value, self::cases());
    }
}
