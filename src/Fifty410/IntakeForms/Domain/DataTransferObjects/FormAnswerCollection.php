<?php

declare(strict_types=1);

namespace Lightit\Fifty410\IntakeForms\Domain\DataTransferObjects;

use Illuminate\Support\Collection;

/**
 * @extends Collection<int, FormAnswerDTO>
 */
final class FormAnswerCollection extends Collection
{
    /**
     * @param null|callable(mixed $answer): mixed $fn
     */
    public function getValueByCustomModuleId(string $customModuleQuestionId, callable|null $fn = null): mixed
    {
        $result = $this->filter(
            fn (FormAnswerDTO $answer) => $answer->customModuleId === $customModuleQuestionId
        )->first()?->answer;

        return ! is_null($fn) ? $fn($result) : $result;
    }
}
