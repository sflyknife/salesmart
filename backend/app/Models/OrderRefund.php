<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

/**
 * @property int $id
 * @property int $order_id
 * @property int $amount
 * @property string $reason
 * @property string $status
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 * @property string|null $notes
 * @property-read \Illuminate\Database\Eloquent\Collection<int, \App\Models\Image> $images
 * @property-read int|null $images_count
 * @property-read \Illuminate\Database\Eloquent\Collection<int, \App\Models\OrderRefundItem> $items
 * @property-read int|null $items_count
 * @property-read \App\Models\Order $order
 * @property-read \Illuminate\Database\Eloquent\Collection<int, \App\Models\Transaction> $transactions
 * @property-read int|null $transactions_count
 * @method static \Illuminate\Database\Eloquent\Builder<static>|OrderRefund newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|OrderRefund newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|OrderRefund query()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|OrderRefund whereAmount($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|OrderRefund whereCreatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|OrderRefund whereId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|OrderRefund whereNotes($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|OrderRefund whereOrderId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|OrderRefund whereReason($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|OrderRefund whereStatus($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|OrderRefund whereUpdatedAt($value)
 * @mixin \Eloquent
 */
class OrderRefund extends Model
{
    use HasFactory;

    protected $fillable = [
        'order_id',
        'amount',
        'reason',
        'status',
    ];

    public function order()
    {
        return $this->belongsTo(Order::class);
    }

    public function transactions()
    {
        return $this->hasMany(Transaction::class);
    }

    public function items()
    {
        return $this->hasMany(OrderRefundItem::class);
    }

    public function images()
    {
        return $this->morphMany(Image::class, 'targetable');
    }
}
