<?php

declare(strict_types=1);

namespace App\GraphQL\Mutations\Admin;

use App\Models\AuditTrail;
use App\Models\Order;
use App\Services\NotificationService;
use Illuminate\Support\Facades\App;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

/**
 * Class OrderDeliver used to deliver an order.
 * @package App\GraphQL\Mutations\Admin
 */
final readonly class OrderDeliver
{
    /** @param  array{}  $args */
    public function __invoke(null $_, array $args)
    {
        /** @var Order $order */
        $order = Order::whereOrderNumber($args['order_number'])->firstOrFail();

        /** @var NotificationService $notificationService */
        $notificationService = App::make(NotificationService::class, [
            'receiver'  => $order->user,
            'sender'    => null,
            'withEmail' => true,
        ]);

        DB::beginTransaction();
        // Update the order status
        $order->status = 'delivered';

        // Create an audit trail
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
        // Create a dispatch record
        $order->dispatches()->update(['status' => 'delivered', 'delivered_at' => now()]);

        // Notify the user
        $notificationService->notifyOrderDelivered($order, $order->dispatches->first());
        DB::commit();
        return $order;
    }
}
