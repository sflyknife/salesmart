<?php

declare(strict_types=1);

namespace App\GraphQL\Queries\Admin;

use App\Models\Role;
use App\Models\User;

final readonly class Staffs
{
    /** @param  array{}  $args */
    public function __invoke(null $_, array $args)
    {
        $input  = $args['input']   ?? [];
        $search = $input['search'] ?? '';

        $customerRole = Role::where('key', 'customer')->first();
        $query        = User::where('role_id', '!=', $customerRole->id);
        if ($search) {
            $query->where(function ($query) use ($search) {
                $query->whereAny(
                    ['first_name', 'last_name', 'email'],
                    'ilike',
                    "%$search%",
                )
                    ->orWhereHas('profile', function ($query) use ($search) {
                        $query->where('phone', 'ilike', "%$search%");
                    });
            });
        }

        return $query;
    }
}
