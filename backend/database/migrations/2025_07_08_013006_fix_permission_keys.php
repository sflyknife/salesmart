<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        $rows = DB::table('permissions')->get();

        foreach ($rows as $row) {
            [$permission, $scope] = explode('.', $row->key);
            $newKey               = $permission . ':' . $scope;
            DB::table('permissions')
                ->where('id', $row->id)
                ->update(['key' => $newKey]);
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        $rows = DB::table('permissions')->get();
        foreach ($rows as $row) {
            [$permission, $scope] = explode(':', $row->key);
            $newKey               = $permission . '.' . $scope;
            DB::table('permissions')
                ->where('id', $row->id)
                ->update(['key' => $newKey]);
        }
    }
};
