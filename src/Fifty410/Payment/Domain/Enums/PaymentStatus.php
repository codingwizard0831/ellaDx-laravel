<?php

declare(strict_types=1);

namespace Lightit\Fifty410\Payment\Domain\Enums;

enum PaymentStatus: string
{
    case Pending = 'pending';
    case Paid = 'paid';
    case Failed = 'failed';
    case Cancelled = 'cancelled';
}
