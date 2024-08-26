<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class () extends Migration {
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('orders', function (Blueprint $table) {
            $table->string('order_number')->unique()->nullable(false);
            $table->string('invoice_number')->nullable(true)->change();
            $table->string('stripe_charge_id')->nullable();
            $table->foreignId('shipping_method_id')->nullable()->constrained();
            $table->json('snapshot');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('orders', function (Blueprint $table) {
            $table->dropColumn('order_number');
            $table->string('invoice_number')->nullable(false)->change();
            $table->dropColumn('stripe_charge_id');
            $table->dropConstrainedForeignId('shipping_method_id');
            $table->dropColumn('snapshot');
        });
    }
};
