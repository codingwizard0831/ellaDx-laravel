<?php

declare(strict_types=1);


namespace Lightit\Shared\Domain\DataTransferObjects\Junction;

final readonly class JunctionLabTestDTO
{
    public function __construct(
        public string $name,
        public string $method,
    ) {
    }
}
