<?php

declare(strict_types=1);

namespace Lightit\Fifty410\Patients\Domain\Actions;

use Lightit\Fifty410\Patients\Domain\Models\Patient;
use Lightit\Shared\Domain\Models\Plan;

final readonly class GetLastPlanAction
{
    public function execute(Patient $patient): Plan|null
    {
        /** @var Plan|null */
        $latestPlan = $patient->plans()
            ->with(['program', 'program.medication'])
            ->orderBy('patient_plans.created_at', 'desc')
            ->first();

        return $latestPlan;
    }
}
