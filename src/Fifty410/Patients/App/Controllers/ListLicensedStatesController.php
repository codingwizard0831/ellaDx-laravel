<?php

declare(strict_types=1);

namespace Lightit\Fifty410\Patients\App\Controllers;

use Lightit\Fifty410\Patients\App\Transformers\StateTransformer;
use Lightit\Fifty410\Patients\Domain\Actions\ListLicensedStatesAction;
use Symfony\Component\HttpFoundation\JsonResponse;

final readonly class ListLicensedStatesController
{
    public function __invoke(ListLicensedStatesAction $listStatesAction): JsonResponse
    {
        $states = $listStatesAction->execute();

        return responder()->success($states, StateTransformer::class)->respond();
    }
}
