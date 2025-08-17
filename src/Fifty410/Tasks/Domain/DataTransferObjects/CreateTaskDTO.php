<?php

declare(strict_types=1);

namespace Lightit\Fifty410\Tasks\Domain\DataTransferObjects;

final readonly class CreateTaskDTO
{
    public function __construct(
        public string|null $patientId,
        public string $content,
        public string $providerId,
    ) {
    }
}
