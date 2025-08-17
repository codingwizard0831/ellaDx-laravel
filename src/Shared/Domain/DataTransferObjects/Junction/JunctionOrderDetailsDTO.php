<?php

declare(strict_types=1);

namespace Lightit\Shared\Domain\DataTransferObjects\Junction;

use Lightit\Shared\Domain\Enums\JunctionTestType;

final readonly class JunctionOrderDetailsDTO
{
    public function __construct(
        public JunctionTestType $type,
        public JunctionWalkInTestDataDTO|array $data,
    ) {
    }
}
