<?php

declare(strict_types=1);

namespace Lightit\Fifty410\IntakeForms\Domain\DataTransferObjects;

final readonly class LabsFormConfigDTO
{
    public function __construct(
        public string $productType,
        public string $stripeConfirmationTokenId,
    ) {
    }
}
