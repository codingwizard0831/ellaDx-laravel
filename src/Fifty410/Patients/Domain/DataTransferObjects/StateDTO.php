<?php

declare(strict_types=1);

namespace Lightit\Fifty410\Patients\Domain\DataTransferObjects;

final readonly class StateDTO
{
    public function __construct(
        public string $code,
    ) {
    }
}
