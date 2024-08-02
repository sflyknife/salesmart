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

        Schema::create('images', function (Blueprint $table) {
            $table->id();
            $table->string('title');
            $table->string('path');
            $table->string('filename');

            $table->timestamps();
            $table->softDeletes();
        });

        Schema::create('categories', function (Blueprint $table) {
            $table->id();
            $table->string('title');
            $table->foreignId('primary_image_id')->nullable()->constrained('images');
            $table->integer('sort_order')->default(0);
            $table->timestamps();
            $table->softDeletes();

            // Indexes
            $table->index('title');
        });

        //
        Schema::create('products', function (Blueprint $table) {
            $table->id();
            $table->string('title');
            $table->text('description');
            $table->foreignId('primary_image_id')->nullable()->constrained('images');
            $table->softDeletes();
            $table->integer('price');
            $table->integer('sale_price')->nullable();
            $table->boolean('on_sale')->default(false);

            // Indexes
            $table->index('title');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('products');
        Schema::dropIfExists('categories');
        Schema::dropIfExists('images');
    }
};
