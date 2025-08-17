<?php

declare(strict_types=1);

namespace Lightit\Shared\Domain\Enums;

enum MedicationType: string
{
    case SEMAGLUTIDE = 'Semaglutide';
    case TIRZEPATIDE = 'Tirzepatide';
}
