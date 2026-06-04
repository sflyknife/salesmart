<?php

namespace App\Models;

use App\Traits\ModelSlug;
use App\Traits\Recorder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

/**
 * @property int $id
 * @property string $title
 * @property string $description
 * @property int $address_id
 * @property \Illuminate\Support\Carbon|null $deleted_at
 * @property string|null $slug
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 * @property int|null $image_id
 * @property string $phone
 * @property-read \App\Models\Address $address
 * @property-read \App\Models\Image|null $image
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Warehouse newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Warehouse newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Warehouse onlyTrashed()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Warehouse query()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Warehouse whereAddressId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Warehouse whereCreatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Warehouse whereDeletedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Warehouse whereDescription($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Warehouse whereId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Warehouse whereImageId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Warehouse wherePhone($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Warehouse whereSlug($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Warehouse whereTitle($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Warehouse whereUpdatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Warehouse withTrashed(bool $withTrashed = true)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Warehouse withoutTrashed()
 * @mixin \Eloquent
 */
class Warehouse extends Model
{
    use HasFactory;
    use SoftDeletes;
    use ModelSlug;
    use Recorder;

    protected $fillable = [
        'title',
        'phone',
        'description',
        'address_id',
    ];

    public static function boot()
    {
        parent::boot();

        static::creating(function ($warehouse) {
            $warehouse->slug = static::generateSlug($warehouse->title);
        });

        static::updating(function ($warehouse) {
            if ($warehouse->isDirty('title')) {
                $warehouse->slug = static::generateSlug($warehouse->title, $warehouse->id);
            }
        });

        static::deleting(function ($warehouse) {
            static::recordModelAction($warehouse, 'warehouse:delete');
        });

    }

    public function image()
    {
        return $this->belongsTo(Image::class);
    }


    public function address()
    {
        return $this->belongsTo(Address::class);
    }

    public function productStocks()
    {
        return $this->hasMany(ProductStock::class);
    }
}
