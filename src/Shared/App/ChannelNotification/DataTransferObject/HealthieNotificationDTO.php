<?php

declare(strict_types=1);

namespace Lightit\Shared\App\ChannelNotification\DataTransferObject;

use Lightit\Shared\App\ChannelNotification\DataTransferObject\Contracts\HealthieMessageAction;

/**
 * @template TData
 */
final readonly class HealthieNotificationDTO
{
    /**
     * @param TData $data
     */
    public function __construct(
        public HealthieMessageAction $action,
        public mixed $data,
    ) {
    }
}
