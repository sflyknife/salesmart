<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

/**
 *
 *
 * @property int $id
 * @property int $order_id
 * @property string $courier
 * @property string $tracking_number
 * @property string|null $tracking_url
 * @property string $status
 * @property \Illuminate\Support\Carbon|null $delivered_at
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 * @method static \Illuminate\Database\Eloquent\Builder|Dispatch newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder|Dispatch newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder|Dispatch query()
 * @method static \Illuminate\Database\Eloquent\Builder|Dispatch whereCourier($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Dispatch whereCreatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Dispatch whereDeliveredAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Dispatch whereId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Dispatch whereOrderId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Dispatch whereStatus($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Dispatch whereTrackingNumber($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Dispatch whereTrackingUrl($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Dispatch whereUpdatedAt($value)
 * @property-read \App\Models\Order $order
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
