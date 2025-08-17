<?php

declare(strict_types=1);

namespace Lightit\Fifty410\IntakeForms\Domain\DataTransferObjects;

use Illuminate\Http\UploadedFile;
use Lightit\Fifty410\IntakeForms\Domain\Enums\IntakeQuestionType;

final readonly class IntakeQuestionDTO
{
    public function __construct(
        public string $key,
        public string $question,
        public string|bool|array|UploadedFile $answer,
        public IntakeQuestionType $type,
        public bool $required = true,
        /** @var string[]|null $options  */
        public array|null $options = null,
        public bool $phi = false,
    ) {
    }
}
