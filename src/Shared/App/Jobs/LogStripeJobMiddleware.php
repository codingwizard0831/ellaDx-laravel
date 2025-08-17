<?php

declare(strict_types=1);

namespace Lightit\Shared\App\Jobs;

use Illuminate\Support\Facades\Log;
use Throwable;

final readonly class LogStripeJobMiddleware
{
    public function handle(ProcessStripeWebhookJob $job, callable $next): void
    {
        try {
            Log::info('Processing Stripe webhook job', [
                'event' => $job->webhookData->type->value,
            ]);

            $next($job);

            Log::info('Successfully processed Stripe webhook job', [
                'event' => $job->webhookData->type->value,
            ]);
        } catch (Throwable $exception) {
            Log::error('Failed attempt to process Stripe webhook job', [
                'event' => $job->webhookData->type->value,
                'exception' => $exception->getMessage(),
                'stack_trace' => $exception->getTraceAsString(),
            ]);

            throw $exception;
        }
    }
}
