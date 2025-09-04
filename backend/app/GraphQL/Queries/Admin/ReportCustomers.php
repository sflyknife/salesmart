<?php

declare(strict_types=1);

namespace App\GraphQL\Queries\Admin;

use App\Models\User;
use Illuminate\Support\Facades\DB;

final readonly class ReportCustomers
{
    /** @param  array{}  $args */
    public function __invoke(null $_, array $args)
    {
        $input = $args['input'];
        $start = $input['start'];
        $end   = $input['end'];
        $flag  = $input['flag'];

        if ($flag === 'by-qty') {
            // Sort user by user.orders.sum(order_items.quantity)
            $query = <<<SQL
SELECT
    users.id,
    SUM(order_items.quantity) AS total_quantity
FROM
    users
JOIN
    orders ON users.id = orders.user_id
JOIN
    order_items ON orders.id = order_items.order_id
WHERE
    orders.created_at BETWEEN ? AND ?
    AND orders.status != 'cancelled'
GROUP BY
    users.id
ORDER BY
    total_quantity DESC
SQL;
        } else {
            // Sort user by user.orders.item_total
            $query = <<<SQL
SELECT
    users.id,
    SUM(orders.item_total) AS total_amount
FROM
    users
JOIN
    orders ON users.id = orders.user_id
WHERE
    orders.created_at BETWEEN ? AND ?
    AND orders.status != 'cancelled'
GROUP BY
    users.id
ORDER BY
    total_amount DESC
SQL;
        }

        $rows  = DB::select($query, [$start, $end]);
        $ids   = array_map(fn($row) => $row->id, $rows);
        $users = User::whereIn('id', $ids)->get()->keyBy('id');

        $sorted = [];
        foreach ($rows as $row) {
            $user     = $users[$row->id];
            $sorted[] = [
                'value' => $flag === 'by-qty' ? $row->total_quantity : $row->total_amount,
                'user'  => $user,
            ];
        }
        return $sorted;
    }
}
