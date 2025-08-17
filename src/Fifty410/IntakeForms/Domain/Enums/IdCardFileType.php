<?php

declare(strict_types=1);

namespace Lightit\Fifty410\IntakeForms\Domain\Enums;

enum IdCardFileType: string
{
    case Jpg = 'jpg';
    case Jpeg = 'jpeg';
    case Png = 'png';
}
