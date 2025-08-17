<?php

declare(strict_types=1);

namespace Lightit\Fifty410\Chats\Domain\Actions;

use Lightit\Fifty410\Chats\Domain\DataTransferObjects\CreateChatMessageDTO;
use Lightit\Fifty410\Patients\Domain\Contracts\ChatServiceInterface;
use Lightit\Fifty410\Patients\Domain\DataTransferObjects\ChatMessageDTO;

final readonly class CreateChatMessageAction
{
    public function __construct(
        private ChatServiceInterface $messageService,
    ) {
    }

    public function execute(CreateChatMessageDTO $dto): ChatMessageDTO
    {
        return $this->messageService->sendMessage(
            $dto->chatId,
            $dto->senderId,
            html_entity_decode(strip_tags($dto->message))
        );
    }
}
