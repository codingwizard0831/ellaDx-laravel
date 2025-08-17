<?php

declare(strict_types=1);

namespace Lightit\Shared\App\Jobs;

use Illuminate\Support\Facades\Log;
use Throwable;

final readonly class LogJunctionJobMiddleware
{
    public function handle(ProcessJunctionWebhookJob $job, callable $next): void
    {
        try {
            Log::info('Processing Junction webhook job', [
                'event' => $job->webhookData->eventType->value,
                'junction_order_id' => $job->webhookData->data->id,
                'client_user_id' => $job->webhookData->clientUserId,
            ]);

            $next($job);

            Log::info('Successfully processed Junction webhook job', [
                'event' => $job->webhookData->eventType->value,
                'junction_order_id' => $job->webhookData->data->id,
            ]);
        } catch (Throwable $exception) {
            Log::error('Failed attempt to process Junction webhook job', [
                'event' => $job->webhookData->eventType->value,
                'junction_order_id' => $job->webhookData->data->id,
                'client_user_id' => $job->webhookData->clientUserId,
                'exception' => $exception->getMessage(),
                'stack_trace' => $exception->getTraceAsString(),
            ]);

            throw $exception;
        }
    }
}
