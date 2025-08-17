<?php

declare(strict_types=1);

namespace Lightit\Shared\App\Jobs;

use Illuminate\Support\Facades\Log;
use Lightit\Shared\Domain\Enums\JunctionTestType;

final readonly class IgnoreNotWalkInTestJunctionMiddleware
{
    public function handle(ProcessJunctionWebhookJob $job, callable $next): void
    {
        if ($job->webhookData->data->details->type !== JunctionTestType::WalkInTest) {
            Log::debug('Trying to update an order for a test that is not walk in', [
                'junction_order_id' => $job->webhookData->data->id,
            ]);

            return;
        }

        $next($job);
    }
}
