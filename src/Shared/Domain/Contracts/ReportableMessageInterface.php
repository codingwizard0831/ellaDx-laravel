<?php

declare(strict_types=1);

namespace Lightit\Shared\Domain\Contracts;

use Lightit\Fifty410\Orders\Domain\DataTransferObjects\ErrorDTO;

interface ReportableMessageInterface
{
    public function getError(): ErrorDTO;
}
