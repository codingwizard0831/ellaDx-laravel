<?php

declare(strict_types=1);

namespace Lightit\Shared\App\ChannelNotification;

use Lightit\Fifty410\Patients\Domain\DataTransferObjects\PatientDTO;
use Lightit\Shared\App\ChannelNotification\DataTransferObject\Contracts\HealthieNotification;

final class HealthieChannel
{
    public function send(PatientDTO $patient, HealthieNotification $notification): void
    {
        $dto = $notification->toHealthie($patient);

        $dto->action->execute($dto);
    }
}
