<?php

declare(strict_types=1);

namespace Lightit\Fifty410\IntakeForms\Domain\DataTransferObjects;

final readonly class FormAnswerDTO
{
    public function __construct(
        public mixed $answer,
        public string|null $customModuleId,
        public string $userId,
    ) {
    }

    public function toArrayForHealthie(): array
    {
        return [
            'answer' => $this->answer,
            'custom_module_id' => $this->customModuleId,
            'user_id' => $this->userId,
        ];
    }
}
