<?php

declare(strict_types=1);

namespace Lightit\Fifty410\Patients\Domain\Contracts;

use Lightit\Fifty410\Patients\Domain\DataTransferObjects\ChatMessageDTO;
use Lightit\Fifty410\Patients\Domain\DataTransferObjects\ConversationDTO;

interface MessageServiceInterface
{
    public function createConversation(string $ownerId, string $patientId, string $conversationName): ConversationDTO;

    public function sendMessage(string $conversationId, string $senderId, string $messageContent): ChatMessageDTO;

    /**
     * @return array<int, ConversationDTO>
     */
    public function listConversations(
        string|null $patientId = null,
        string|null $providerId = null,
        string|null $conversationType = 'individual',
        string|null $status = 'active',
    ): array;
}
