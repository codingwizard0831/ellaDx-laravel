<?php

declare(strict_types=1);

namespace Lightit\Fifty410\Patients\App\Controllers\Documents;

use Illuminate\Container\Attributes\CurrentUser;
use Lightit\Fifty410\Patients\App\Requests\Documents\CreateDocumentRequest;
use Lightit\Fifty410\Patients\App\Transformers\DocumentTransformer;
use Lightit\Fifty410\Patients\Domain\Actions\Documents\CreateDocumentAction;
use Lightit\Fifty410\Patients\Domain\Models\Patient;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\HttpFoundation\Response;

final readonly class CreatePatientDocumentController
{
    public function __invoke(
        #[CurrentUser]
        Patient $loggedInPatient,
        CreateDocumentRequest $request,
        CreateDocumentAction $createDocumentAction,
    ): JsonResponse {
        $document = $createDocumentAction->execute($loggedInPatient, $request->toDto());

        return responder()->success($document, DocumentTransformer::class)->respond(Response::HTTP_CREATED);
    }
}
