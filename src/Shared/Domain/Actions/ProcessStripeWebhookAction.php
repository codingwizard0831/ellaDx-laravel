<?php

declare(strict_types=1);

namespace Lightit\Shared\Domain\Actions;

use Illuminate\Contracts\Bus\Dispatcher;
use Lightit\Shared\App\Jobs\ProcessPaymentSucceededJob;
use Lightit\Shared\Domain\DataTransferObjects\Stripe\StripeWebhookDTO;
use Lightit\Shared\Domain\Enums\StripeEventTypes;

final readonly class ProcessStripeWebhookAction
{
    public function __construct(private Dispatcher $dispatcher)
    {
    }

    public function execute(StripeWebhookDTO $dto): void
    {
        $job = match ($dto->type) {
            StripeEventTypes::PaymentIntentSucceeded => new ProcessPaymentSucceededJob($dto),
        };

        $this->dispatcher->dispatch($job);
    }
}
