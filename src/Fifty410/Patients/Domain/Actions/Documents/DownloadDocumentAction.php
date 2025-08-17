<?php

declare(strict_types=1);

namespace Lightit\Fifty410\Patients\Domain\Actions\Documents;

use Illuminate\Http\Client\Response;
use Lightit\Fifty410\Patients\Domain\Contracts\DocumentServiceInterface;

final readonly class DownloadDocumentAction
{
    public function __construct(
        private DocumentServiceInterface $documentService,
    ) {
    }

    public function execute(string $documentId): Response
    {
        return $this->documentService->download($documentId);
    }
}
