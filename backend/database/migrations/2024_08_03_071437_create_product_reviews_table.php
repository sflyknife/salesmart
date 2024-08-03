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
        Schema::create('product_reviews', function (Blueprint $table) {
            $table->id();
            $table->foreignId('product_id')->constrained();
            $table->foreignId('user_id')->constrained();
            $table->integer('rating');
            $table->string('title');
            $table->text('content');

            $table->timestamps();
        });

        Schema::create('product_review_comments', function (Blueprint $table) {
            $table->id();
            $table->foreignId('product_review_id')->constrained();
            $table->foreignId('user_id')->constrained();
            $table->text('content');

            $table->timestamps();
        });

        Schema::create('image_product_review', function (Blueprint $table) {
            $table->id();
            $table->foreignId('product_review_id')->constrained();
            $table->foreignId('image_id')->constrained();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('image_product_review');
        Schema::dropIfExists('product_review_comments');
        Schema::dropIfExists('product_reviews');
    }
};
