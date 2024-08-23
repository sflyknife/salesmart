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
        Schema::table('warehouses', function (Blueprint $table) {
            $table->string('phone')->nullable(false)->default('');
            $table->string('phone')->nullable(false)->default(null)->change();
        });
        Schema::table('addresses', function (Blueprint $table) {
            $table->dropColumn('phone');
            $table->string('title')->nullable(true)->change();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('warehouses', function (Blueprint $table) {
            $table->dropColumn('phone');
        });
        Schema::table('addresses', function (Blueprint $table) {
            $table->string('phone')->nullable();
            $table->string('title')->nullable(false)->default('')->change();
            $table->string('title')->nullable(false)->default(null)->change();
        });
    }
};
