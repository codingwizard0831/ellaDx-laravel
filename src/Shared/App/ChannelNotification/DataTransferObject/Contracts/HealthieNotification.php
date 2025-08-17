<?php

declare(strict_types=1);

namespace Lightit\Shared\App\ChannelNotification\DataTransferObject\Contracts;

use Lightit\Fifty410\Patients\Domain\DataTransferObjects\PatientDTO;
use Lightit\Shared\App\ChannelNotification\DataTransferObject\HealthieNotificationDTO;

interface HealthieNotification
{
    /**
     * @return HealthieNotificationDTO<mixed>
     */
    public function toHealthie(PatientDTO $notifiable): HealthieNotificationDTO;
}
