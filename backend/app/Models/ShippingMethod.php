<?php

namespace App\Models;

use App\Traits\Recorder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

/**
 * @property int $id
 * @property string $title
 * @property string $description
 * @property int $price
 * @property int|null $min_total Minimum total price for shipping
 * @property int|null $max_weight Maximum total weight for shipping
 * @property int|null $max_distance Maximum distance for shipping
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 * @property \Illuminate\Support\Carbon|null $deleted_at
 * @method static \Illuminate\Database\Eloquent\Builder<static>|ShippingMethod newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|ShippingMethod newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|ShippingMethod onlyTrashed()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|ShippingMethod query()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|ShippingMethod whereCreatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|ShippingMethod whereDeletedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|ShippingMethod whereDescription($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|ShippingMethod whereId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|ShippingMethod whereMaxDistance($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|ShippingMethod whereMaxWeight($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|ShippingMethod whereMinTotal($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|ShippingMethod wherePrice($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|ShippingMethod whereTitle($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|ShippingMethod whereUpdatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|ShippingMethod withTrashed(bool $withTrashed = true)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|ShippingMethod withoutTrashed()
 * @mixin \Eloquent
 */
class ShippingMethod extends Model
{
    use HasFactory;
    use SoftDeletes;
    use Recorder;

    protected $fillable = [
        'title',
        'description',
        'price',
        'min_total',
        'max_weight',
        'max_distance',
    ];

    public static function boot()
    {
        parent::boot();

        static::deleting(function (ShippingMethod $shippingMethod) {
            static::recordModelAction($shippingMethod, 'shipping_method:delete', [
                'old_values' => $shippingMethod->toJson(),
            ]);
        });
    }

    public function getSnapshot(): array
    {
        return [
            'id'           => "ShippingMethod:{$this->id}@" . date('YmdHis', $this->updated_at->getTimestamp()),
            'title'        => $this->title,
            'description'  => $this->description,
            'price'        => $this->price,
            'min_total'    => $this->min_total,
            'max_weight'   => $this->max_weight,
            'max_distance' => $this->max_distance,
        ];
    }
}
