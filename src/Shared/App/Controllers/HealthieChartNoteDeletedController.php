<?php

declare(strict_types=1);

namespace Lightit\Shared\App\Controllers;

use Illuminate\Http\JsonResponse;
use Lightit\Shared\App\Requests\HealthieDeletedChartNoteRequest;
use Lightit\Shared\Domain\Actions\DeleteChartNoteAction;
use Symfony\Component\HttpFoundation\Response;

final readonly class HealthieChartNoteDeletedController
{
    public function __invoke(
        HealthieDeletedChartNoteRequest $request,
        DeleteChartNoteAction $deleteChartNote,
    ): JsonResponse {
        $deleteChartNote->execute($request->toDto()->resourceId);

        return responder()->success()->respond(Response::HTTP_NO_CONTENT);
    }
}
