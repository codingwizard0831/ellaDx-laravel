<?php

declare(strict_types=1);

namespace Lightit\Fifty410\Patients\Domain\DataTransferObjects;

final readonly class FolderDTO
{
    public function __construct(
        public string $id,
        public bool $shared,
        public int $documentsCount,
    ) {
    }
}
