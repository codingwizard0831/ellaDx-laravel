<?php

declare(strict_types=1);

namespace Lightit\Fifty410\Labs\Domain\DataTransferObjects;

final readonly class CreateLabDTO
{
    public function __construct(
        public string $externalId,
        public int $patientId,
        public string $labName,
    ) {
    }
}
