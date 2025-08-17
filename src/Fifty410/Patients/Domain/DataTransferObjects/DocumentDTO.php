<?php

declare(strict_types=1);

namespace Lightit\Fifty410\Patients\Domain\DataTransferObjects;

use Illuminate\Support\Carbon;

final readonly class DocumentDTO
{
    /** @param string[] $sharedWithIds */
    public function __construct(
        public string $id,
        public string $displayName,
        public string|null $fileContentType,
        public Carbon $updatedAt,
        public PatientDTO $owner,
        public PatientDTO|null $relatedPatient,
        public array $sharedWithIds,
        public bool $shared,
    ) {
    }
}
