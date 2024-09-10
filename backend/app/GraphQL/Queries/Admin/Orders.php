<?php

declare(strict_types=1);

namespace App\GraphQL\Queries\Admin;

use App\Models\Order;

final readonly class Orders
{
    /** @param  array{}  $args */
    public function __invoke(null $_, array $args)
    {
        $input = $args['input'] ?? [];
        $search = $input['search'] ?? null;
        $status = $input['status'] ?? null;

        $query = Order::query();

        if ($search) {
            $query->where(function ($query) use ($search) {
                $query->where('order_number', 'like', "%{$search}%")
                    ->orWhereHas('user', function ($query) use ($search) {
                        if (str_contains($search, '@')) {
                            $query->where('email', 'ilike', "%{$search}%");
                        } elseif(str_contains($search, ' ')) {
                            [$firstName, $lastName] = explode(' ', $search);
                            $query->where('first_name', 'ilike', "%{$firstName}%")
                                ->where('last_name', 'ilike', "%{$lastName}%");
                        } else {
                            $query->where('first_name', 'ilike', "%{$search}%")
                                ->orWhere('last_name', 'ilike', "%{$search}%")
                                ->orWhereHas('profile', function ($query) use ($search) {
                                    $query->where('phone', 'ilike', "%{$search}%");
                                })
                                ->orWhere('email', 'ilike', "%{$search}%");
                        }
                    });
            });
        }
        if ($status) {
            $query->where('status', $status);
        }

        return $query;
    }
}
