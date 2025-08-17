<?php

declare(strict_types=1);

namespace Lightit\Fifty410\Patients\App\Controllers;

use Illuminate\Container\Attributes\CurrentUser;
use Lightit\Fifty410\Patients\App\Requests\UpdatePatientRequest;
use Lightit\Fifty410\Patients\App\Transformers\PatientTransformer;
use Lightit\Fifty410\Patients\Domain\Actions\UpdatePatientAction;
use Lightit\Fifty410\Patients\Domain\Models\Patient;
use Symfony\Component\HttpFoundation\JsonResponse;

final readonly class UpdatePatientController
{
    public function __invoke(
        #[CurrentUser]
        Patient $loggedInPatient,
        UpdatePatientRequest $request,
        UpdatePatientAction $action,
    ): JsonResponse {
        $patient = $action->execute($request->toDto($loggedInPatient->ehr_id));

        return responder()->success($patient, PatientTransformer::class)->respond();
    }
}
