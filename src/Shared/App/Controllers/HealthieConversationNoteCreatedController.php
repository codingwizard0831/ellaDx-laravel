<?php

declare(strict_types=1);

namespace Lightit\Shared\App\Controllers;

use Illuminate\Http\JsonResponse;
use Lightit\Shared\App\Requests\HealthieConversationNoteCreatedRequest;
use Lightit\Shared\App\Requests\HealthieWebHookRequest;
use Lightit\Shared\Domain\Actions\HandleMessageCreatedAction;
use Symfony\Component\HttpFoundation\Response;

final readonly class HealthieConversationNoteCreatedController
{
    public function __invoke(
        HandleMessageCreatedAction $handleMessageCreatedAction,
        HealthieConversationNoteCreatedRequest $request,
    ): JsonResponse {
        $handleMessageCreatedAction->execute(
            $request->string(HealthieWebHookRequest::RESOURCE_ID)->toString(),
        );

        return responder()->success()->respond(Response::HTTP_NO_CONTENT);
    }
}
