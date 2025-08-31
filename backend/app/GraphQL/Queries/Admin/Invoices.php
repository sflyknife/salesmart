<?php

declare(strict_types=1);

namespace App\GraphQL\Queries\Admin;

use App\Models\Invoice;

final readonly class Invoices
{
    /** @param  array{}  $args */
    public function __invoke(null $_, array $args)
    {
        $input  = $args['input']   ?? [];
        $search = $input['search'] ?? null;

        $query = Invoice::query();

        if ($search) {
            $query->where('number', 'ilike', "%$search%")->orWhere(function ($query) use ($search) {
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

        return $query;
    }
}
