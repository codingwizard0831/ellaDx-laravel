<?php

declare(strict_types=1);

namespace Lightit\Shared\App\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Notification;
use Illuminate\Support\Facades\App;
use Lightit\Fifty410\ChartNotes\Domain\Actions\SendOverdueChartNoteMessageAction;
use Lightit\Fifty410\ChartNotes\Domain\Models\ChartNote;
use Lightit\Fifty410\IntakeForms\Domain\Contracts\FormServiceInterface;
use Lightit\Fifty410\Patients\Domain\Contracts\MessageServiceInterface;
use Lightit\Fifty410\Patients\Domain\DataTransferObjects\PatientDTO;
use Lightit\Shared\App\ChannelNotification\DataTransferObject\Contracts\HealthieNotification;
use Lightit\Shared\App\ChannelNotification\DataTransferObject\HealthieNotificationDTO;
use Lightit\Shared\App\ChannelNotification\HealthieChannel;

final class OverdueChartNoteNotification extends Notification implements ShouldQueue, HealthieNotification
{
    use Queueable;

    public function __construct(
        public readonly ChartNote $chartNote,
    ) {
    }

    public function via(PatientDTO $patient): array
    {
        return [HealthieChannel::class];
    }

    /**
     * @return HealthieNotificationDTO<ChartNote>
     */
    public function toHealthie(PatientDTO $notifiable): HealthieNotificationDTO
    {
        $messageService = App::make(MessageServiceInterface::class);
        $formService = App::make(FormServiceInterface::class);

        return new HealthieNotificationDTO(
            action: new SendOverdueChartNoteMessageAction($messageService, $formService),
            data: $this->chartNote,
        );
    }
}
