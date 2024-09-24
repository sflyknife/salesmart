<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Invoice extends Model
{
    use HasFactory;

    protected $fillable = [
        'customer_id',
        'amount',
        'paid_at',
        'transaction_id',
        'invoiceable_type',
        'invoiceable_id',
    ];

    protected $casts = [
        'paid_at' => 'datetime',
    ];

    public static function boot()
    {
        parent::boot();

        static::creating(function ($invoice) {
            if ($invoice->number) {
                return;
            }
            $last = Invoice::query()->orderByDesc('id')->first();
            $number = 'INV-000001';
            if ($last) {
                $number = 'INV-' . str_pad((int) substr($last->number, 4) + 1, 6, '0', STR_PAD_LEFT);
                logger($number, ['last' => $last->number]);
            }
            $invoice->number = $number;
        });
    }

    public function customer()
    {
        return $this->belongsTo(User::class);
    }

    public function transaction()
    {
        return $this->belongsTo(Transaction::class);
    }

    public function invoiceable()
    {
        return $this->morphTo();
    }
}
