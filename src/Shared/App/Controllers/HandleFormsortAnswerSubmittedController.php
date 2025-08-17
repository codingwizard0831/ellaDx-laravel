<?php

declare(strict_types=1);

namespace Lightit\Shared\App\Controllers;

use Illuminate\Http\JsonResponse;
use Lightit\Shared\App\Requests\HandleFormsortAnswerSubmittedRequest;
use Lightit\Shared\Domain\Actions\HandleFormsortAnswerSubmitted;

final class HandleFormsortAnswerSubmittedController
{
    /**
     * @throws \Throwable
     */
    public function __invoke(
        HandleFormsortAnswerSubmittedRequest $request,
        HandleFormsortAnswerSubmitted $action,
    ): JsonResponse {
        $action->execute($request->toDto());

        return responder()->success()->respond();
    }
}
