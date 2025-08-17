<?php

declare(strict_types=1);

namespace Lightit\Fifty410\Labs\Domain\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\MorphOne;
use Illuminate\Support\Carbon;
use Lightit\Fifty410\Labs\Domain\Enums\LabStatus;
use Lightit\Fifty410\Payment\Domain\Models\Payment;
use Lightit\Fifty410\Products\Domain\Models\Product;

/**
 * @property int         $id
 * @property string      $junction_id
 * @property int         $patient_id
 * @property int         $product_id
 * @property LabStatus   $status
 * @property bool        $has_requisition
 * @property Carbon      $created_at
 * @property Carbon      $updated_at
 * @property string|null $deleted_at
 * @property-read Payment|null $payment
 * @property-read Product $product
 *
 * @method static Builder<static>|Lab newModelQuery()
 * @method static Builder<static>|Lab newQuery()
 * @method static Builder<static>|Lab query()
 * @method static Builder<static>|Lab whereCreatedAt($value)
 * @method static Builder<static>|Lab whereDeletedAt($value)
 * @method static Builder<static>|Lab whereId($value)
 * @method static Builder<static>|Lab whereJunctionId($value)
 * @method static Builder<static>|Lab wherePatientId($value)
 * @method static Builder<static>|Lab whereProductId($value)
 * @method static Builder<static>|Lab whereStatus($value)
 * @method static Builder<static>|Lab whereUpdatedAt($value)
 * @method static Builder<static>|Lab whereHasRequisition($value)
 * @method static Builder<static>|Lab whereOngoing()
 *
 * @mixin \Eloquent
 */
final class Lab extends Model
{
    protected $guarded = ['id'];

    protected $casts = [
        'status' => LabStatus::class,
    ];

    /** @return MorphOne<Payment, $this> */
    public function payment(): MorphOne
    {
        return $this->morphOne(Payment::class, 'payable');
    }

    /** @return BelongsTo<Product, $this> */
    public function product(): BelongsTo
    {
        return $this->belongsTo(Product::class);
    }

    /**
     * @param Builder<$this> $query
     *
     * @return Builder<$this>
     * */
    public function scopeWhereOngoing(Builder $query): Builder
    {
        return $query->whereIn('status', [LabStatus::Received, LabStatus::InProgress]);
    }
}
