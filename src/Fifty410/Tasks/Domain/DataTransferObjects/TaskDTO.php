<?php

declare(strict_types=1);

namespace Lightit\Fifty410\Tasks\Domain\DataTransferObjects;

final readonly class TaskDTO
{
    public function __construct(
        public string $id,
        public string|null $patientId,
        public string $providerId,
        public string $content,
        public bool $completed,
    ) {
    }
}
