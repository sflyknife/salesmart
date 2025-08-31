<?php

declare(strict_types=1);

namespace App\GraphQL\Queries\Admin;

use App\Models\Product;
use Illuminate\Support\Facades\DB;

final readonly class ReportProducts
{
    /** @param  array{}  $args */
    public function __invoke(null $_, array $args)
    {
        $input = $args['input'];
        $start = $input['start'];
        $end   = $input['end'];
        $flag  = $input['flag'];

        /// sort products by total quantity sold
        if ($flag === 'by-qty') {
            $query = <<<SQL
SELECT
order_items.product_id,
    SUM(order_items.quantity) AS total_quantity
FROM
    orders
JOIN
    order_items ON orders.id = order_items.order_id
WHERE
    orders.created_at BETWEEN ? AND ?
    AND orders.status != 'cancelled'
GROUP BY
    order_items.product_id
ORDER BY
    total_quantity DESC
SQL;
        } else {
            /// sort products by total sales
            $query = <<<SQL
SELECT
order_items.product_id,
    SUM(COALESCE(order_items.sale_price, order_items.price) * order_items.quantity) AS total_sales
FROM
    orders
JOIN
    order_items ON orders.id = order_items.order_id
WHERE
    orders.created_at BETWEEN ? AND ?
    AND orders.status != 'cancelled'
GROUP BY
    order_items.product_id
ORDER BY
    total_sales DESC
SQL;

        }
        $rows     = DB::select($query, [$start, $end]);
        $products = Product::whereIn('id', array_column($rows, 'product_id'))->get()->keyBy('id');
        $data     = [];
        foreach ($rows as $row) {
            $product = $products[$row->product_id];
            $data[]  = [
                'product' => $product,
                'value'   => $flag === 'by-qty' ? $row->total_quantity : $row->total_sales,
            ];
        }
        return $data;
    }
}
