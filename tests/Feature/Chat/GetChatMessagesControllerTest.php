<?php

declare(strict_types=1);

use Lightit\Fifty410\Patients\Domain\Contracts\ChatServiceInterface;
use Lightit\Fifty410\Patients\Domain\Models\Patient;
use Lightit\Shared\App\Integrations\Healthie\Enums\ChatAvailableSort;

use Tests\DataTransferObjectFactories\ChatDTOFactory;
use Tests\DataTransferObjectFactories\ChatMessageDTOFactory;
use function Pest\Laravel\instance;
use function Pest\Laravel\withToken;

beforeEach()->with('patient');

/**
 * @see GetChatMessagesController
 */
describe('Test Chat Messages Feature', function () {
    it('owner can see the chat messages', function (Patient $patient) {
        $chatId = '1';

        $chatServiceMock = Mockery::mock(ChatServiceInterface::class);

        $chatServiceMock
            ->shouldReceive('getChatById')
            ->with($chatId)
            ->andReturn(
                ChatDTOFactory::new()
                    ->withId($chatId)
                    ->withOwner(id: $patient->ehr_id)
                    ->create(),
            )
            ->getMock();

        $chatServiceMock->shouldReceive('getChatMessagesById')
            ->with($chatId, 300, 0, ChatAvailableSort::CreatedAtAsc)
            ->andReturn(
                [
                    'messagesTotalCount' => '1',
                    'messages' => [
                        ChatMessageDTOFactory::new()->create(),
                    ],
                ],
            )
            ->getMock();
        instance(ChatServiceInterface::class, $chatServiceMock);

        $response = withToken(getBearerTokenFor($patient))
            ->getJson(route('chats.messages.show', [
                'chatId' => $chatId,
                'page' => 1,
                'sort' => ChatAvailableSort::CreatedAtAsc,
            ]));

        $response->assertOk();
    });

    it('invitee can see the chat messages', function (Patient $patient) {
        $chatId = '1';

        $chatServiceMock = Mockery::mock(ChatServiceInterface::class);

        $chatServiceMock
            ->shouldReceive('getChatById')
            ->with($chatId)
            ->andReturn(
                ChatDTOFactory::new()
                    ->withId($chatId)
                    ->withInvitees(
                        [
                            [
                                'id' => $patient->ehr_id,
                                'email' => 'inviteeEmail',
                                'name' => 'inviteeName',
                                'is_patient' => true,
                            ],
                        ],
                    )
                    ->create(),
            )
            ->getMock();

        $chatServiceMock->shouldReceive('getChatMessagesById')
            ->with('1', 300, 0, ChatAvailableSort::CreatedAtAsc)
            ->andReturn(
                [
                    'messagesTotalCount' => '1',
                    'messages' => [
                        ChatMessageDTOFactory::new()->create(),
                    ],
                ],
            )
            ->getMock();
        instance(ChatServiceInterface::class, $chatServiceMock);

        $response = withToken(getBearerTokenFor($patient))
            ->getJson(route('chats.messages.show', [
                'chatId' => '1',
                'page' => 1,
                'sort' => ChatAvailableSort::CreatedAtAsc,
            ]));

        $response->assertOk();
    });

    it('users cant see messages of a chat they are not a part of', function (Patient $patient) {
        $chatId = '1';

        $chatServiceMock = Mockery::mock(ChatServiceInterface::class);

        $chatServiceMock
            ->shouldReceive('getChatById')
            ->with($chatId)
            ->andReturn(ChatDTOFactory::new()->create())
            ->getMock();

        $chatServiceMock->shouldReceive('getChatMessagesById')
            ->with($chatId, 300, 0, ChatAvailableSort::CreatedAtAsc)
            ->andReturn(
                [
                    'messagesTotalCount' => '1',
                    'messages' => [
                        ChatMessageDTOFactory::new()->create(),
                    ],
                ],
            )
            ->getMock();
        instance(ChatServiceInterface::class, $chatServiceMock);

        $response = withToken(getBearerTokenFor($patient))
            ->getJson(route('chats.messages.show', [
                'chatId' => $chatId,
                'page' => 1,
                'sort' => ChatAvailableSort::CreatedAtAsc,
            ]));

        $response->assertNotFound();
    });
});
