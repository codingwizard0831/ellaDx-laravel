<?php

declare(strict_types=1);

namespace Lightit\Fifty410\IntakeForms\Domain\DataTransferObjects;

use Lightit\Shared\Domain\DataTransferObjects\ProviderDTO;

final readonly class FormSignatureDTO
{
    public function __construct(
        public string $id,
        public string $createdAt,
        public string $formAnswerGroupId,
        public ProviderDTO $provider,
    ) {
    }
}
