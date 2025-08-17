<?php

declare(strict_types=1);

namespace Lightit\Fifty410\Patients\App\Transformers;

use Flugg\Responder\Transformers\Transformer;
use Lightit\Shared\Domain\Models\Plan;

final class PlanTransformer extends Transformer
{
    protected $relations = [
        'program' => ProgramTransformer::class,
    ];

    public function transform(Plan $plan): array
    {
        return [
            'name' => $plan->name,
            'initialDosage' => $plan->initial_dosage,
            'description' => $plan->description,
        ];
    }
}
