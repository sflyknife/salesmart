<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Schema;

return new class () extends Migration {
    protected array $permissions = [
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
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('roles', function (Blueprint $table) {
            $table->boolean('system')->default(false);
            $table->string('key')->unique();
        });

        Schema::table('permissions', function (Blueprint $table) {
            $table->string('key')->unique();
        });

        DB::table('roles')->insert([
            [
                'name'   => 'Administrator',
                'key'    => 'admin',
                'system' => true,
            ], [
                'name'   => 'Customer',
                'key'    => 'customer',
                'system' => true,
            ], [
                'name'   => 'Staff',
                'key'    => 'staff',
                'system' => false,
            ],
        ]);

        $admin = DB::table('roles')->where('key', 'admin')->first();
        $staff = DB::table('roles')->where('key', 'staff')->first();


        foreach ($this->permissions as $resource => $actions) {
            foreach ($actions as $action) {
                $permissionId = DB::table('permissions')->insertGetId([
                    'name' => $action . ' ' . $resource,
                    'key'  => $action . '.' . $resource,
                ]);

                if ($resource === 'product') {
                    DB::table('permission_role')->insert([
                        'role_id'       => $staff->id,
                        'permission_id' => $permissionId,
                    ]);
                }
            }
        }

        Schema::table('user_profiles', function (Blueprint $table) {
            $table->dropColumn('first_name');
            $table->dropColumn('last_name');
        });
        $userId = DB::table('users')->insertGetId([
            'first_name'        => 'Shawn',
            'last_name'         => 'Huang',
            'email'             => 'shawn.huang@lincolnuni.ac.nz',
            'password'          => Hash::make('password'),
            'email_verified_at' => now(),
            'role_id'           => $admin->id,
        ]);
        DB::table('user_profiles')->insert([
            'user_id' => $userId,
        ]);
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        $superUser = DB::table('users')->where('email', 'shawn.huang@lincolnuni.ac.nz')->first();

        if ($superUser) {
            DB::table('user_profiles')->where('user_id', $superUser->id)->delete();
            DB::table('users')->where('id', $superUser->id)->delete();
        }
        Schema::table('roles', function (Blueprint $table) {
            $table->dropColumn('system');
            $table->dropColumn('key');
        });
        Schema::table('permissions', function (Blueprint $table) {
            $table->dropColumn('key');
        });

        Schema::table('user_profiles', function (Blueprint $table) {
            $table->string('first_name')->default('');
            $table->string('last_name')->default('');
        });
        Schema::table('user_profiles', function (Blueprint $table) {
            $table->string('first_name')->default(null)->change();
            $table->string('last_name')->default(null)->change();
        });

        DB::table('users')->update(['role_id' => null]);
        DB::table('permission_role')->delete();
        DB::table('roles')->delete();
        DB::table('permissions')->delete();
    }
};
