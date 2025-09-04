<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public const NAMES = [
        'timesheet', 'service', 'client',
    ];
    public const SCOPES = ['create', 'view', 'update', 'delete', 'viewAny'];

    /**
     * Run the migrations.
     */
    public function up(): void
    {

        foreach (self::NAMES as $name) {
            foreach (self::SCOPES as $scope) {
                DB::table('permissions')->insert([
                    'title'      => ucfirst($scope) . ' ' . ucfirst($name),
                    'key'        => $name . ':' . $scope,
                    'created_at' => now(),
                    'updated_at' => now(),
                ]);
            }
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        foreach (self::NAMES as $name) {
            foreach (self::SCOPES as $scope) {
                DB::table('permissions')->where('key', $name . ':' . $scope)->delete();
            }
        }
    }
};
