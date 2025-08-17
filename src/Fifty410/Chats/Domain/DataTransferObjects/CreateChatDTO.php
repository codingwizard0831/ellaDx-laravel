<?php

declare(strict_types=1);

namespace Lightit\Fifty410\Chats\Domain\DataTransferObjects;

final readonly class CreateChatDTO
{
    public function __construct(
        public string $senderId,
        public string $receiverId,
    ) {
    }
}
