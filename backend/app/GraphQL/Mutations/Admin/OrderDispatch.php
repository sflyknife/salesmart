<?php

declare(strict_types=1);

namespace App\GraphQL\Mutations\Admin;

use App\Exceptions\InvalidInputException;
use App\Models\AuditTrail;
use App\Models\Dispatch;
use App\Models\Order;
use App\Services\NotificationService;
use Illuminate\Support\Facades\App;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

/**
 * Class OrderDispatch used to dispatch an order.
 */
final readonly class OrderDispatch
{
    /** @param  array{}  $args */
    public function __invoke(null $_, array $args)
    {
        /** @var Order $order */
        $order = Order::whereOrderNumber($args['order_number'])->firstOrFail();

        $input          = $args['input'];
        $courier        = $input['courier'];
        $trackingNumber = $input['trackingNumber'];
        $trackingUrl    = $input['trackingUrl'] ?? null;

        // Convert the courier name to a tracking URL
        switch ($courier) {
            case 'dhl':
                $trackingUrl = 'https://www.dhl.com/en/express/tracking.html?AWB=' . $trackingNumber;
                $courier     = 'DHL';
                break;
            case 'fedex':
                $trackingUrl = 'https://www.fedex.com/apps/fedextrack/?action=track&trackingnumber=' . $trackingNumber;
                $courier     = 'FedEx';
                break;
            case 'nzpost':
                $courier     = 'NZ Post';
                $trackingUrl = 'https://www.nzpost.co.nz/tools/tracking?trackid=' . $trackingNumber;
                break;
            default:
                if (!$trackingUrl) {
                    throw new InvalidInputException('Invalid courier', 'courier', [
                        'trackingUrl' => 'Tracking URL is required for this courier',
                    ]);
                }
                $courier = 'Courier';
                break;
        }

        /** @var NotificationService $notificationService */
        $notificationService = App::make(NotificationService::class, [
            'receiver'  => $order->user,
            'sender'    => null,
            'withEmail' => true,
        ]);

        DB::beginTransaction();

        // Create a dispatch record
        $dispatch = new Dispatch([
            'courier'         => $courier,
            'tracking_number' => $trackingNumber,
            'tracking_url'    => $trackingUrl,
            'status'          => 'pending',
            'order_id'        => $order->id,
        ]);
        $dispatch->save();

        $order->status = 'dispatched';
        $order->save();

        // Create an audit trail
        AuditTrail::create([
            'user_id'        => Auth::user()->id,
            'event'          => 'order:dispatch',
            'auditable_id'   => $dispatch->id,
            'auditable_type' => Dispatch::class,
            'old_values'     => null,
            'new_values'     => json_encode($dispatch->getAttributes()),
            'ip_address'     => request()->ip(),
        ]);

        // Notify the user
        $notificationService->notifyOrderDispatched($order, $dispatch);

        DB::commit();

        return $order;
    }
}
