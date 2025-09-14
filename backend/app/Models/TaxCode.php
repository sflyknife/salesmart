<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Testing\Fluent\Concerns\Has;

/**
 * @property int $id
 * @property string $title
 * @property string $code
 * @property string|null $description
 * @property int $percentage
 * @property \Illuminate\Support\Carbon|null $deleted_at
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 * @method static \Illuminate\Database\Eloquent\Builder<static>|TaxCode newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|TaxCode newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|TaxCode onlyTrashed()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|TaxCode query()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|TaxCode whereCode($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|TaxCode whereCreatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|TaxCode whereDeletedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|TaxCode whereDescription($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|TaxCode whereId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|TaxCode wherePercentage($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|TaxCode whereTitle($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|TaxCode whereUpdatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|TaxCode withTrashed(bool $withTrashed = true)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|TaxCode withoutTrashed()
 * @mixin \Eloquent
 */
class TaxCode extends Model
{
    use SoftDeletes;
    use HasFactory;

    protected $fillable = [
        'title',
        'code',
        'description',
        'percentage',
    ];
}
