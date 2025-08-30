<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

/**
 * @property int $id
 * @property int $order_refund_id
 * @property int $order_item_id
 * @property int $quantity
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 * @property-read \App\Models\OrderItem $orderItem
 * @property-read \App\Models\OrderRefund $orderRefund
 * @method static \Illuminate\Database\Eloquent\Builder<static>|OrderRefundItem newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|OrderRefundItem newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|OrderRefundItem query()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|OrderRefundItem whereCreatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|OrderRefundItem whereId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|OrderRefundItem whereOrderItemId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|OrderRefundItem whereOrderRefundId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|OrderRefundItem whereQuantity($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|OrderRefundItem whereUpdatedAt($value)
 * @mixin \Eloquent
 */
class OrderRefundItem extends Model
{
    use HasFactory;

    protected $fillable = [
        'order_refund_id',
        'order_item_id',
        'quantity',
    ];

    public function orderRefund()
    {
        return $this->belongsTo(OrderRefund::class);
    }

    public function orderItem()
    {
        return $this->belongsTo(OrderItem::class);
    }
}
