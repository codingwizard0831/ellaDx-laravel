<?php

declare(strict_types=1);

namespace Lightit\Fifty410\Patients\App\Controllers;

use Illuminate\Container\Attributes\CurrentUser;
use Lightit\Fifty410\Patients\App\Transformers\PlanTransformer;
use Lightit\Fifty410\Patients\Domain\Actions\GetLastPlanAction;
use Lightit\Fifty410\Patients\Domain\Models\Patient;
use Symfony\Component\HttpFoundation\JsonResponse;

final readonly class GetLastPatientPlanController
{
    public function __invoke(
        #[CurrentUser]
        Patient $loggedInPatient,
        GetLastPlanAction $action,
    ): JsonResponse {
        $plan = $action->execute($loggedInPatient);

        return responder()->success($plan, PlanTransformer::class)
            ->with([
                'program',
                'program.medication',
            ])->respond();
    }
}
