<?php

declare(strict_types=1);

namespace Lightit\Fifty410\Patients\Domain\Actions\Documents;

use Lightit\Fifty410\Patients\Domain\Contracts\DocumentServiceInterface;
use Lightit\Fifty410\Patients\Domain\DataTransferObjects\DocumentDTO;
use Lightit\Fifty410\Patients\Domain\DataTransferObjects\UpdateDocumentDTO;

final readonly class UpdateDocumentAction
{
    public function __construct(
        private DocumentServiceInterface $documentService,
    ) {
    }

    public function execute(string $documentId, UpdateDocumentDTO $newDocumentData): DocumentDTO
    {
        return $this->documentService->update($documentId, $newDocumentData);
    }
}
