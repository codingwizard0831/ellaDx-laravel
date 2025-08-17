<?php

declare(strict_types=1);

namespace Lightit\Fifty410\Patients\App\Controllers;

use Illuminate\Container\Attributes\CurrentUser;
use Lightit\Fifty410\Patients\App\Transformers\PatientTransformer;
use Lightit\Fifty410\Patients\Domain\Actions\GetPatientAction;
use Lightit\Fifty410\Patients\Domain\Models\Patient;
use Symfony\Component\HttpFoundation\JsonResponse;

final readonly class GetPatientController
{
    public function __invoke(
        #[CurrentUser]
        Patient $loggedInPatient,
        GetPatientAction $action,
    ): JsonResponse {
        $patient = $action->execute($loggedInPatient->ehr_id);

        return responder()->success($patient, PatientTransformer::class)->respond();
    }
}
