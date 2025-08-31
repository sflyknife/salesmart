<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

/**
 * @property int $id
 * @property int $order_id
 * @property string $courier
 * @property string $tracking_number
 * @property string|null $tracking_url
 * @property string $status
 * @property \Illuminate\Support\Carbon|null $delivered_at
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 * @property-read \App\Models\Order $order
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Dispatch newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Dispatch newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Dispatch query()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Dispatch whereCourier($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Dispatch whereCreatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Dispatch whereDeliveredAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Dispatch whereId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Dispatch whereOrderId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Dispatch whereStatus($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Dispatch whereTrackingNumber($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Dispatch whereTrackingUrl($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Dispatch whereUpdatedAt($value)
 * @mixin \Eloquent
 */
class Dispatch extends Model
{
    use HasFactory;

    protected $casts = [
        'delivered_at' => 'datetime',
    ];

    protected $fillable = [
        'order_id',
        'courier',
        'tracking_number',
        'tracking_url',
        'status',
        'delivered_at',
    ];

    public function order()
    {
        return $this->belongsTo(Order::class);
    }
}
