<?php

declare(strict_types=1);

namespace App\GraphQL\Queries\Admin;

use App\Models\Transaction;

final readonly class Transactions
{
    /** @param  array{}  $args */
    public function __invoke(null $_, array $args)
    {
        $input  = $args['input']   ?? [];
        $search = $input['search'] ?? null;
        $type   = $input['type']   ?? null;
        $status = $input['status'] ?? null;

        $query = Transaction::query();

        if ($search) {
            $query->where('number', 'like', "%$search%")->orWhere(function ($query) use ($search) {
                $query->whereHas('customer', function ($query) use ($search) {
                    $arr = explode(' ', $search);
                    if (count($arr) === 1) {
                        $query->where('first_name', 'ilike', "%$search%")
                            ->orWhere('last_name', 'ilike', "%$search%")
                            ->orWhere('email', 'ilike', "%$search%")
                            ->orWhereHas('profile', function ($query) use ($search) {
                                $query->where('phone', 'ilike', "%$search%");
                            });
                    } else {
                        $query->where(function ($query) use ($arr) {
                            $query->where('first_name', 'ilike', "%$arr[0]%")
                                ->where('last_name', 'ilike', "%$arr[1]%");
                        });
                    }
                });
            });
        }
        if ($type) {
            $query->where('type', $type);
        }
        if ($status) {
            $query->where('status', $status);
        }

        return $query;
    }
}
