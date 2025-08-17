<?php

declare(strict_types=1);

namespace Lightit\Fifty410\Payment\App\Controllers;

use Illuminate\Container\Attributes\CurrentUser;
use Illuminate\Http\JsonResponse;
use Lightit\Fifty410\Patients\App\Requests\Documents\ListPatientSuperbillsRequest;
use Lightit\Fifty410\Patients\Domain\Models\Patient;
use Lightit\Fifty410\Payment\App\Transformers\SuperbillTransformer;
use Lightit\Fifty410\Payment\Domain\Actions\ListPatientSuperbillsAction;

final readonly class ListPatientSuperbillsController
{
    public function __invoke(
        #[CurrentUser]
        Patient $loggedInPatient,
        ListPatientSuperbillsRequest $request,
        ListPatientSuperbillsAction $action,
    ): JsonResponse {
        $superbills = $action->execute($loggedInPatient->ehr_id, $request->paginationParams());

        return responder()->success($superbills, SuperbillTransformer::class)->respond();
    }
}
