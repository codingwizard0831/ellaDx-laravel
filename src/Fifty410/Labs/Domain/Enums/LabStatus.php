<?php

declare(strict_types=1);

namespace Lightit\Fifty410\Labs\Domain\Enums;

enum LabStatus: string
{
    case Received = 'received';
    case InProgress = 'in_progress';
    case Completed = 'completed';
    case Cancelled = 'cancelled';
    case Failed = 'failed';
}
