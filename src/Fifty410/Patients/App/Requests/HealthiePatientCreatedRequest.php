<?php

declare(strict_types=1);

namespace Lightit\Fifty410\Patients\App\Requests;

use Lightit\Shared\App\Requests\HealthieWebHookRequest;
use Lightit\Shared\Domain\Enums\HealthieEventType;

final class HealthiePatientCreatedRequest extends HealthieWebHookRequest
{
    protected function expectedEventType(): HealthieEventType
    {
        return HealthieEventType::PatientCreated;
    }
}
