<?php

declare(strict_types=1);

namespace Lightit\Shared\Domain\DataTransferObjects;

use Illuminate\Support\Carbon;
use Lightit\Shared\Domain\Enums\FormFlow;

final readonly class FormsortAnswerDto
{
    public function __construct(
        public array $answers,
        public string $responderUuid,
        public FormFlow $flowLabel,
        public string $variantLabel,
        public string $variantUuid,
        public bool $finalized,
        public Carbon $createdAt,
    ) {
    }
}
