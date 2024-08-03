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
        Schema::create('promotions', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->text('description');

            $table->timestamp('start_at');
            $table->timestamp('end_at');
            $table->foreignId('primary_image_id')->nullable()->constrained('images');

            $table->softDeletes();
            $table->timestamps();
        });

        Schema::create('product_promotion', function (Blueprint $table) {
            $table->id();
            $table->foreignId('product_id')->constrained();
            $table->foreignId('promotion_id')->constrained();
            $table->timestamps();
        });

        Schema::create('image_promotion', function (Blueprint $table) {
            $table->id();
            $table->foreignId('promotion_id')->constrained();
            $table->foreignId('image_id')->constrained();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('image_promotion');
        Schema::dropIfExists('product_promotion');
        Schema::dropIfExists('promotions');
    }
};
