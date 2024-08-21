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
            $table->timestamps();
        });

        Schema::table('warehouses', function (Blueprint $table) {
            $table->string('slug')->unique()->nullable();
            $table->foreignId('image_id')->nullable()->constrained();
            $table->timestamps();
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
            $table->dropTimestamps();
        });

        Schema::table('warehouses', function (Blueprint $table) {
            $table->dropColumn('slug');
            $table->dropConstrainedForeignId('image_id');
            $table->dropTimestamps();
        });
    }
};
