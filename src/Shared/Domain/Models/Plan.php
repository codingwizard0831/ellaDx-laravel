<?php

declare(strict_types=1);

namespace Lightit\Shared\Domain\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/**
 * @property int                             $id
 * @property string                          $name
 * @property string                          $initial_dosage
 * @property string                          $stripe_id
 * @property int                             $program_id
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 * @property-read \Lightit\Shared\Domain\Models\Program $program
 *
 * @method static Builder<static>|Plan newModelQuery()
 * @method static Builder<static>|Plan newQuery()
 * @method static Builder<static>|Plan query()
 * @method static Builder<static>|Plan whereCreatedAt($value)
 * @method static Builder<static>|Plan whereId($value)
 * @method static Builder<static>|Plan whereInitialDosage($value)
 * @method static Builder<static>|Plan whereName($value)
 * @method static Builder<static>|Plan whereProgramId($value)
 * @method static Builder<static>|Plan whereStripeId($value)
 * @method static Builder<static>|Plan whereUpdatedAt($value)
 *
 * @property string|null $description
 *
 * @method static Builder<static>|Plan whereDescription($value)
 *
 * @mixin \Eloquent
 */
final class Plan extends Model
{
    protected $table = 'plans';

    protected $guarded = ['id'];

    /**
     * @return BelongsTo<Program, $this>
     */
    public function program(): BelongsTo
    {
        return $this->belongsTo(Program::class);
    }
}
