<?php

declare(strict_types=1);

namespace Lightit\Fifty410\Labs\App\Jobs;

use Lightit\Fifty410\Labs\Domain\Actions\CreateLabAction;
use Lightit\Fifty410\Labs\Domain\DataTransferObjects\CreateLabDTO;
use Lightit\Shared\App\Jobs\ProcessJunctionWebhookJob;

final class LabOrderCreatedJob extends ProcessJunctionWebhookJob
{
    public function handle(CreateLabAction $action): void
    {
        $action->execute(new CreateLabDTO(
            externalId: $this->webhookData->data->id,
            patientId: (int) $this->webhookData->clientUserId,
            labName: $this->webhookData->data->labTest->name,
        ));
    }
}
