<?php

declare(strict_types=1);

namespace Lightit\Fifty410\Chats\Domain\DataTransferObjects;

final readonly class CreateChatMessageDTO
{
    public function __construct(
        public string $chatId,
        public string $message,
        public string $senderId,
    ) {
    }
}
