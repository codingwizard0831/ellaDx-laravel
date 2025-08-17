<?php

declare(strict_types=1);

namespace Lightit\Fifty410\IntakeForms\Domain\DataTransferObjects;

final readonly class CustomModuleDTO
{
    public function __construct(
        public string $id,
        public string $label,
        /** @var @param string[] */
        public array $options,
        public bool $required,
    ) {
    }
}
