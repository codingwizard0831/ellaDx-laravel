<?php

declare(strict_types=1);

namespace Lightit\Shared\App\Requests;

use Lightit\Shared\Domain\Enums\HealthieEventType;

final class HealthieSignedChartNoteRequest extends HealthieWebHookRequest
{
    protected function expectedEventType(): HealthieEventType
    {
        return HealthieEventType::ChartNoteSigned;
    }
}
