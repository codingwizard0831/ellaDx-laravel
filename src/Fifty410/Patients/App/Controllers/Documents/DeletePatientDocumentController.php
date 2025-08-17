<?php

declare(strict_types=1);

namespace Lightit\Fifty410\Patients\App\Controllers\Documents;

use Illuminate\Container\Attributes\RouteParameter;
use Lightit\Fifty410\Patients\App\Transformers\DocumentTransformer;
use Lightit\Fifty410\Patients\Domain\Actions\Documents\DeleteDocumentAction;
use Symfony\Component\HttpFoundation\JsonResponse;

final readonly class DeletePatientDocumentController
{
    public function __invoke(
        #[RouteParameter('document')]
        string $documentId,
        DeleteDocumentAction $action,
    ): JsonResponse {
        $documents = $action->execute($documentId);

        return responder()->success($documents, DocumentTransformer::class)->respond();
    }
}
