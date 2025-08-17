<?php

declare(strict_types=1);

namespace Lightit\Shared\App\Controllers;

use Illuminate\Http\JsonResponse;
use Lightit\Shared\App\Requests\HealthieLockedChartNoteRequest;
use Lightit\Shared\Domain\Actions\DeleteChartNoteAction;
use Lightit\Shared\Domain\Actions\OnCharNoteLockedAction;
use Symfony\Component\HttpFoundation\Response;

final readonly class HealthieLockedChartNoteController
{
    /**
     * @throws \Exception
     */
    public function __invoke(
        HealthieLockedChartNoteRequest $request,
        OnCharNoteLockedAction $charNoteLockedAction,
        DeleteChartNoteAction $deleteChartNote,
    ): JsonResponse {
        $dto = $request->toDto();

        $charNoteLockedAction->execute($dto);
        $deleteChartNote->execute($dto->resourceId);

        return responder()->success()->respond(Response::HTTP_NO_CONTENT);
    }
}
