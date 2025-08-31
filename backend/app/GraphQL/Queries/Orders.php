<?php

declare(strict_types=1);

namespace App\GraphQL\Queries;

use App\Models\User;
use Illuminate\Support\Facades\Auth;

final readonly class Orders
{
    /** @param  array{}  $args */
    public function __invoke(null $_, array $args)
    {
        $input  = $args['input']   ?? [];
        $search = $input['search'] ?? null;
        $status = $input['status'] ?? null;
        $filter = $input['filter'] ?? null;

        /**@var User $user */
        $user  = Auth::user();
        $query = $user->orders();

        if ($search) {
            $query->where('order_number', 'like', "%{$search}%");
        }

        if ($status) {
            $query->where('status', $status);
        }
        if ($filter) {
            logger('=============== order filter', $input);
        }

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
        $query->orderByDesc('created_at');

        return $query;
    }
}
