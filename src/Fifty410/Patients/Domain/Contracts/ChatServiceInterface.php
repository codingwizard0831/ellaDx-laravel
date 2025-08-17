<?php

declare(strict_types=1);

namespace Lightit\Fifty410\Patients\Domain\Contracts;

use Lightit\Fifty410\Patients\Domain\DataTransferObjects\ChatDTO;
use Lightit\Fifty410\Patients\Domain\DataTransferObjects\ChatMessageDTO;
use Lightit\Shared\App\Integrations\Healthie\EHRMessageService;

use Lightit\Shared\App\Integrations\Healthie\Enums\ChatAvailableSort;

/**
 * @phpstan-import-type CountedChats from EHRMessageService
 */
interface ChatServiceInterface
{
    public function sendMessage(string $conversationId, string $senderId, string $messageContent): ChatMessageDTO;

    /** @return CountedChats */
    public function getPatientChats(string $patientId, int $chatLimit = 100): array;

    public function createChat(string $ownerId, string $receiverId, string $conversationName): ChatDTO;

    public function getChatMessagesById(
        string $chatId,
        int $limit = 50,
        int $offset = 0,
        ChatAvailableSort $sort = ChatAvailableSort::CreatedAtDesc,
    ): array;

    public function getChatById(string $chatId): ChatDTO|null;

    public function getChatByMessageId(string $messageId): ChatDTO|null;

    public function getMessageById(string $messageId): ChatMessageDTO|null;
}
