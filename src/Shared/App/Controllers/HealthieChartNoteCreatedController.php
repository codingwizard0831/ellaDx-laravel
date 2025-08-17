<?php

declare(strict_types=1);

namespace Lightit\Shared\App\Controllers;

use Illuminate\Http\JsonResponse;

use Lightit\Fifty410\Tasks\Domain\Actions\CreateCustomerSupportTaskAction;
use Lightit\Shared\App\Requests\HealthieChartNoteCreatedRequest;
use Lightit\Shared\Domain\Actions\UpsertChartNoteAction;
use Symfony\Component\HttpFoundation\Response;

final readonly class HealthieChartNoteCreatedController
{
    public function __invoke(
        HealthieChartNoteCreatedRequest $request,
        CreateCustomerSupportTaskAction $createCustomerSupportTaskAction,
        UpsertChartNoteAction $createChartNoteStateTrackAction,
    ): JsonResponse {
        $dto = $request->toDto();

        $createCustomerSupportTaskAction->execute($dto);
        $createChartNoteStateTrackAction->execute($dto);

        return responder()->success()->respond(Response::HTTP_NO_CONTENT);
    }
}
