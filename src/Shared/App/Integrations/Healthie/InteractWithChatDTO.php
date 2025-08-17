<?php

declare(strict_types=1);

namespace Lightit\Shared\App\Integrations\Healthie;

use GraphQL\Query;
use GraphQL\Variable;
use Illuminate\Support\Carbon;
use Lightit\Fifty410\Patients\Domain\DataTransferObjects\ChatDTO;
use Lightit\Fifty410\Patients\Domain\DataTransferObjects\ChatMessageDTO;

/**
 * @phpstan-import-type HealthieConversationMemberships from EHRMessageService
 * @phpstan-import-type HealthieChat from EHRMessageService
 * @phpstan-import-type HealthieChatMessage from EHRMessageService
 */
trait InteractWithChatDTO
{
    protected function chatFields(): array
    {
        return [
            'id',
            'name',
            'last_message_content',
            'closed_date',
            (new Query('current_user_conversation_membership'))
                ->setSelectionSet([
                    'id',
                ]),
            (new Query('invitees'))
                ->setSelectionSet([
                    'id',
                    'email',
                    'name',
                    'is_patient',
                ]),
            (new Query('owner'))
                ->setSelectionSet(['id', 'name']),
        ];
    }

    protected function messagesFields(string|null $viewerId = null): array
    {
        return [
            'id',
            'content',
            'deleted_by_user',
            'conversation_id',
            'created_at',
            (new Query('viewed'))
                ->setVariables([
                    new Variable('viewer_id', 'ID', false),
                ])
                ->setArguments([
                    ...($viewerId ? ['viewer_id' => $viewerId] : []),
                ]),
            (new Query('creator'))
                ->setSelectionSet([
                    'id',
                    'name',
                ]),
        ];
    }

    /**
     * @param HealthieChat $data
     */
    protected function toChatDTO(array $data): ChatDTO
    {
        /** @var string[] $providersIds */
        static $providersIds = [];
        if (empty($providersIds)) {
            /** @var array{
             *     customer_support_user_id: string,
             *     payment_user_id: string,
             *     system_admin_user_id: string,
             * } $config
             */
            $config = config('services.healthie');
            $providersIds = [
                $config['customer_support_user_id'],
                $config['payment_user_id'],
                $config['system_admin_user_id'],
            ];
        }

        $chatName = in_array($data['owner']['id'], $providersIds) ?
            $data['name'] ?? $data['owner']['name']
            : $data['owner']['name'];
        /** @var array{string} $readOnlyConversationOwners */
        $readOnlyConversationOwners = config('healthie.chats.read_only_conversation_owners');

        return new ChatDTO(
            id: $data['id'],
            name: $chatName,
            lastMessageContent: $data['last_message_content'],
            closedDate: Carbon::make($data['closed_date']),
            invitees: $data['invitees'],
            ownerId: $data['owner']['id'],
            readOnly: in_array($data['owner']['id'], $readOnlyConversationOwners) || ! is_null($data['closed_date']),
        );
    }

    /**
     * @param HealthieChatMessage $data
     */
    protected function toMessageDTO(array $data): ChatMessageDTO
    {
        return new ChatMessageDTO(
            id: $data['id'],
            content: $data['content'],
            deletedByUser: $data['deleted_by_user'],
            creator: $data['creator'],
            createdAt: new Carbon($data['created_at']),
            viewed: $data['viewed'],
            chatId: $data['conversation_id'],
        );
    }

    protected function userChatFields(): array
    {
        return [
            'cursor',
            'id',
            (new Query('convo'))
                ->setSelectionSet($this->chatFields()),
        ];
    }
}
