<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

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
