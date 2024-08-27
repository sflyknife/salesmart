<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class () extends Migration {
    /**
     * Run the migrations.
     */
    public function up(): void
    {

        Schema::table('transactions', function (Blueprint $table) {
            $table->morphs('transactable');
        });

        $orders = DB::table('orders')->get();

        foreach ($orders as $order) {
            $transationId = DB::table('transactions')
                ->insertGetId([
                    'user_id'           => $order->user_id,
                    'type'              => 'charge',
                    'amount'            => $order->grand_total,
                    'status'            => 'completed',
                    'payment_method'    => 'stripe',
                    'payment_gateway'   => 'stripe',
                    'payment_id'        => $order->stripe_charge_id,
                    'payment_status'    => 'succeeded',
                    'currency'          => 'NZD',
                    'transactable_id'   => $order->id,
                    'transactable_type' => 'App\Models\Order',
                    'created_at'        => $order->created_at,
                    'updated_at'        => $order->updated_at,
                ]);


            DB::table('order_transaction')
                ->insert([
                    'order_id'       => $order->id,
                    'transaction_id' => $transationId,
                ]);
        }

        Schema::table('orders', function (Blueprint $table) {
            $table->dropColumn('stripe_charge_id');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('orders', function (Blueprint $table) {
            $table->string('stripe_charge_id')->nullable();
        });

        $transations = DB::table('transactions')
            ->where('transactable_type', 'App\Models\Order')
            ->get();

        foreach ($transations as $transation) {
            DB::table('orders')
                ->where('id', $transation->transactable_id)
                ->update([
                    'stripe_charge_id' => $transation->payment_id,
                ]);

            DB::table('order_transaction')
                ->where('transaction_id', $transation->id)
                ->delete();
        }

        DB::table('transactions')
            ->where('transactable_type', 'App\Models\Order')
            ->delete();

        Schema::table('transactions', function (Blueprint $table) {
            $table->dropMorphs('transactable');
        });
    }
};
