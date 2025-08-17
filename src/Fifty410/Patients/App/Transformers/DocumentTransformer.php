<?php

declare(strict_types=1);

namespace Lightit\Fifty410\Patients\App\Transformers;

use Flugg\Responder\Transformers\Transformer;
use Lightit\Fifty410\Patients\Domain\DataTransferObjects\DocumentDTO;

final class DocumentTransformer extends Transformer
{
    public function transform(DocumentDTO $document): array
    {
        return [
            'id' => $document->id,
            'name' => $document->displayName,
            'contentType' => $document->fileContentType,
            'updatedAt' => $document->updatedAt,
        ];
    }
}
