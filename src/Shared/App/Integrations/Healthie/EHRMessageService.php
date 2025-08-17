<?php

declare(strict_types=1);

namespace Lightit\Shared\App\Integrations\Healthie;

use GraphQL\Mutation;
use GraphQL\Query;
use GraphQL\Variable;
use Lightit\Fifty410\Patients\Domain\Contracts\ChatServiceInterface;
use Lightit\Fifty410\Patients\Domain\Contracts\MessageServiceInterface;
use Lightit\Fifty410\Patients\Domain\DataTransferObjects\ChatDTO;
use Lightit\Fifty410\Patients\Domain\DataTransferObjects\ChatMessageDTO;
use Lightit\Fifty410\Patients\Domain\DataTransferObjects\ConversationDTO;
use Lightit\Shared\App\Integrations\Healthie\Enums\ChatAvailableSort;

/**
 * @phpstan-type HealthieConversationOwner array{id: string, name:string}
 * @phpstan-type HealthieConversation array{id: string, owner: HealthieConversationOwner}
 * @phpstan-type HealthieChatMessageCreator array{
 *     id: string,
 *     name: string
 * }
 * @phpstan-type HealthieChatMessage array{
 *     id: string,
 *     content: string|null,
 *     deleted_by_user: boolean,
 *     conversation_id: string,
 *     created_at: string,
 *     creator: HealthieChatMessageCreator,
 *     viewed: boolean
 * }
 * @phpstan-type HealthieInvitee array{
 *     id: string,
 *     email: string,
 *     name: string,
 *     is_patient: boolean
 * }
 * @phpstan-type HealthieChat array{
 *      id: string,
 *      name: string|null,
 *      invitees: list<HealthieInvitee>,
 *      last_message_content: string|null,
 *      closed_date: string|null,
 *      owner: HealthieConversationOwner
 * }
 * @phpstan-type HealthieUserChat array{convo: HealthieChat}
 * @phpstan-type HealthieConversationMemberships array{convo: HealthieConversation}
 * @phpstan-type CountedChats array{chatCount: int, chats: list<ChatDTO>}
 */
final readonly class EHRMessageService implements MessageServiceInterface, ChatServiceInterface
{
    use InteractWithConversationDto;
    use InteractWithChatDTO;

    public function __construct(
        protected HealthieClient $client,
    ) {
    }

    public function createConversation(string $ownerId, string $patientId, string $conversationName): ConversationDTO
    {
        $createConversationMutation = (new Mutation('createConversation'))
            ->setVariables([new Variable('input', 'createConversationInput', true)])
            ->setArguments(['input' => '$input'])
            ->setSelectionSet([
                (new Query('conversation'))->setSelectionSet(
                    $this->conversationOwnerFields(),
                ),
            ]);

        $input = [
            'simple_added_users' => "user-$patientId",
            'owner_id' => $ownerId,
            'name' => $conversationName,
        ];

        /** @var array{createConversation: array{conversation: HealthieConversation }} $response */
        $response = $this->client->makeRequest($createConversationMutation, ['input' => $input]);

        return $this->toConversationDTO(['convo' => $response['createConversation']['conversation']]);
    }

    public function sendMessage(string $conversationId, string $senderId, string $messageContent): ChatMessageDTO
    {
        $createMessageMutation = (new Mutation('createNote'))
            ->setVariables([new Variable('input', 'createNoteInput', true)])
            ->setArguments(['input' => '$input'])
            ->setSelectionSet([
                (new Query('note'))->setSelectionSet(
                    $this->messagesFields($senderId),
                ),
            ]);

        $input = [
            'conversation_id' => $conversationId,
            'user_id' => $senderId,
            'content' => $messageContent,
        ];

        /** @var array{note: HealthieChatMessage} $response */
        $response = $this->client->makeRequest($createMessageMutation, ['input' => $input])['createNote'];

        return $this->toMessageDTO($response['note']);
    }

    /**
     * @return array<ConversationDTO>
     */
    public function listConversations(
        string|null $patientId = null,
        string|null $providerId = null,
        string|null $conversationType = 'individual',
        string|null $status = 'active',
    ): array {
        $query = (new Query('conversationMemberships'))
            ->setArguments([
                'client_id' => $patientId,
                'provider_id' => $providerId,
                'conversation_type' => $conversationType,
                'active_status' => $status,
            ])
            ->setSelectionSet([
                (new Query('convo'))->setSelectionSet(
                    $this->conversationOwnerFields(),
                ),
            ]);

        /** @var HealthieConversationMemberships[] $conversations */
        $conversations = $this->client->makeRequest($query, key: 'conversationMemberships');

        return array_map(fn ($conversation) => $this->toConversationDTO($conversation), $conversations);
    }

    public function getPatientChats(
        string $patientId,
        int $chatLimit = 100,
    ): array {
        $mainQueryVariables = [
            new Variable('conversation_type', 'String', true),
            new Variable('read_status', 'String', true),
            new Variable('notes_type', 'String', true),
            new Variable('client_id', 'String', false),
        ];
        $query = (new Query())
            ->setVariables($mainQueryVariables);

        $conversationsArguments = [
            'conversation_type' => '$conversation_type',
            'read_status' => '$read_status',
            'notes_type' => '$notes_type',
            'client_id' => '$client_id',
        ];
        $chatFields = $this->userChatFields();
        $activeConversationMembershipsCountQuery = (new Query('conversationMembershipsCount'))
            ->setAlias('activeChatCount')
            ->setArguments([
                ...$conversationsArguments,
                'active_status' => 'active',
            ]);

        $activeConversationMembershipsQuery = (new Query('conversationMemberships'))
            ->setAlias('activeUserChats')
            ->setArguments([
                ...$conversationsArguments,
                'active_status' => 'active',
                'page_size' => $chatLimit,
            ])->setSelectionSet($chatFields);

        $closedConversationMembershipsCountQuery = (new Query('conversationMembershipsCount'))
            ->setAlias('closedChatCount')
            ->setArguments([
                ...$conversationsArguments,
                'active_status' => 'closed',
            ]);

        $closedConversationMembershipsQuery = (new Query('conversationMemberships'))
            ->setAlias('closedUserChats')
            ->setArguments([
                ...$conversationsArguments,
                'active_status' => 'closed',
                'page_size' => $chatLimit,
            ])->setSelectionSet($chatFields);

        $query->setSelectionSet([
            $activeConversationMembershipsCountQuery,
            $activeConversationMembershipsQuery,
            $closedConversationMembershipsCountQuery,
            $closedConversationMembershipsQuery,
        ]);

        $conversationArgumentsValues = [
            'conversation_type' => 'all',
            'read_status' => 'all',
            'notes_type' => 'inbox',
            'client_id' => $patientId,
        ];
        /** @var array{
         *     activeChatCount: int,
         *     activeUserChats: HealthieUserChat[],
         *     closedChatCount: int,
         *     closedUserChats: HealthieUserChat[]
         * } $response
         */
        $response = $this->client->makeRequest($query, $conversationArgumentsValues);

        $chatUnion = array_merge($response['activeUserChats'], $response['closedUserChats']);
        $chatCountUnion = $response['activeChatCount'] + $response['closedChatCount'];

        /** @var list<ChatDTO> $chats */
        $chats = [];
        $emptyChatCount = 0;
        foreach ($chatUnion as $chat) {
            if (is_null($chat['convo']['last_message_content'])) {
                $emptyChatCount += 1;
            } else {
                $chats[] = $this->toChatDTO($chat['convo']);
            }
        }

        return [
            'chatCount' => $chatCountUnion - $emptyChatCount,
            'chats' => $chats,
        ];
    }

    public function getChatMessagesById(
        string $chatId,
        int $limit = 50,
        int $offset = 0,
        ChatAvailableSort $sort = ChatAvailableSort::CreatedAtDesc,
    ): array {
        $queryNoteCount = (new Query('notesCount'))
            ->setAlias('chatsCount')
            ->setVariables([
                new Variable('conversation_id', 'ID', true),
            ])
            ->setArguments([
                'conversation_id' => '$conversation_id',
            ]);

        $queryNotes = (new Query('notes'))
            ->setAlias('chats')
            ->setVariables([
                new Variable('conversation_id', 'ID', true),
                new Variable('messages_limit', 'Int', false),
                new Variable('messages_offset', 'Int', false),
            ])
            ->setArguments([
                'conversation_id' => '$conversation_id',
                'page_size' => '$messages_limit',
                'offset' => '$messages_offset',
                'order_by' => '$order_by',
            ])
            ->setSelectionSet($this->messagesFields());

        $q = (new Query())
            ->setVariables([
                new Variable('conversation_id', 'ID', true),
                new Variable('messages_limit', 'Int', false),
                new Variable('messages_offset', 'Int', false),
                new Variable('order_by', 'NoteOrderKeys', false),
            ])
            ->setSelectionSet([
                $queryNoteCount,
                $queryNotes,
            ]);

        /** @var array{
         *     chatsCount: int,
         *     chats: list<HealthieChatMessage>,
         * } $response
         */
        $response = $this->client->makeRequest($q, [
            'messages_limit' => $limit,
            'messages_offset' => $offset,
            'conversation_id' => $chatId,
            'order_by' => $sort->value,
        ]);

        $filteredMessages = [];
        foreach ($response['chats'] as $message) {
            if (! is_null($message['content'])) {
                $filteredMessages[] = $this->toMessageDTO($message);
            }
        }

        return [
            'messagesTotalCount' => $response['chatsCount'],
            'messages' => $filteredMessages,
        ];
    }

    public function createChat(string $ownerId, string $receiverId, string $conversationName): ChatDTO
    {
        $createConversationMutation = (new Mutation('createConversation'))
            ->setVariables([new Variable('input', 'createConversationInput', true)])
            ->setArguments([
                'input' => [
                    'simple_added_users' => "user-$ownerId,user-$receiverId",
                    'owner_id' => $ownerId,
                    'name' => $conversationName,
                ],
            ])
            ->setSelectionSet([
                (new Query('conversation'))->setSelectionSet(
                    $this->chatFields(),
                ),
            ]);


        /** @var HealthieChat $response */
        $response = $this->client->makeRequest($createConversationMutation)['createConversation'];

        return $this->toChatDTO($response);
    }

    public function getChatByMessageId(string $messageId): ChatDTO|null
    {
        $query = (new Query('note'))
            ->setArguments([
                'id' => $messageId,
            ])
            ->setSelectionSet(['conversation_id']);

        /** @var HealthieChatMessage $response */
        $response = $this->client->makeRequest($query)['note'];

        return $this->getChatById($response['conversation_id']);
    }

    public function getChatById(string $chatId): ChatDTO|null
    {
        $query = (new Query('conversation'))
            ->setArguments([
                'id' => $chatId,
            ])
            ->setSelectionSet($this->chatFields());

        /** @var HealthieChat|null $response */
        $response = $this->client->makeRequest($query)['conversation'];

        return $response ? $this->toChatDTO($response) : null;
    }

    public function getMessageById(string $messageId): ChatMessageDTO|null
    {
        $query = (new Query('note'))
            ->setArguments([
                'id' => $messageId,
            ])
            ->setSelectionSet($this->messagesFields());

        /** @var HealthieChatMessage|array{} */
        $note = $this->client->makeRequest($query, key: 'note');

        return $note ? $this->toMessageDTO($note) : null;
    }
}
