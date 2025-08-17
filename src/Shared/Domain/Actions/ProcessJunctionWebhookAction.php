<?php

declare(strict_types=1);

namespace Lightit\Shared\Domain\Actions;

use Illuminate\Contracts\Bus\Dispatcher;
use Lightit\Fifty410\Labs\App\Jobs\LabOrderCreatedJob;
use Lightit\Fifty410\Labs\App\Jobs\LabOrderUpdatedJob;
use Lightit\Shared\Domain\DataTransferObjects\Junction\JunctionWebhookDTO;
use Lightit\Shared\Domain\Enums\JunctionOrderEvents;

final readonly class ProcessJunctionWebhookAction
{
    public function __construct(private Dispatcher $dispatcher)
    {
    }

    public function execute(JunctionWebhookDTO $dto): void
    {
        $job = match ($dto->eventType) {
            JunctionOrderEvents::OrderCreated => new LabOrderCreatedJob($dto),
            JunctionOrderEvents::OrderUpdated => new LabOrderUpdatedJob($dto),
        };

        $this->dispatcher->dispatch($job);
    }
}
