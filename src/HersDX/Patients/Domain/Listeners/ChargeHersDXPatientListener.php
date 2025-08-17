<?php

declare(strict_types=1);

namespace Lightit\HersDX\Patients\Domain\Listeners;

use Exception;
use Illuminate\Contracts\Bus\Dispatcher;
use Illuminate\Contracts\Queue\ShouldQueue;
use Lightit\HersDX\Patients\Domain\Jobs\RegisterHersDXPatientJob;
use Lightit\Shared\App\Events\FormsortSubmissionReceivedEvent;
use Lightit\Shared\Domain\Enums\FormFlow;
use Throwable;

final class ChargeHersDXPatientListener implements ShouldQueue
{
    public function __construct(
        private readonly Dispatcher $dispatcher,
    ) {
    }

    /**
     * @throws Exception|Throwable
     */
    public function handle(FormsortSubmissionReceivedEvent $event): void
    {
        /** @phpstan-ignore-next-line */
        if ($event->formsortAnswer->flowLabel === FormFlow::HersDX) {
            $this->dispatcher->dispatch(new RegisterHersDXPatientJob(
                $event->formsortAnswer
            ));
        }
    }
}
