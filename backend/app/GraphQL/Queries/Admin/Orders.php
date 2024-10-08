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
        $filter = $input['filter'] ?? null;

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
        logger('=============== order filter', $filter);

        if ($filter) {
            if (isset($filter['startTimestamp'])) {
                $query->where('created_at', '>=', $filter['startTimestamp']);
            }
            if (isset($filter['endTimestamp'])) {
                $query->where('created_at', '<=', $filter['endTimestamp']);
            }
            if (isset($filter['minTotal'])) {
                $query->where('grand_total', '>=', $filter['minTotal']);
            }
            if (isset($filter['maxTotal'])) {
                $query->where('grand_total', '<=', $filter['maxTotal']);
            }
            if (isset($filter['status'])) {
                $query->whereIn('status', $filter['status']);
            }
        }

        return $query;
    }
}
