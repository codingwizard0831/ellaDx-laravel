<?php

declare(strict_types=1);

namespace Lightit\Fifty410\Chats\Domain\Actions;

use Lightit\Fifty410\Chats\Domain\DataTransferObjects\GetChatMessagesDTO;
use Lightit\Fifty410\Patients\Domain\Contracts\ChatServiceInterface;

final readonly class GetChatMessagesAction
{
    public function __construct(
        private ChatServiceInterface $messageService,
    ) {
    }

    public function execute(GetChatMessagesDTO $dto): array
    {
        $recordsPerPage = 300;

        return $this->messageService->getChatMessagesById(
            chatId: $dto->chatId,
            limit: $recordsPerPage,
            offset: ($dto->page - 1) * $recordsPerPage,
            sort: $dto->sort
        );
    }
}
