<?php

declare(strict_types=1);

namespace Lightit\Fifty410\Patients\Domain\DataTransferObjects;

use Illuminate\Http\UploadedFile;

final readonly class CreateDocumentDTO
{
    public function __construct(
        public string $displayName,
        public UploadedFile $file,
    ) {
    }
}
