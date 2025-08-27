<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/**
 * @property int $id
 * @property string $writable_type
 * @property int $writable_id
 * @property int $amount
 * @property string|null $reason
 * @property int $created_by
 * @property int|null $approved_by
 * @property int|null $rejected_by
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 * @method static \Illuminate\Database\Eloquent\Builder<static>|WriteOff newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|WriteOff newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|WriteOff query()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|WriteOff whereAmount($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|WriteOff whereApprovedBy($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|WriteOff whereCreatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|WriteOff whereCreatedBy($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|WriteOff whereId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|WriteOff whereReason($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|WriteOff whereRejectedBy($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|WriteOff whereUpdatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|WriteOff whereWritableId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|WriteOff whereWritableType($value)
 * @mixin \Eloquent
 */
class WriteOff extends Model
{
    //
}
