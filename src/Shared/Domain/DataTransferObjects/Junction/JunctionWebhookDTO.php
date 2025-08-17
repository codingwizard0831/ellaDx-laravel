<?php

declare(strict_types=1);

namespace Lightit\Shared\Domain\DataTransferObjects\Junction;

use Lightit\Shared\Domain\Enums\JunctionOrderEvents;

final readonly class JunctionWebhookDTO
{
    public function __construct(
        public string $clientUserId,
        public string $userId,
        public JunctionOrderEvents $eventType,
        public JunctionOrderDataDTO $data,
    ) {
    }
}
