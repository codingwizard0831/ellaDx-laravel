<?php

declare(strict_types=1);

namespace Lightit\Fifty410\Patients\App\Controllers\Documents;

use Illuminate\Container\Attributes\RouteParameter;
use Lightit\Fifty410\Patients\Domain\Actions\Documents\DownloadDocumentAction;
use Symfony\Component\HttpFoundation\StreamedResponse;

final readonly class DownloadPatientDocumentController
{
    public function __invoke(
        #[RouteParameter('document')]
        string $documentId,
        DownloadDocumentAction $downloadPatientDocumentAction,
    ): StreamedResponse {
        $response = $downloadPatientDocumentAction->execute($documentId);

        return response()->streamDownload(
            function () use ($response) {
                echo $response->body();
            },
            name: "document-{$documentId}",
            headers: ['Content-Type' => $response->header('Content-Type')],
        );
    }
}
