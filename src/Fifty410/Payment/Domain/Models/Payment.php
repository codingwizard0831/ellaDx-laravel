<?php

declare(strict_types=1);

namespace Lightit\Fifty410\Payment\Domain\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\MorphTo;
use Illuminate\Support\Carbon;
use Lightit\Fifty410\Payment\Domain\Enums\PaymentStatus;

/**
 * @property int           $id
 * @property int           $payable_id
 * @property string        $payable_type
 * @property PaymentStatus $status
 * @property int           $amount_in_cents
 * @property string        $external_id
 * @property Carbon        $created_at
 * @property Carbon        $updated_at
 * @property-read Model    $payable
 *
 * @method static Builder<static>|Payment newModelQuery()
 * @method static Builder<static>|Payment newQuery()
 * @method static Builder<static>|Payment query()
 * @method static Builder<static>|Payment whereAmountInCents($value)
 * @method static Builder<static>|Payment whereCreatedAt($value)
 * @method static Builder<static>|Payment whereExternalId($value)
 * @method static Builder<static>|Payment whereId($value)
 * @method static Builder<static>|Payment wherePayableId($value)
 * @method static Builder<static>|Payment wherePayableType($value)
 * @method static Builder<static>|Payment whereStatus($value)
 * @method static Builder<static>|Payment whereUpdatedAt($value)
 *
 * @property int    $payable_id
 * @property string $payable_type
 *
 * @method static Builder<static>|Payment wherePayableId($value)
 * @method static Builder<static>|Payment wherePayableType($value)
 *
 * @mixin \Eloquent
 */
final class Payment extends Model
{
    protected $guarded = ['id'];

    protected $casts = [
        'status' => PaymentStatus::class,
    ];

    /** @return MorphTo<Model, $this> */
    public function payable(): MorphTo
    {
        return $this->morphTo();
    }
}
