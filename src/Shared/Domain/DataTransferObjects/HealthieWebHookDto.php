<?php

declare(strict_types=1);

namespace Lightit\Shared\Domain\DataTransferObjects;

use Lightit\Shared\Domain\Enums\HealthieEventType;

final readonly class HealthieWebHookDto
{
    public function __construct(
        public string $resourceId,
        public string $resourceIdType,
        public HealthieEventType $eventType,
        public array|null $changedFields,
    ) {
    }
}
