<?php

namespace App\Models;

use App\Traits\ModelSlug;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

/**
 *
 *
 * @property int $id
 * @property string $title
 * @property string $description
 * @property int $address_id
 * @property-read \App\Models\Address $address
 * @method static \Illuminate\Database\Eloquent\Builder|Warehouse newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder|Warehouse newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder|Warehouse onlyTrashed()
 * @method static \Illuminate\Database\Eloquent\Builder|Warehouse query()
 * @method static \Illuminate\Database\Eloquent\Builder|Warehouse whereAddressId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Warehouse whereDescription($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Warehouse whereId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Warehouse whereTitle($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Warehouse withTrashed()
 * @method static \Illuminate\Database\Eloquent\Builder|Warehouse withoutTrashed()
 * @mixin \Eloquent
 */
class Warehouse extends Model
{
    use HasFactory;
    use SoftDeletes;
    use ModelSlug;

    protected $fillable = [
        'title',
        'description',
        'address_id',
        'slug',
    ];

    public static function boot()
    {
        parent::boot();

        static::creating(function ($warehouse) {
            $warehouse->slug = static::generateSlug($warehouse->title);
        });

        static::updating(function ($warehouse) {
            if ($warehouse->isDirty('title')) {
                $warehouse->slug = static::generateSlug($warehouse->title);
                $warehouse->slug = static::generateSlug($warehouse->title, $warehouse->id);
            }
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
}
