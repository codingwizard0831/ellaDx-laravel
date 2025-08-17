<?php

declare(strict_types=1);

namespace Lightit\Fifty410\Orders\Domain\DataTransferObjects;

use Lightit\Fifty410\IntakeForms\Domain\DataTransferObjects\FormAnswerGroupDTO;
use Lightit\Fifty410\Orders\Domain\Enums\ErrorType;

final readonly class ErrorDTO
{
    public function __construct(
        public ErrorType $type,
        public string $details,
        public FormAnswerGroupDTO $formAnswerGroupDTO,
    ) {
    }
}
