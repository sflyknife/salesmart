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
        Schema::table('addresses', function (Blueprint $table) {
            $table->morphs('targetable');
            $table->boolean('is_public')->default(false);
        });

        Schema::table('warehouses', function (Blueprint $table) {
            $table->string('slug')->unique()->nullable();
            $table->foreignId('image_id')->nullable()->constrained();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('addresses', function (Blueprint $table) {
            $table->dropColumn('is_public');
            $table->dropMorphs('targetable');
        });

        Schema::table('warehouses', function (Blueprint $table) {
            $table->dropColumn('slug');
            $table->dropForeign(['image_id']);
        });
    }
};
