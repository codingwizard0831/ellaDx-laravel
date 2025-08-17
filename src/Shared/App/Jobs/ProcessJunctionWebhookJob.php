<?php

declare(strict_types=1);

namespace Lightit\Shared\App\Jobs;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\Log;
use Lightit\Shared\Domain\DataTransferObjects\Junction\JunctionWebhookDTO;
use Throwable;

abstract class ProcessJunctionWebhookJob implements ShouldQueue
{
    use Dispatchable;
    use Queueable;
    use InteractsWithQueue;
    use SerializesModels;

    public function __construct(public JunctionWebhookDTO $webhookData)
    {
    }

    /** @return array<int, object> */
    public function middleware()
    {
        return [new LogJunctionJobMiddleware(), new IgnoreNotWalkInTestJunctionMiddleware()];
    }

    public function tries(): int
    {
        return 3;
    }

    public function backoff(): array
    {
        $oneMinuteInSeconds = 60;

        return [
            $oneMinuteInSeconds,
            10 * $oneMinuteInSeconds,
            30 * $oneMinuteInSeconds,
        ];
    }

    public function failed(Throwable $exception): void
    {
        Log::error('Junction webhook job failed after all retries', [
            'event' => $this->webhookData->eventType->value,
            'exception' => $exception->getMessage(),
        ]);
    }
}
