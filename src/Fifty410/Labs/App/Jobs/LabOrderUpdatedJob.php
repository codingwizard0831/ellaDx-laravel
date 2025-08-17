<?php

declare(strict_types=1);

namespace Lightit\Fifty410\Labs\App\Jobs;

use Lightit\Fifty410\Labs\Domain\Actions\UpdateWalkInLabAction;
use Lightit\Shared\App\Jobs\ProcessJunctionWebhookJob;
use Lightit\Shared\Domain\DataTransferObjects\Junction\JunctionOrderEventDTO;
use Lightit\Shared\Domain\Enums\JunctionWalkInStatus;

final class LabOrderUpdatedJob extends ProcessJunctionWebhookJob
{
    public function handle(UpdateWalkInLabAction $action): void
    {
        /** @var JunctionOrderEventDTO */
        $lastEvent = $this->webhookData->data->events->last();
        /** @var JunctionWalkInStatus */
        $lastEventStatus = $lastEvent->status;

        $action->execute(
            externalId: $this->webhookData->data->id,
            externalStatus: $lastEventStatus,
        );
    }
}
