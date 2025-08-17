<?php

declare(strict_types=1);

namespace Lightit\Fifty410\Patients\Domain\DataTransferObjects;

final readonly class ConversationDTO
{
    public function __construct(
        public string $id,
        public string $ownerId,
    ) {
    }
}
