<?php

declare(strict_types=1);

namespace Lightit\Fifty410\Patients\Domain\Events;

use Illuminate\Foundation\Events\Dispatchable;

final class PatientCreatedEvent
{
    use Dispatchable;

    public function __construct(
        public readonly string $patientId,
    ) {
    }
}
