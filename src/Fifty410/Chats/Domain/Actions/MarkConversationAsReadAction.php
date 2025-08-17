<?php

declare(strict_types=1);

namespace Lightit\Fifty410\Chats\Domain\Actions;

use Lightit\Fifty410\Chats\Domain\Models\Conversation;

final readonly class MarkConversationAsReadAction
{
    public function execute(string $chatId): void
    {
        Conversation::where('ehr_id', $chatId)
            ->update([
                'unread_messages_counter' => 0,
                'last_opened_at' => now(),
            ]);
    }
}
