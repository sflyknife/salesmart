<?php

namespace App\Models;

use App\Traits\ModelSlug;
use App\Traits\Recorder;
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
 * @property \Illuminate\Support\Carbon|null $deleted_at
 * @property string|null $slug
 * @property int|null $image_id
 * @property-read \App\Models\Image|null $image
 * @method static \Illuminate\Database\Eloquent\Builder|Warehouse whereDeletedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Warehouse whereImageId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Warehouse whereSlug($value)
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 * @property string $phone
 * @method static \Illuminate\Database\Eloquent\Builder|Warehouse whereCreatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Warehouse wherePhone($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Warehouse whereUpdatedAt($value)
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
}
