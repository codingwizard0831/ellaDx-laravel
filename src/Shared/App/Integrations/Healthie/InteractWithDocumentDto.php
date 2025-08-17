<?php

declare(strict_types=1);

namespace Lightit\Shared\App\Integrations\Healthie;

use GraphQL\Query;
use Illuminate\Support\Carbon;
use Lightit\Fifty410\Patients\Domain\DataTransferObjects\DocumentDTO;
use Lightit\Fifty410\Patients\Domain\DataTransferObjects\FolderDTO;

/**
 * @phpstan-import-type HealthieDocument from EHRDocumentService
 * @phpstan-import-type HealthieFolder from EHRDocumentService
 */
trait InteractWithDocumentDto
{
    public function documentFields(): array
    {
        return [
            'id',
            'display_name',
            'file_content_type',
            'updated_at',
            'shared',
            (new Query('owner'))
                ->setSelectionSet($this->patientFields()),
            (new Query('rel_user'))
                ->setSelectionSet($this->patientFields()),
            (new Query('users'))
                ->setAlias('shared_with')
                ->setSelectionSet(['id']),
        ];
    }

    public function folderFields(): array
    {
        return [
            'id',
            'shared',
            'documents_count',
        ];
    }

    /** @param  HealthieDocument  $data */
    protected function toDocumentDto(array $data): DocumentDTO
    {
        /** @var string[] $ids */
        $ids = collect($data['shared_with'])->pluck('id')->all();

        return new DocumentDTO(
            id: $data['id'],
            displayName: $data['display_name'],
            fileContentType: $data['file_content_type'],
            updatedAt: Carbon::parse($data['updated_at']),
            owner: $this->toPatientDto($data['owner']),
            relatedPatient: $data['rel_user'] === null ? null : $this->toPatientDto($data['rel_user']),
            sharedWithIds: $ids,
            shared: $data['shared'],
        );
    }

    /** @param  HealthieFolder $data */
    protected function toFolderDto(array $data): FolderDTO
    {
        return new FolderDTO(
            id: $data['id'],
            shared: $data['shared'],
            documentsCount: $data['documents_count'],
        );
    }
}
