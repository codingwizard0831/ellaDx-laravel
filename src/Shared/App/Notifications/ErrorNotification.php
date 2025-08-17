<?php

declare(strict_types=1);

namespace Lightit\Shared\App\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Notification;
use Illuminate\Support\Facades\App;
use Lightit\Fifty410\Orders\Domain\Actions\SendErrorHealthieMessageAction;
use Lightit\Fifty410\Orders\Domain\DataTransferObjects\ErrorDTO;
use Lightit\Fifty410\Patients\Domain\Contracts\MessageServiceInterface;
use Lightit\Fifty410\Patients\Domain\DataTransferObjects\PatientDTO;
use Lightit\Shared\App\ChannelNotification\DataTransferObject\Contracts\HealthieNotification;
use Lightit\Shared\App\ChannelNotification\DataTransferObject\HealthieNotificationDTO;
use Lightit\Shared\App\ChannelNotification\HealthieChannel;
use Lightit\Shared\Domain\Actions\SendAsSystemAdminMessageAction;

/**
 * @phpstan-import-type DtoStruct from SendErrorHealthieMessageAction
 */
final class ErrorNotification extends Notification implements ShouldQueue, HealthieNotification
{
    use Queueable;

    public function __construct(
        public readonly ErrorDTO $error,
    ) {
    }

    public function via(PatientDTO $patient): array
    {
        return [
            HealthieChannel::class,
        ];
    }

    /**
     * @return HealthieNotificationDTO<DtoStruct>
     */
    public function toHealthie(PatientDTO $notifiable): HealthieNotificationDTO
    {
        $messageService = App::make(MessageServiceInterface::class);
        
        return new HealthieNotificationDTO(
            action: new SendErrorHealthieMessageAction(new SendAsSystemAdminMessageAction($messageService)),
            data: [
                'customerSupportId' => $notifiable->id,
                'error' => $this->error,
            ]
        );
    }
}
