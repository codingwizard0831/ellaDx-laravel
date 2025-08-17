<?php

declare(strict_types=1);

namespace Lightit\Fifty410\Chats\App\Controllers;

use Illuminate\Http\JsonResponse;
use Lightit\Fifty410\Chats\App\Requests\CreateChatMessageRequest;
use Lightit\Fifty410\Chats\Domain\Actions\CreateChatMessageAction;
use Symfony\Component\HttpFoundation\Response;

final class CreateChatMessageController
{
    public function __invoke(
        CreateChatMessageRequest $request,
        CreateChatMessageAction $createChatMessageAction,
    ): JsonResponse {
        $message = $createChatMessageAction->execute($request->toDto());

        return responder()
            ->success($message)
            ->respond(Response::HTTP_CREATED);
    }
}
