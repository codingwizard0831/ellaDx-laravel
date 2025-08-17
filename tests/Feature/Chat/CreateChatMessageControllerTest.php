<?php

declare(strict_types=1);

use Lightit\Fifty410\Patients\Domain\Contracts\ChatServiceInterface;
use Lightit\Fifty410\Patients\Domain\Models\Patient;

use Tests\DataTransferObjectFactories\ChatDTOFactory;
use Tests\DataTransferObjectFactories\ChatMessageDTOFactory;
use function Pest\Laravel\instance;
use function Pest\Laravel\withToken;

beforeEach()->with('patient');

/**
 * @see CreateChatMessageController
 */
describe('Test Chat Messages Feature', function () {
    it('patient can send a message if they are a part of a not readonly chat', function (Patient $patient) {
        $chatId = '1';

        $chatServiceMock = Mockery::mock(ChatServiceInterface::class);

        $chatServiceMock
            ->shouldReceive('getChatById')
            ->with($chatId)
            ->andReturn(ChatDTOFactory::new()
                ->withInvitee(id: $patient->ehr_id)
                ->create())
            ->getMock();

        $chatServiceMock->shouldReceive('sendMessage')
            ->with(
                $chatId,
                $patient->ehr_id,
                'Message Content',
            )->andReturn(ChatMessageDTOFactory::new()->create())
            ->getMock();

        instance(ChatServiceInterface::class, $chatServiceMock);

        $response = withToken(getBearerTokenFor($patient))
            ->postJson(route('chats.messages.store', [
                'chatId' => $chatId,
            ]), [
                'message' => 'Message Content',
            ]);

        $response->assertCreated();
    });

    it('patient can not send a message if they are not a part of the chat', function (Patient $patient) {
        $chatId = '1';

        $chatServiceMock = Mockery::mock(ChatServiceInterface::class);

        $chatServiceMock
            ->shouldReceive('getChatById')
            ->with($chatId)
            ->andReturn(ChatDTOFactory::new()->create())
            ->getMock();

        $chatServiceMock->shouldReceive('sendMessage')
            ->with(
                $chatId,
                $patient->ehr_id,
                'Message Content',
            )->andReturn(ChatMessageDTOFactory::new()->create())
            ->getMock();
        instance(ChatServiceInterface::class, $chatServiceMock);

        $response = withToken(getBearerTokenFor($patient))
            ->postJson(route('chats.messages.store', [
                'chatId' => $chatId,
            ]), [
                'message' => 'Message Content',
            ]);

        $response->assertNotFound();
    });

    it('patient can not send a message to a readonly chat even if they are part of it', function (Patient $patient) {
        $chatId = '1';

        $chatServiceMock = Mockery::mock(ChatServiceInterface::class);

        $chatServiceMock
            ->shouldReceive('getChatById')
            ->with($chatId)
            ->andReturn(ChatDTOFactory::new()
                ->withInvitee(id: $patient->ehr_id)
                ->readOnly()
                ->create())
            ->getMock();

        $chatServiceMock->shouldReceive('sendMessage')
            ->with(
                $chatId,
                $patient->ehr_id,
                'Message Content',
            )->andReturn(ChatMessageDTOFactory::new()->create())
            ->getMock();
        instance(ChatServiceInterface::class, $chatServiceMock);

        $response = withToken(getBearerTokenFor($patient))
            ->postJson(route('chats.messages.store', [
                'chatId' => $chatId,
            ]), [
                'message' => 'Message Content',
            ]);

        $response->assertNotFound();
    });
});
