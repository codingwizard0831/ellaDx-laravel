<?php

declare(strict_types=1);

namespace Lightit\Fifty410\Patients\App\Controllers\Documents;

use Illuminate\Container\Attributes\RouteParameter;
use Lightit\Fifty410\Patients\App\Requests\Documents\UpdateDocumentRequest;
use Lightit\Fifty410\Patients\App\Transformers\DocumentTransformer;
use Lightit\Fifty410\Patients\Domain\Actions\Documents\UpdateDocumentAction;
use Symfony\Component\HttpFoundation\JsonResponse;

final readonly class UpdatePatientDocumentController
{
    public function __invoke(
        #[RouteParameter('document')]
        string $documentId,
        UpdateDocumentRequest $request,
        UpdateDocumentAction $action,
    ): JsonResponse {
        $documents = $action->execute($documentId, $request->toDto());

        return responder()->success($documents, DocumentTransformer::class)->respond();
    }
}
