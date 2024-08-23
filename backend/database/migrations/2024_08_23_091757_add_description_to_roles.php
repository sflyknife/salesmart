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
        Schema::table('roles', function (Blueprint $table) {
            $table->string('description')->nullable();
        });
        $adminDescription = "System default role for administrators. Admins always have full access to all features.";
        DB::table('roles')->where('key', 'admin')->update(['description' => $adminDescription]);
        $customerDescription = "System default role for customers. New registered users are assigned this role by default. Customers can make purchases, view their orders, and manage their profile.";
        DB::table('roles')->where('key', 'customer')->update(['description' => $customerDescription]);
        $staffDescription = "Staff, or employees, the access can be customised to fit the needs of the organisation.";
        DB::table('roles')->where('key', 'staff')->update(['description' => $staffDescription]);
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('roles', function (Blueprint $table) {
            $table->dropColumn('description');
        });
    }
};
