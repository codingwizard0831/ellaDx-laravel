<?php

declare(strict_types=1);


namespace Lightit\Shared\Domain\DataTransferObjects\Junction;

use Illuminate\Support\Collection;

final readonly class JunctionOrderDataDTO
{
    public function __construct(
        public string $id,
        public JunctionLabTestDTO $labTest,
        public JunctionOrderDetailsDTO $details,
        /** @var Collection<int, JunctionOrderEventDTO> */
        public Collection $events,
    ) {
    }
}
