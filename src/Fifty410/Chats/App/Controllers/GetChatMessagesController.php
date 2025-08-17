<?php

declare(strict_types=1);

namespace Lightit\Fifty410\Chats\App\Controllers;

use Illuminate\Http\JsonResponse;
use Lightit\Fifty410\Chats\App\Requests\GetChatMessagesRequest;
use Lightit\Fifty410\Chats\Domain\Actions\GetChatMessagesAction;
use Lightit\Fifty410\Chats\Domain\Actions\MarkConversationAsReadAction;
use Symfony\Component\HttpFoundation\Response;

final readonly class GetChatMessagesController
{
    public function __invoke(
        GetChatMessagesRequest $request,
        GetChatMessagesAction $getChatMessagesAction,
        MarkConversationAsReadAction $markConversationAsRead,
    ): JsonResponse {
        $chatDto = $request->toDto();

        $messages = $getChatMessagesAction->execute($chatDto);

        $markConversationAsRead->execute($chatDto->chatId);

        return responder()
            ->success($messages)
            ->respond(Response::HTTP_OK);
    }
}
