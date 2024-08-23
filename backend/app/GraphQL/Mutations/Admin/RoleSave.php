<?php

declare(strict_types=1);

namespace App\GraphQL\Mutations\Admin;

use App\Exceptions\OperationNotAllowedException;
use App\Models\Role;
use Illuminate\Support\Str;

final readonly class RoleSave
{
    /** @param  array{}  $args */
    public function __invoke(null $_, array $args)
    {
        $id = $args['id'] ?? null;
        $input = $args['input'];
        if ($id) {
            $role = Role::findOrFail($id);
            if ($role->system) {
                throw new OperationNotAllowedException('Cannot modify system roles');
            }
            $role->fill($input);
            $role->key = Str::slug($role->title);
        } else {
            $role = new Role($input);
            $role->key = Str::slug($role->title);
        }
        $role->save();

        $role->permissions()->sync($input['permissions'] ?? []);
        return $role;
    }
}
