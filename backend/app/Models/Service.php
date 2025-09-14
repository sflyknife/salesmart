<?php

namespace App\Models;

use App\Traits\Recorder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Facades\Auth;

/**
 * @property int $id
 * @property string $title
 * @property string|null $description
 * @property int $rate
 * @property bool $tax_inclusive
 * @property int|null $tax_code_id
 * @property string $unit
 * @property \Illuminate\Support\Carbon|null $deleted_at
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 * @property-read \App\Models\TaxCode|null $taxCode
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Service newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Service newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Service onlyTrashed()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Service query()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Service whereCreatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Service whereDeletedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Service whereDescription($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Service whereId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Service whereRate($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Service whereTaxCodeId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Service whereTaxInclusive($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Service whereTitle($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Service whereUnit($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Service whereUpdatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Service withTrashed(bool $withTrashed = true)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Service withoutTrashed()
 * @mixin \Eloquent
 */
class Service extends Model
{
    use SoftDeletes;
    use Recorder;
    use HasFactory;

    protected $fillable = [
        'title',
        'description',
        'rate',
        'tax_inclusive',
        'tax_code_id',
        'unit',
    ];

    public static function boot()
    {
        parent::boot();

        static::created(function (self $model) {
            static::recordModelAction($model, 'service:create', [
                'new_data' => $model->toJson(),
            ]);
        });

        static::updating(function (self $model) {
            static::recordModelAction($model, 'service:update', [
                'old_data' => json_encode($model->getDirtyForUpdate(), JSON_FORCE_OBJECT),
                'new_data' => $model->toJson(),
            ]);
        });
    }

    //
    public function taxCode()
    {
        return $this->belongsTo(TaxCode::class, 'tax_code_id');
    }
}
