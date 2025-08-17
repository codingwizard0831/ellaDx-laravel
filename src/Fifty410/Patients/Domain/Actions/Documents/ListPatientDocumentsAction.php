<?php

declare(strict_types=1);

namespace Lightit\Fifty410\Patients\Domain\Actions\Documents;

use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Pagination\Paginator;
use Lightit\Fifty410\Patients\App\Requests\Documents\ListPatientDocumentsRequest;
use Lightit\Fifty410\Patients\Domain\Contracts\DocumentServiceInterface;
use Lightit\Fifty410\Patients\Domain\DataTransferObjects\DocumentDTO;
use Lightit\Fifty410\Patients\Domain\Models\Patient;
use Lightit\Shared\App\Integrations\Healthie\Enums\DocumentTypeEnum;

/**
 * @phpstan-import-type PaginationParams from ListPatientDocumentsRequest
 */
final readonly class ListPatientDocumentsAction
{
    public function __construct(
        private DocumentServiceInterface $documentService,
    ) {
    }

    /**
     * @param PaginationParams $paginationParams
     *
     * @return LengthAwarePaginator<DocumentDTO>
     */
    public function execute(
        Patient $patient,
        DocumentTypeEnum|null $documentType,
        array $paginationParams,
    ): LengthAwarePaginator {
        $currentPage = $paginationParams['pageIndex'] + 1;
        $perPage = $paginationParams['pageSize'];

        $documentsUploadedByUser = $patient->ehr_folder_id !== null
            ? $this->documentService->listForPatient($patient->ehr_id, $patient->ehr_folder_id)
            : [];

        if ($documentType === DocumentTypeEnum::UserUpload) {
            $documents = $documentsUploadedByUser;
        } else {
            $allPatientDocuments = $this->documentService->listForPatient($patient->ehr_id);
            $uploadedByUserIds = array_column($documentsUploadedByUser, 'id');

            $documents = array_filter(
                $allPatientDocuments,
                fn ($doc) => ! in_array($doc->id, $uploadedByUserIds)
            );
        }

        $collection = collect($documents);

        return new LengthAwarePaginator(
            items: $collection->forPage($currentPage, $perPage),
            total: $collection->count(),
            perPage: $perPage,
            currentPage: $currentPage,
            options: [
                'path' => Paginator::resolveCurrentPath(),
            ],
        );
    }
}
