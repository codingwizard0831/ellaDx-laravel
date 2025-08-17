<?php

declare(strict_types=1);

namespace Lightit\Fifty410\Chats\Domain\Actions;

use Lightit\Fifty410\Chats\Domain\Models\Conversation;
use Lightit\Fifty410\Patients\Domain\Contracts\ChatServiceInterface;
use Lightit\Fifty410\Patients\Domain\DataTransferObjects\ChatDTO;
use Lightit\Fifty410\Patients\Domain\Models\Patient;

final readonly class GetChatsActions
{
    public function __construct(
        private ChatServiceInterface $messageService,
    ) {
    }

    public function execute(Patient $patient): array
    {
        $countedChats = $this->messageService->getPatientChats($patient->ehr_id);

        $chatsExternalIds = array_map(
            static fn (ChatDTO $chat): string => $chat->id,
            $countedChats['chats'],
        );

        $unreadMessagesMap = Conversation::whereIn('ehr_id', $chatsExternalIds)->select(
            'ehr_id',
            'unread_messages_counter',
        )->get()->keyBy('ehr_id');

        $chatsWithUnreadCount = array_map(
            static fn (ChatDTO $chat) => [
                'id' => $chat->id,
                'name' => $chat->name,
                'lastMessageContent' => $chat->lastMessageContent,
                'closedDate' => $chat->closedDate,
                'invitees' => $chat->invitees,
                'ownerId' => $chat->ownerId,
                'readOnly' => $chat->readOnly,
                'status' => $chat->status,
                'unreadMessagesCount' => $unreadMessagesMap[$chat->id]->unread_messages_counter ?? 0,
            ],
            $countedChats['chats'],
        );

        return [
            'total' => $countedChats['chatCount'],
            'chats' => $chatsWithUnreadCount,
        ];
    }
}
