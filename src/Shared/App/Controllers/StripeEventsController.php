<?php

declare(strict_types=1);

namespace Lightit\Shared\App\Controllers;

use Illuminate\Http\JsonResponse;
use Lightit\Shared\App\Requests\StripeWebhookRequest;
use Lightit\Shared\Domain\Actions\ProcessStripeWebhookAction;
use Symfony\Component\HttpFoundation\Response;

final readonly class StripeEventsController
{
    public function __invoke(
        StripeWebhookRequest $request,
        ProcessStripeWebhookAction $action,
    ): JsonResponse {
        $action->execute($request->toDto());

        return responder()->success()->respond(Response::HTTP_NO_CONTENT);
    }
}
