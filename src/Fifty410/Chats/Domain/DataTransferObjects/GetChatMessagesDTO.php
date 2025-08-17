<?php

declare(strict_types=1);

namespace Lightit\Fifty410\Chats\Domain\DataTransferObjects;

use Lightit\Fifty410\Patients\Domain\Models\Patient;
use Lightit\Shared\App\Integrations\Healthie\Enums\ChatAvailableSort;

final readonly class GetChatMessagesDTO
{
    public function __construct(
        public string $chatId,
        public int $page,
        public ChatAvailableSort $sort,
        public Patient|null $patient = null,
    ) {
    }
}
