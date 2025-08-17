<?php

declare(strict_types=1);

namespace Lightit\Fifty410\Patients\App\Transformers;

use Flugg\Responder\Transformers\Transformer;
use Lightit\Shared\Domain\Models\Program;

final class ProgramTransformer extends Transformer
{
    protected $relations = [
        'medication' => MedicationTransformer::class,
    ];

    public function transform(Program $program): array
    {
        return [
            'lengthInWeeks' => $program->length_in_weeks,
            'name' => $program->name,
        ];
    }
}
