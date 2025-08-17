<?php

declare(strict_types=1);

namespace Lightit\Fifty410\Patients\Domain\DataTransferObjects;

final readonly class CreateFolderDTO
{
    public function __construct(
        public string $name,
        public string $userId,
        public bool $shareWithRel,
    ) {
    }
}
