<?php

declare(strict_types=1);

namespace Lightit\Fifty410\Patients\App\Policies;

use Lightit\Fifty410\Patients\Domain\Contracts\DocumentServiceInterface;
use Lightit\Fifty410\Patients\Domain\Models\Patient;
use Symfony\Component\HttpKernel\Exception\NotFoundHttpException;

final readonly class DocumentPolicy
{
    public const UPDATE = 'update';

    public const DOWNLOAD = 'download';

    public const DELETE = 'delete';

    public function __construct(
        private DocumentServiceInterface $documentService,
    ) {
    }

    public function update(Patient $patient, string $documentId): bool
    {
        return $this->throwAsNotFound(
            $this->patientHasEditRights($patient, $documentId),
        );
    }

    public function download(Patient $patient, string $documentId): bool
    {
        return $this->throwAsNotFound(
            $this->patientHasViewRights($patient, $documentId),
        );
    }

    public function delete(Patient $patient, string $documentId): bool
    {
        return $this->throwAsNotFound(
            $this->patientHasEditRights($patient, $documentId),
        );
    }

    private function throwAsNotFound(bool $isAllowed): true
    {
        return $isAllowed ? true : throw new NotFoundHttpException();
    }

    private function patientHasEditRights(
        Patient $patient,
        string $documentId,
    ): bool {
        if (! $patient->ehr_folder_id) {
            return false;
        }

        $patientDocuments = $this->documentService->listForPatient($patient->ehr_id, $patient->ehr_folder_id);

        return collect($patientDocuments)
            ->pluck('id')
            ->contains($documentId);
    }

    private function patientHasViewRights(
        Patient $patient,
        string $documentId,
    ): bool {
        $document = $this->documentService->getById($documentId);

        return $document && in_array($patient->ehr_id, $document->sharedWithIds, true);
    }
}
