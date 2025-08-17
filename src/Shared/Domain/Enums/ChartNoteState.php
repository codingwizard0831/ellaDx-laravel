<?php

declare(strict_types=1);

namespace Lightit\Shared\Domain\Enums;

enum ChartNoteState: string
{
    case Created = 'created';
    case Signed = 'signed';
    case Locked = 'locked';
    case Deleted = 'deleted';
}
