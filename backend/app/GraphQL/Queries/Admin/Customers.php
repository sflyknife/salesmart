<?php

declare(strict_types=1);

namespace App\GraphQL\Queries\Admin;

use App\Models\Role;
use App\Models\User;
use Illuminate\Contracts\Database\Query\Builder;

final readonly class Customers
{
    /** @param  array{}  $args */
    public function __invoke(null $_, array $args)
    {
        $input  = $args['input']   ?? [];
        $search = $input['search'] ?? '';

        $query = User::query()
            ->whereHas('role', function (Builder $query) {
                logger('role');
                $query->where('key', 'customer');
            });

        if ($search) {
            $query = $query->where(function (Builder $query) use ($search) {
                logger('search');
                $query->where('first_name', 'ilike', "%$search%")
                    ->orWhere('last_name', 'ilike', "%$search%")
                    ->orWhere('email', 'ilike', "%$search%");
            });
        }
        return $query;
    }
}
