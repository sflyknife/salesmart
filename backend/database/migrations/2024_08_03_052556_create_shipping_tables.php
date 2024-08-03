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
        Schema::create('addresses', function (Blueprint $table) {
            $table->id();
            $table->string('title');
            $table->string('address1');
            $table->string('address2')->nullable();
            $table->string('city');
            $table->string('suburb');
            $table->string('region')->nullable();
            $table->string('phone')->nullable();
            $table->string('postcode');
        });

        Schema::create('warehouses', function (Blueprint $table) {
            $table->id();
            $table->string('title');
            $table->string('description');
            $table->foreignId('address_id')->constrained('addresses');
        });


        Schema::create('shipping_methods', function (Blueprint $table) {
            $table->id();
            $table->string('title');
            $table->string('description');
            $table->integer('price');

            $table->integer('min_total')->nullable()->comment('Minimum total price for shipping');
            $table->integer('max_weight')->nullable()->comment('Maximum total weight for shipping');
            $table->integer('max_distance')->nullable()->comment('Maximum distance for shipping');

            $table->timestamps();
            $table->softDeletes();
        });

        Schema::create('product_stocks', function (Blueprint $table) {
            $table->id();
            $table->foreignId('product_id')->constrained();
            $table->foreignId('warehouse_id')->constrained();
            $table->integer('quantity');
        });

        Schema::create('product_shipping_method', function (Blueprint $table) {
            $table->id();
            $table->foreignId('product_id')->constrained();
            $table->foreignId('shipping_method_id')->constrained();
        });

        Schema::table('orders', function (Blueprint $table) {
            $table->foreignId('shipping_address_id')->nullable()->constrained('addresses');
            $table->foreignId('billing_address_id')->nullable()->constrained('addresses');

            $table->softDeletes();
            $table->timestamp('archived_at')->nullable();
        });

        Schema::create('dispatches', function (Blueprint $table) {
            $table->id();
            $table->foreignId('order_id')->constrained();
            $table->string('courier');
            $table->string('tracking_number');
            $table->string('tracking_url')->nullable();

            $table->enum('status', ['pending', 'picked_up', 'in_transit', 'out_for_delivery', 'delivered', 'failed'])->default('pending');
            $table->timestamp('delivered_at')->nullable();
            $table->timestamps();
        });

    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('dispatches');

        Schema::table('orders', function (Blueprint $table) {
            $table->dropConstrainedForeignId('shipping_address_id');
            $table->dropConstrainedForeignId('billing_address_id');
            $table->dropSoftDeletes();
            $table->dropColumn('archived_at');
        });

        Schema::dropIfExists('product_shipping_method');
        Schema::dropIfExists('product_stocks');
        Schema::dropIfExists('shipping_methods');
        Schema::dropIfExists('warehouses');
        Schema::dropIfExists('addresses');

    }
};
