<?php

declare(strict_types=1);

namespace Lightit\Shared\App\Controllers;

use Illuminate\Http\JsonResponse;
use Lightit\Shared\App\Requests\JunctionWebhookRequest;
use Lightit\Shared\Domain\Actions\ProcessJunctionWebhookAction;
use Symfony\Component\HttpFoundation\Response;

final readonly class JunctionEventsController
{
    public function __invoke(
        JunctionWebhookRequest $request,
        ProcessJunctionWebhookAction $action,
    ): JsonResponse {
        $action->execute($request->toDto());

        return responder()->success()->respond(Response::HTTP_NO_CONTENT);
    }
}
