<?php

declare(strict_types=1);

namespace Lightit\Fifty410\Chats\App\Controllers;

use Illuminate\Http\JsonResponse;
use Lightit\Fifty410\Chats\App\Requests\CreateChatRequest;
use Lightit\Fifty410\Chats\Domain\Actions\CreateChatAction;
use Symfony\Component\HttpFoundation\Response;

final class CreateChatController
{
    /**
     * @throws \Exception
     */
    public function __invoke(
        CreateChatRequest $request,
        CreateChatAction $createChatMessageAction,
    ): JsonResponse {
        $createChatMessageAction->execute($request->toDto());

        return responder()
            ->success()
            ->respond(Response::HTTP_CREATED);
    }
}
