<?php

declare(strict_types=1);

namespace Lightit\Shared\Domain\Actions;

use Illuminate\Events\Dispatcher;
use Illuminate\Support\Facades\DB;
use Lightit\Fifty410\Chats\App\Events\ChatsUpdatedEvent;
use Lightit\Fifty410\Chats\Domain\Models\Conversation;
use Lightit\Fifty410\Patients\Domain\Contracts\ChatServiceInterface;
use Lightit\Fifty410\Patients\Domain\Models\Patient;
use Lightit\Shared\App\Integrations\Healthie\EHRMessageService;

/**
 * @phpstan-import-type HealthieInvitee from EHRMessageService
 */
final readonly class HandleMessageCreatedAction
{
    public function __construct(
        private ChatServiceInterface $messageService,
        private Dispatcher $dispatcher,
    ) {
    }

    public function execute(string $messageId): void
    {
        $message = $this->messageService->getMessageById($messageId);

        if (! $message) {
            return;
        }

        $chat = $this->messageService->getChatById($message->chatId);

        if (! $chat) {
            return;
        }

        foreach ($chat->invitees as $invitee) {
            /** @var HealthieInvitee $invitee */

            $this->dispatcher->dispatch(new ChatsUpdatedEvent($chat, $invitee['id']));

            if ($message->creator['id'] === $invitee['id']) {
                continue;
            }

            $patient = Patient::where('ehr_id', $invitee['id'])->first();

            if (! $patient) {
                continue;
            }

            Conversation::upsert(
                values: [
                    [
                        'patient_id' => $patient->id,
                        'ehr_id' => $chat->id,
                        'unread_messages_counter' => 1,
                    ],
                ],
                uniqueBy: ['patient_id', 'ehr_id'],
                update: [
                    'unread_messages_counter' => DB::raw('"conversations"."unread_messages_counter" + 1'),
                ],
            );
        }
    }
}
