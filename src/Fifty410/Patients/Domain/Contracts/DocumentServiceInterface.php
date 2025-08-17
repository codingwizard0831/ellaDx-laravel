<?php

declare(strict_types=1);

namespace Lightit\Fifty410\Patients\Domain\Contracts;

use Illuminate\Http\Client\Response;
use Lightit\Fifty410\Patients\Domain\DataTransferObjects\CreateDocumentDTO;
use Lightit\Fifty410\Patients\Domain\DataTransferObjects\CreateFolderDTO;
use Lightit\Fifty410\Patients\Domain\DataTransferObjects\DocumentDTO;
use Lightit\Fifty410\Patients\Domain\DataTransferObjects\UpdateDocumentDTO;

interface DocumentServiceInterface
{
    /** @return DocumentDTO[] */
    public function listForPatient(string $ehrPatientId, string|null $ehrFolderId = null): array;

    public function create(
        string $ehrPatientId,
        string $ehrFolderId,
        CreateDocumentDTO $newDocumentData,
    ): DocumentDTO;

    public function getById(string $ehrDocumentId): DocumentDTO|null;

    public function download(string $documentId): Response;

    public function update(
        string $documentId,
        UpdateDocumentDTO $newDocumentData,
    ): DocumentDTO;

    public function delete(string $documentId): DocumentDTO;

    public function createFolder(CreateFolderDTO $createFolderDTO): string;
}
