<?php

declare(strict_types=1);

namespace Lightit\Fifty410\IntakeForms\Domain\DataTransferObjects;

use Illuminate\Support\Collection;
use Lightit\Fifty410\Patients\Domain\DataTransferObjects\PatientDTO;

final readonly class FormAnswerGroupDTO
{
    public function __construct(
        public string $id,
        public string $fillerId,
        public PatientDTO $patient,
        public string $customModuleFormId,
        public string $customModuleFormName,
        public bool $finished,
        public FormAnswerCollection $answers,
        /** @var Collection<int, FormSignatureDTO> */
        public Collection $signers,
    ) {
    }
}
