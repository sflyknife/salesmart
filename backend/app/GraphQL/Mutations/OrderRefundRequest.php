<?php

declare(strict_types=1);

namespace App\GraphQL\Mutations;

use App\Models\Order;

final readonly class OrderRefundRequest
{
    /** @param  array{}  $args */
    public function __invoke(null $_, array $args)
    {
        $order = Order::where('order_number', $args['order_number'])->firstOrFail();
        // $input = $args['input'];

        return $order;
    }
}
