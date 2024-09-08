<?php

declare(strict_types=1);

namespace App\GraphQL\Mutations;

use App\Mail\OrderRefundRequested;
use App\Models\Order;
use Illuminate\Support\Facades\Mail;

final readonly class OrderRefundRequest
{
    /** @param  array{}  $args */
    public function __invoke(null $_, array $args)
    {
        /** @var Ordels\User $customer */
        $order = Order::where('order_number', $args['order_number'])->firstOrFail();
        // $input = $args['input'];
        Mail::to($order->user->email)
            ->send(new OrderRefundRequested($order));

        return $order;
    }
}
