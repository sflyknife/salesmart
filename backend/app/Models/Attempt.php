<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/**
 *
 *
 * @property-read \App\Models\User|null $user
 * @method static \Illuminate\Database\Eloquent\Builder|Attempt newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder|Attempt newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder|Attempt query()
 * @property int $id
 * @property int $user_id
 * @property string $type
 * @property string $ip_address
 * @property string|null $user_agent
 * @property string $attempted_at
 * @property bool $successful
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 * @method static \Illuminate\Database\Eloquent\Builder|Attempt whereAttemptedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Attempt whereCreatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Attempt whereId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Attempt whereIpAddress($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Attempt whereSuccessful($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Attempt whereType($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Attempt whereUpdatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Attempt whereUserAgent($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Attempt whereUserId($value)
 * @mixin \Eloquent
 */
class Attempt extends Model
{
    protected $table = 'attempts';
    protected $fillable = [
        'user_id',
        'type',
        'ip_address',
        'user_agent',
        'attempted_at',
        'successful',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
