<?php

declare(strict_types=1);

namespace Lightit\Fifty410\IntakeForms\Domain\Listeners;

use Illuminate\Contracts\Queue\ShouldQueue;
use Lightit\Fifty410\Patients\Domain\Actions\SendWelcomeMessageAction;
use Lightit\Fifty410\Patients\Domain\Events\PatientCreatedEvent;

final class SendWelcomeMessageListener implements ShouldQueue
{
    public function __construct(
        protected SendWelcomeMessageAction $sendWelcomeMessageAction,
    ) {
    }

    public function handle(PatientCreatedEvent $event): void
    {
        $this->sendWelcomeMessageAction->execute($event->patientId);
    }
}
