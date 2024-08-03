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
        Schema::create('transactions', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained();
            $table->enum('type', ['charge', 'refund']);
            $table->integer('amount');
            $table->string('status');
            $table->string('payment_method');
            $table->string('payment_gateway');
            $table->string('payment_id');
            $table->string('payment_status');
            $table->string('currency');
            $table->json('data')->nullable();
            $table->timestamps();
        });

        Schema::create('order_transaction', function (Blueprint $table) {
            $table->id();
            $table->foreignId('order_id')->constrained();
            $table->foreignId('transaction_id')->constrained();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('order_transaction');
        Schema::dropIfExists('transactions');
    }
};
