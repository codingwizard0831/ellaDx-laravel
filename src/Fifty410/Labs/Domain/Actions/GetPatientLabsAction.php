<?php

declare(strict_types=1);

namespace Lightit\Fifty410\Labs\Domain\Actions;

use Illuminate\Database\Eloquent\Builder;
use Lightit\Fifty410\Labs\Domain\Models\Lab;
use Lightit\Fifty410\Patients\Domain\Models\Patient;

final readonly class GetPatientLabsAction
{
    /**
     * @return Builder<Lab>
     */
    public function execute(
        Patient $patient,
    ): Builder {
        return Lab::query()
            ->where('patient_id', $patient->id)
            ->with(['product.productType', 'payment'])
            ->latest();
    }
}
