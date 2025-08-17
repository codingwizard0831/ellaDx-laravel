<?php

declare(strict_types=1);

namespace Lightit\Shared\App\Controllers;

use Illuminate\Http\JsonResponse;
use Lightit\Shared\App\Requests\HealthieSignedChartNoteRequest;
use Lightit\Shared\Domain\Actions\UpsertChartNoteAction;
use Symfony\Component\HttpFoundation\Response;

final readonly class HealthieSignedChartNoteController
{
    public function __invoke(
        HealthieSignedChartNoteRequest $request,
        UpsertChartNoteAction $updateChartNote,
    ): JsonResponse {
        $updateChartNote->execute($request->toDto());

        return responder()->success()->respond(Response::HTTP_NO_CONTENT);
    }
}
