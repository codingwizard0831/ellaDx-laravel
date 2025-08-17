<?php

declare(strict_types=1);

namespace Lightit\Fifty410\Patients\Domain\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Support\Carbon;
use Lightit\Shared\Domain\Models\Plan;

/**
 * @property int    $id
 * @property Carbon $created_at
 * @property Carbon $updated_at
 * @property int    $patient_id
 * @property int    $plan_id
 * @property-read Patient $patient
 * @property-read Plan|null $plan
 *
 * @method static Builder<static>|PatientPlan newModelQuery()
 * @method static Builder<static>|PatientPlan newQuery()
 * @method static Builder<static>|PatientPlan query()
 * @method static Builder<static>|PatientPlan whereCreatedAt($value)
 * @method static Builder<static>|PatientPlan whereId($value)
 * @method static Builder<static>|PatientPlan wherePatientId($value)
 * @method static Builder<static>|PatientPlan wherePlanId($value)
 * @method static Builder<static>|PatientPlan whereUpdatedAt($value)
 *
 * @property int $patients
 * @property int $plans
 *
 * @method static Builder<static>|PatientPlan wherePatients($value)
 * @method static Builder<static>|PatientPlan wherePlans($value)
 *
 * @mixin \Eloquent
 */
final class PatientPlan extends Model
{
    protected $guarded = [
        'id',
    ];

    /**
     * @return BelongsTo<Patient, $this>
     */
    public function patient(): BelongsTo
    {
        return $this->belongsTo(Patient::class);
    }

    /**
     * @return HasOne<Plan, $this>
     */
    public function plan(): HasOne
    {
        return $this->hasOne(Plan::class);
    }
}
