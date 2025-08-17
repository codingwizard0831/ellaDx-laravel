<?php

declare(strict_types=1);

namespace Lightit\Fifty410\Payment\Domain\Actions;

use Lightit\Fifty410\Payment\Domain\Contracts\PaymentEventDtoInterface;

interface PaymentEventActionInterface
{
    /**
     * @param PaymentEventDtoInterface<mixed> $dto
     */
    public function execute(PaymentEventDtoInterface $dto): mixed;
}
