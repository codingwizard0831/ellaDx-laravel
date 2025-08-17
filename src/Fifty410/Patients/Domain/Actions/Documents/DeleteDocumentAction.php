<?php

declare(strict_types=1);

namespace Lightit\Fifty410\Patients\Domain\Actions\Documents;

use Lightit\Fifty410\Patients\Domain\Contracts\DocumentServiceInterface;
use Lightit\Fifty410\Patients\Domain\DataTransferObjects\DocumentDTO;

final readonly class DeleteDocumentAction
{
    public function __construct(
        private DocumentServiceInterface $documentService,
    ) {
    }

    public function execute(string $documentId): DocumentDTO
    {
        return $this->documentService->delete($documentId);
    }
}
