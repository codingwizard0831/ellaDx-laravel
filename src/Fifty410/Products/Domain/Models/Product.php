<?php

declare(strict_types=1);

namespace Lightit\Fifty410\Products\Domain\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Carbon;
use Lightit\Fifty410\Labs\Domain\Models\Lab;

/**
 * @property int         $id
 * @property string      $name
 * @property int         $price_in_cents
 * @property Carbon|null $created_at
 * @property Carbon|null $updated_at
 * @property string      $external_id
 * @property string      $display_name
 * @property Carbon|null $deleted_at
 * @property int         $product_type_id
 * @property-read \Lightit\Fifty410\Products\Domain\Models\ProductType $productType
 *
 * @method static Builder<static>|Product newModelQuery()
 * @method static Builder<static>|Product newQuery()
 * @method static Builder<static>|Product onlyTrashed()
 * @method static Builder<static>|Product query()
 * @method static Builder<static>|Product whereCreatedAt($value)
 * @method static Builder<static>|Product whereDeletedAt($value)
 * @method static Builder<static>|Product whereExternalId($value)
 * @method static Builder<static>|Product whereId($value)
 * @method static Builder<static>|Product whereName($value)
 * @method static Builder<static>|Product wherePriceInCents($value)
 * @method static Builder<static>|Product whereProductTypeId($value)
 * @method static Builder<static>|Product whereUpdatedAt($value)
 * @method static Builder<static>|Product withTrashed()
 * @method static Builder<static>|Product withoutTrashed()
 * @method static Builder<static>|Product whereDisplayName($value)
 *
 * @property-read \Illuminate\Database\Eloquent\Collection<int, Lab> $labs
 * @property-read int|null $labs_count
 * @property string|null $display_name
 *
 * @method static Builder<static>|Product whereDisplayName($value)
 *
 * @mixin \Eloquent
 */
final class Product extends Model
{
    use SoftDeletes;

    protected $guarded = ['id'];

    /** @return HasMany<Lab, $this> */
    public function labs(): HasMany
    {
        return $this->hasMany(Lab::class);
    }

    /** @return BelongsTo<ProductType, $this> */
    public function productType(): BelongsTo
    {
        return $this->belongsTo(ProductType::class);
    }
}
