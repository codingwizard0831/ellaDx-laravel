<?php

declare(strict_types=1);

namespace Lightit\Shared\Domain\Enums;

enum JunctionOrderEvents: string
{
    case OrderCreated = 'labtest.order.created';
    case OrderUpdated = 'labtest.order.updated';
}
