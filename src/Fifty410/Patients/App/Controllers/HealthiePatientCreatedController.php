<?php

declare(strict_types=1);

namespace Lightit\Fifty410\Patients\App\Controllers;

use Illuminate\Http\JsonResponse;
use Lightit\Fifty410\Patients\App\Requests\HealthiePatientCreatedRequest;
use Lightit\Fifty410\Patients\Domain\Actions\HandlePatientCreatedAction;
use Symfony\Component\HttpFoundation\Response;

final class HealthiePatientCreatedController
{
    public function __invoke(
        HealthiePatientCreatedRequest $request,
        HandlePatientCreatedAction $greetAction,
    ): JsonResponse {
        $greetAction->execute($request->toDto()->resourceId);

        return responder()->success()->respond(Response::HTTP_NO_CONTENT);
    }
}
