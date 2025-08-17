<?php

declare(strict_types=1);

namespace Lightit\Fifty410\Chats\App\Events;

use Illuminate\Broadcasting\InteractsWithSockets;
use Illuminate\Broadcasting\PrivateChannel;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Broadcasting\ShouldBroadcastNow;
use Illuminate\Foundation\Events\Dispatchable;
use Lightit\Fifty410\Patients\Domain\DataTransferObjects\ChatDTO;

final class ChatsUpdatedEvent implements ShouldBroadcastNow
{
    use InteractsWithSockets;
    use Dispatchable;
    use Queueable;

    public function __construct(
        public ChatDTO $chat,
        public string $senderId,
    ) {
    }

    public function broadcastOn(): array
    {
        return [
            new PrivateChannel("chats.users.{$this->senderId}"),
        ];
    }

    public function broadcastAs(): string
    {
        return 'ChatsUpdatedEvent';
    }
}
