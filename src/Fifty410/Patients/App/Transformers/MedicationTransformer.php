<?php

declare(strict_types=1);

namespace Lightit\Fifty410\Patients\App\Transformers;

use Flugg\Responder\Transformers\Transformer;
use Lightit\Shared\Domain\Models\Medication;

final class MedicationTransformer extends Transformer
{
    public function transform(Medication $medication): array
    {
        return [
            'name' => $medication->name,
        ];
    }
}
