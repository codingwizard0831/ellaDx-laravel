<?php

declare(strict_types=1);

namespace Lightit\Shared\Domain\DataTransferObjects\Junction;

final readonly class JunctionWalkInTestDataDTO
{
    public function __construct(
        public string $id,
    ) {
    }
}
