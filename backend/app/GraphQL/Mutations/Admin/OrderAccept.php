<?php

declare(strict_types=1);

namespace App\GraphQL\Mutations\Admin;

use App\Exceptions\OperationNotAllowedException;
use App\Models\AuditTrail;
use App\Models\Order;
use App\Services\NotificationService;
use Illuminate\Support\Facades\App;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

final readonly class OrderAccept
{
    /** @param  array{}  $args */
    public function __invoke(null $_, array $args)
    {
        $order = Order::whereOrderNumber($args['order_number'])->firstOrFail();

        if ($order->status !== 'pending') {
            throw new OperationNotAllowedException('Only pending orders can be accepted');
        }

        /** @var NotificationService $notificationService */
        $notificationService = App::make(NotificationService::class, [
            'receiver'  => $order->user,
            'sender'    => null,
            'withEmail' => true,
        ]);

        DB::beginTransaction();
        $order->status = 'processing';

        AuditTrail::create([
            'user_id'        => Auth::user()->id,
            'event'          => 'order:confirm',
            'auditable_id'   => $order->id,
            'auditable_type' => Order::class,
            'old_values'     => json_encode($order->getOriginal()),
            'new_values'     => json_encode($order->getAttributes()),
            'ip_address'     => request()->ip(),
        ]);

        $order->save();
        $notificationService->notifyOrderConfirmed($order);
        DB::commit();
        return $order;
    }
}
