<?php

declare(strict_types=1);

namespace Lightit\Fifty410\Patients\Domain\DataTransferObjects;

use Illuminate\Contracts\Support\Arrayable;
use Illuminate\Support\Carbon;
use Lightit\Shared\App\Integrations\Healthie\EHRMessageService;

/**
 * @phpstan-import-type HealthieChatMessageCreator from EHRMessageService
 *
 * @implements Arrayable<string, mixed>
 * */
final readonly class ChatMessageDTO implements Arrayable
{
    /**
     * @param HealthieChatMessageCreator $creator
     */
    public function __construct(
        public string $id,
        public string|null $content,
        public bool $deletedByUser,
        public array $creator,
        public Carbon $createdAt,
        public bool $viewed,
        public string $chatId,
    ) {
    }

    public function toArray(): array
    {
        return [
            'id' => $this->id,
            'content' => $this->content,
            'deletedByUser' => $this->deletedByUser,
            'creator' => $this->creator,
            'createdAt' => $this->createdAt,
            'viewed' => $this->viewed,
            'chatId' => $this->chatId,
        ];
    }
}
