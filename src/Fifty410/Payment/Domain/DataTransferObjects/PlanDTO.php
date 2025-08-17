<?php

declare(strict_types=1);

namespace Lightit\Fifty410\Payment\Domain\DataTransferObjects;

final class PlanDTO
{
    public function __construct(
        public string $id,
        public string $name,
        public int $priceInCents,
        public bool $active,
    ) {
    }
}
