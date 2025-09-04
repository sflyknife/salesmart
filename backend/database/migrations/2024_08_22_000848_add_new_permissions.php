<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Str;

return new class extends Migration {
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        DB::table('permission_role')->truncate();
        DB::table('permissions')->truncate();

        Schema::table('roles', function (Blueprint $table) {
            $table->renameColumn('name', 'title');
        });

        Schema::table('permissions', function (Blueprint $table) {
            $table->renameColumn('name', 'title');
        });


        $permissionGroups = ['customer', 'staff', 'product', 'category', 'order', 'warehouse', 'shipping', 'setting'];
        $actions          = [
            'create',
            'update',
            'delete',
            'view',
            'viewAny',
        ];

        foreach ($permissionGroups as $resource) {
            foreach ($actions as $action) {
                DB::table('permissions')->insert([
                    'title'      => $this->getPrettyName($action, $resource),
                    'key'        => "{$resource}.{$action}",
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
        DB::table('permission_role')->truncate();
        DB::table('permissions')->truncate();

        Schema::table('permissions', function (Blueprint $table) {
            $table->renameColumn('title', 'name');
        });

        Schema::table('roles', function (Blueprint $table) {
            $table->renameColumn('title', 'name');
        });

        // Restore old permissions
        $permissions = [
            'user' => [
                'create',
                'read',
                'update',
                'delete',
            ],
            'product' => [
                'create',
                'read',
                'update',
                'delete',
            ],
        ];
        foreach ($permissions as $resource => $actions) {
            foreach ($actions as $action) {
                DB::table('permissions')->insert([
                    'name'       => $this->getPrettyName($action, $resource),
                    'key'        => $action . '.' . $resource,
                    'created_at' => now(),
                    'updated_at' => now(),
                ]);
            }
        }
    }

    private function getPrettyName(string $action, string $resource): string
    {
        $name = Str::snake($action . ' ' . $resource);
        return str_replace('_', ' ', Str::title($name));
    }
};
