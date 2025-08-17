<?php

declare(strict_types=1);

namespace Lightit\Shared\Domain\DataTransferObjects\Junction;

use Illuminate\Support\Carbon;
use Lightit\Shared\Domain\Enums\JunctionWalkInStatus;

final readonly class JunctionOrderEventDTO
{
    public function __construct(
        public int $id,
        public JunctionWalkInStatus|string $status,
        public Carbon $createdAt,
    ) {
    }
}
