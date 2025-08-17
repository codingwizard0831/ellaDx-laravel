<?php

declare(strict_types=1);

namespace Lightit\Fifty410\Patients\App\Controllers\Documents;

use Illuminate\Container\Attributes\CurrentUser;

use Lightit\Fifty410\Patients\App\Requests\Documents\ListPatientDocumentsRequest;
use Lightit\Fifty410\Patients\App\Transformers\DocumentTransformer;
use Lightit\Fifty410\Patients\Domain\Actions\Documents\ListPatientDocumentsAction;
use Lightit\Fifty410\Patients\Domain\Models\Patient;
use Symfony\Component\HttpFoundation\JsonResponse;

final readonly class ListPatientDocumentsController
{
    public function __invoke(
        #[CurrentUser]
        Patient $loggedInPatient,
        ListPatientDocumentsRequest $request,
        ListPatientDocumentsAction $action,
    ): JsonResponse {
        $paginatedDocuments = $action->execute(
            $loggedInPatient,
            $request->documentType(),
            $request->paginationParams(),
        );

        return responder()
            ->success($paginatedDocuments, DocumentTransformer::class)
            ->respond();
    }
}
