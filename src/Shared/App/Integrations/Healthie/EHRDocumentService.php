<?php

declare(strict_types=1);

namespace Lightit\Shared\App\Integrations\Healthie;

use GraphQL\Mutation;
use GraphQL\Query;
use GraphQL\Variable;
use Illuminate\Http\Client\Response;
use Illuminate\Support\Facades\Config;
use Lightit\Fifty410\Patients\Domain\Contracts\DocumentServiceInterface;
use Lightit\Fifty410\Patients\Domain\DataTransferObjects\CreateDocumentDTO;
use Lightit\Fifty410\Patients\Domain\DataTransferObjects\CreateFolderDTO;
use Lightit\Fifty410\Patients\Domain\DataTransferObjects\DocumentDTO;
use Lightit\Fifty410\Patients\Domain\DataTransferObjects\UpdateDocumentDTO;

/**
 * @phpstan-import-type HealthieUser from EHRPatientService
 *
 * @phpstan-type HealthieDocument array{id: string, display_name: string, file_content_type: string|null, updated_at: string, owner: HealthieUser, rel_user: HealthieUser|null, shared_with: array{id: string}, shared: bool, folder_id: string|null}
 * @phpstan-type HealthieFolder array{id: string, shared: boolean, documents_count: int}
 */
final class EHRDocumentService implements DocumentServiceInterface
{
    use InteractWithPatientDto;
    use InteractWithDocumentDto;

    public function __construct(
        protected HealthieClient $client,
    ) {
    }

    public function listForPatient(string $ehrPatientId, string|null $ehrFolderId = null): array
    {
        $query = (new Query('documents'))
            ->setArguments(array_filter([
                'viewable_user_id' => $ehrPatientId,
                'folder_id' => $ehrFolderId,
                'sort_by' => 'newestfirst',
                'should_paginate' => false,
            ]))
            ->setSelectionSet($this->documentFields());

        /** @var HealthieDocument[] $docs */
        $docs = $this->client->makeRequest($query, key: 'documents');

        return array_map(
            fn ($document) => $this->toDocumentDto($document),
            $docs,
        );
    }

    public function create(
        string $ehrPatientId,
        string $ehrFolderId,
        CreateDocumentDTO $newDocumentData,
    ): DocumentDTO {
        $mutation = (new Mutation('createDocument'))
            ->setVariables([new Variable('input', 'createDocumentInput', true)])
            ->setArguments(['input' => '$input'])
            ->setSelectionSet([
                (new Query('document'))->setSelectionSet($this->documentFields()),
                (new Query('messages'))->setSelectionSet($this->messageFields()),
            ]);

        $input = [
            'display_name' => $newDocumentData->displayName,
            'folder_id' => $ehrFolderId,
            'share_with_rel' => true,
            'rel_user_id' => $ehrPatientId,
        ];

        $response = $this->client->uploadFile(
            $mutation,
            ['input' => $input],
            $newDocumentData->file,
            'createDocument',
        );

        /** @var HealthieDocument $documentData */
        $documentData = $response['document'];

        return $this->toDocumentDto($documentData);
    }

    public function update(string $documentId, UpdateDocumentDTO $newDocumentData): DocumentDTO
    {
        $mutation = (new Mutation('updateDocument'))
            ->setVariables([new Variable('input', 'updateDocumentInput', true)])
            ->setArguments(['input' => '$input'])
            ->setSelectionSet(
                [
                    (new Query('document'))->setSelectionSet($this->documentFields()),
                    (new Query('messages'))->setSelectionSet($this->messageFields()),
                ],
            );

        $input = [
            'id' => $documentId,
            'display_name' => $newDocumentData->displayName,
        ];

        $response = $this->client->makeRequest($mutation, ['input' => $input], 'updateDocument');

        /** @var HealthieDocument $doc */
        $doc = $response['document'];

        return $this->toDocumentDto($doc);
    }

    public function delete(string $documentId): DocumentDTO
    {
        $mutation = (new Mutation('deleteDocument'))
            ->setVariables([new Variable('input', 'deleteDocumentInput', true)])
            ->setArguments(['input' => '$input'])
            ->setSelectionSet(
                [
                    (new Query('document'))->setSelectionSet($this->documentFields()),
                    (new Query('messages'))->setSelectionSet($this->messageFields()),
                ],
            );

        $input = ['id' => $documentId];

        $response = $this->client->makeRequest($mutation, ['input' => $input], 'deleteDocument');

        /** @var HealthieDocument $doc */
        $doc = $response['document'];

        return $this->toDocumentDto($doc);
    }

    public function getById(string $ehrDocumentId): DocumentDTO|null
    {
        $query = (new Query('document'))
            ->setArguments([
                'id' => $ehrDocumentId,
            ])
            ->setSelectionSet(
                $this->documentFields(),
            );

        /** @var HealthieDocument|null $response */
        $response = $this->client->makeRequest($query)['document'];

        return $response ? $this->toDocumentDto($response) : null;
    }

    public function createFolder(CreateFolderDTO $createFolderDTO): string
    {
        $mutation = (new Mutation('createFolder'))
            ->setVariables([new Variable('input', 'createFolderInput', true)])
            ->setArguments(['input' => '$input'])
            ->setSelectionSet(
                [
                    (new Query('folder'))->setSelectionSet($this->folderFields()),
                ],
            );

        $input = [
            'name' => $createFolderDTO->name,
            'rel_user_id' => $createFolderDTO->userId,
            'share_with_rel' => $createFolderDTO->shareWithRel,
        ];

        $response = $this->client->makeRequest($mutation, ['input' => $input], 'createFolder');

        /** @var HealthieFolder $folder */
        $folder = $response['folder'];

        return $folder['id'];
    }

    public function download(string $documentId): Response
    {
        $baseUrl = Config::string('services.healthie.api_base_url');

        return $this->client->getHttpClient()
            ->post("{$baseUrl}/download_document", [
                'document_id' => $documentId,
            ]);
    }
}
