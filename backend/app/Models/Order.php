<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

/**
 *
 *
 * @property int $id
 * @property int $user_id
 * @property int $item_total
 * @property int $tax_total
 * @property int $discount_total
 * @property int $shipping_total
 * @property int $grand_total
 * @property string $invoice_number
 * @property string $status
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 * @property int|null $shipping_address_id
 * @property int|null $billing_address_id
 * @property \Illuminate\Support\Carbon|null $deleted_at
 * @property string|null $archived_at
 * @property-read \App\Models\Address|null $billingAddress
 * @property-read \Illuminate\Database\Eloquent\Collection<int, \App\Models\OrderItem> $items
 * @property-read int|null $items_count
 * @property-read \Illuminate\Database\Eloquent\Collection<int, \App\Models\OrderRefund> $refunds
 * @property-read int|null $refunds_count
 * @property-read \App\Models\Address|null $shippingAddress
 * @property-read \Illuminate\Database\Eloquent\Collection<int, \App\Models\Transaction> $transactions
 * @property-read int|null $transactions_count
 * @property-read \App\Models\User $user
 * @method static \Illuminate\Database\Eloquent\Builder|Order newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder|Order newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder|Order onlyTrashed()
 * @method static \Illuminate\Database\Eloquent\Builder|Order query()
 * @method static \Illuminate\Database\Eloquent\Builder|Order whereArchivedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Order whereBillingAddressId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Order whereCreatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Order whereDeletedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Order whereDiscountTotal($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Order whereGrandTotal($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Order whereId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Order whereInvoiceNumber($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Order whereItemTotal($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Order whereShippingAddressId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Order whereShippingTotal($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Order whereStatus($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Order whereTaxTotal($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Order whereUpdatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Order whereUserId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Order withTrashed()
 * @method static \Illuminate\Database\Eloquent\Builder|Order withoutTrashed()
 * @property string $order_number
 * @property string|null $stripe_charge_id
 * @property int|null $shipping_method_id
 * @property string $snapshot
 * @method static \Illuminate\Database\Eloquent\Builder|Order whereOrderNumber($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Order whereShippingMethodId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Order whereSnapshot($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Order whereStripeChargeId($value)
 * @property-read \Illuminate\Database\Eloquent\Collection<int, \App\Models\Dispatch> $dispatches
 * @property-read int|null $dispatches_count
 * @method static \Illuminate\Database\Eloquent\Builder|Order pending()
 * @mixin \Eloquent
 */
class Order extends Model
{
    use HasFactory;
    use SoftDeletes;

    protected $fillable = [
        'user_id',
        'item_total',
        'tax_total',
        'discount_total',
        'shipping_total',
        'grand_total',
        'invoice_number',
        'status',
        'shipping_method_id',
        'shipping_address_id',
        'billing_address_id',
        'snapshot',
        'order_number',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function shippingAddress()
    {
        return $this->belongsTo(Address::class, 'shipping_address_id');
    }

    public function billingAddress()
    {
        return $this->belongsTo(Address::class, 'billing_address_id');
    }

    public function items()
    {
        return $this->hasMany(OrderItem::class);
    }

    public function transactions()
    {
        return $this->belongsToMany(Transaction::class);
    }

    public function refunds()
    {
        return $this->hasMany(OrderRefund::class);
    }

    public function dispatches()
    {
        return $this->hasMany(Dispatch::class);
    }

    // Scopes


    public function scopePending($query)
    {
        return $query->where('status', 'pending');
    }

}
