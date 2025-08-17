<?php

declare(strict_types=1);

namespace Lightit\Fifty410\IntakeForms\Domain\DataTransferObjects;

use Illuminate\Support\Collection;

final readonly class FormTemplateDTO
{
    public function __construct(
        public string $id,
        public string $name,
        /** @var Collection<int, CustomModuleDTO> */
        public Collection $questions,
    ) {
    }
}
