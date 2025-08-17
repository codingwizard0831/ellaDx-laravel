<?php

declare(strict_types=1);

namespace Lightit\Fifty410\Products\Domain\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Carbon;
use Lightit\Fifty410\Products\Domain\Enums\ProductCategory;

/**
 * @property int             $id
 * @property ProductCategory $category
 * @property string|null     $description
 * @property Carbon|null     $created_at
 * @property Carbon|null     $updated_at
 * @property-read Collection<int, \Lightit\Fifty410\Products\Domain\Models\Product> $products
 * @property-read int|null $products_count
 *
 * @method static Builder<static>|ProductType newModelQuery()
 * @method static Builder<static>|ProductType newQuery()
 * @method static Builder<static>|ProductType query()
 * @method static Builder<static>|ProductType whereCategory($value)
 * @method static Builder<static>|ProductType whereCreatedAt($value)
 * @method static Builder<static>|ProductType whereDescription($value)
 * @method static Builder<static>|ProductType whereId($value)
 * @method static Builder<static>|ProductType whereUpdatedAt($value)
 *
 * @mixin \Eloquent
 */
final class ProductType extends Model
{
    protected $table = 'product_types';

    protected $guarded = ['id'];

    protected $casts = [
        'category' => ProductCategory::class,
    ];

    /** @return HasMany<Product, $this> */
    public function products(): HasMany
    {
        return $this->hasMany(Product::class);
    }
}
