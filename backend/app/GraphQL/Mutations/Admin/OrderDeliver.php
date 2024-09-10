<?php

declare(strict_types=1);

namespace App\GraphQL\Mutations\Admin;

use App\Models\AuditTrail;
use App\Models\Order;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

final readonly class OrderDeliver
{
    /** @param  array{}  $args */
    public function __invoke(null $_, array $args)
    {
        /** @var Order $order */
        $order = Order::whereOrderNumber($args['order_number'])->firstOrFail();

        DB::beginTransaction();
        $order->status = 'delivered';

        AuditTrail::create([
            'user_id'        => Auth::user()->id,
            'event'          => 'order:deliver',
            'auditable_id'   => $order->id,
            'auditable_type' => Order::class,
            'old_values'     => json_encode($order->getOriginal()),
            'new_values'     => json_encode($order->getAttributes()),
            'ip_address'     => request()->ip(),
        ]);

        $order->save();
        $order->dispatches()->update(['status' => 'delivered', 'delivered_at' => now()]);
        DB::commit();
        return $order;
    }
}
