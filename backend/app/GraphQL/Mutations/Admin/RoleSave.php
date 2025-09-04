<?php

declare(strict_types=1);

namespace App\GraphQL\Mutations\Admin;

use App\Exceptions\OperationNotAllowedException;
use App\Models\Role;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

/**
 * Class RoleSave used to create/update a role.
 * @package App\GraphQL\Mutations\Admin
 */
final readonly class RoleSave
{
    /** @param  array{}  $args */
    public function __invoke(null $_, array $args)
    {
        $id = $args['id'] ?? null;

        $input = $args['input'];

        DB::beginTransaction();

        // If the role does not exist, create a new one
        if ($id) {
            $role = Role::findOrFail($id);

            // Do not allow to modify system roles
            if ($role->system) {
                throw new OperationNotAllowedException('Cannot modify system roles');
            }

            $role->fill($input);
            $role->key = Str::slug($role->title);
        } else {
            $role      = new Role($input);
            $role->key = Str::slug($role->title);
        }

        $role->save();

        // Sync the permissions
        $role->permissions()->sync($input['permissions'] ?? []);
        DB::commit();
        return $role;
    }
}
