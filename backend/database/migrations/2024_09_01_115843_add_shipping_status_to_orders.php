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
        Schema::table('orders', function (Blueprint $table) {
            DB::statement('ALTER TABLE "orders" DROP CONSTRAINT IF EXISTS orders_status_check');
            DB::statement('UPDATE "orders" SET "status" = \'delivered\' WHERE "status" = \'completed\'');
            DB::statement('ALTER TABLE "orders" ADD CONSTRAINT orders_status_check CHECK ("status" IN (\'pending\', \'processing\', \'dispatched\', \'delivered\', \'declined\', \'cancelled\'))');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('orders', function (Blueprint $table) {
            DB::statement('ALTER TABLE "orders" DROP CONSTRAINT IF EXISTS orders_status_check');
            DB::statement('UPDATE "orders" SET "status" = \'completed\' WHERE "status" IN (\'delivered\', \'dispatched\')');
            DB::statement('ALTER TABLE "orders" ADD CONSTRAINT orders_status_check CHECK ("status" IN (\'pending\', \'processing\', \'completed\', \'declined\', \'cancelled\'))');
        });
    }
};
