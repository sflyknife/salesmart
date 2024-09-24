<?php

namespace App\Console\Commands;

use App\Mail\OrderDispatched;
use App\Mail\OrderPlaced;
use App\Models\Dispatch;
use App\Models\Invoice;
use App\Models\Order;
use App\Models\OrderItem;
use Illuminate\Console\Command;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Str;

class Fixes extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'app:fixes';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Command description';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        Order::all()->each(function (Order $order) {
            $invoice = Invoice::create([
                'user_id'          => $order->user_id,
                'amount'           => $order->grand_total,
                'paid_at'          => $order->created_at,
                'invoiceable_type' => Order::class,
                'invoiceable_id'   => $order->id,
                'transaction_id'   => $order->transactions()->first()?->id,
            ]);
            $order->invoice_number = $invoice->number;
            $order->save();
        });
    }
}
