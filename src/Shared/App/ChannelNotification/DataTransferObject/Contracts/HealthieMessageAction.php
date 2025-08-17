<?php

declare(strict_types=1);

namespace Lightit\Shared\App\ChannelNotification\DataTransferObject\Contracts;

use Lightit\Shared\App\ChannelNotification\DataTransferObject\HealthieNotificationDTO;

interface HealthieMessageAction
{
    /**
     * @param HealthieNotificationDTO<mixed> $dto
     */
    public function execute(HealthieNotificationDTO $dto): void;
}
