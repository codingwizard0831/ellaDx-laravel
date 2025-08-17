<?php

declare(strict_types=1);

namespace Lightit\Fifty410\Patients\Domain\Actions\Documents;

use Lightit\Fifty410\Patients\Domain\Contracts\DocumentServiceInterface;
use Lightit\Fifty410\Patients\Domain\DataTransferObjects\CreateDocumentDTO;
use Lightit\Fifty410\Patients\Domain\DataTransferObjects\CreateFolderDTO;
use Lightit\Fifty410\Patients\Domain\DataTransferObjects\DocumentDTO;
use Lightit\Fifty410\Patients\Domain\Exceptions\HealthieFolderCreationException;
use Lightit\Fifty410\Patients\Domain\Models\Patient;
use Lightit\Shared\App\Exceptions\HealthieClientException;

final readonly class CreateDocumentAction
{
    public function __construct(
        private DocumentServiceInterface $documentService,
    ) {
    }

    public function execute(Patient $loggedInPatient, CreateDocumentDTO $docData): DocumentDTO
    {
        $ehr_folder_id = $loggedInPatient->ehr_folder_id;

        if (! $ehr_folder_id) {
            try {
                $createFolderData = new CreateFolderDTO(
                    name: 'Patient Documents',
                    userId: $loggedInPatient->ehr_id,
                    shareWithRel: true,
                );
                $ehr_folder_id = $this->documentService->createFolder($createFolderData);
                $loggedInPatient->update(['ehr_folder_id' => $ehr_folder_id]);
            } catch (HealthieClientException) {
                throw new HealthieFolderCreationException();
            }
        }

        return $this->documentService->create($loggedInPatient->ehr_id, $ehr_folder_id, $docData);
    }
}
