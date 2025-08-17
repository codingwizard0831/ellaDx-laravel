<?php

declare(strict_types=1);

namespace Lightit\Shared\Domain\Contracts;

use Lightit\Fifty410\IntakeForms\Domain\DataTransferObjects\FormAnswerGroupDTO;

interface ChartNoteLockedActionInterface
{
    public function execute(
        FormAnswerGroupDTO $formAnswerGroupDTO,
    ): void;
}
