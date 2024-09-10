<?php

declare(strict_types=1);

namespace App\GraphQL\Mutations\Admin;

use App\Models\Order;
use App\Models\OrderRefund;
use App\Models\OrderRefundItem;
use App\Models\Transaction;
use App\Services\NotificationService;
use App\Services\StripeService;
use Illuminate\Support\Facades\App;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

final readonly class OrderRefundProcess
{
    /** @param  array{}  $args */
    public function __invoke(null $_, array $args)
    {
        /** @var Order $order */
        $order = Order::whereOrderNumber($args['order_number'])->firstOrFail();

        $input = $args['input'];

        /** @var OrderRefund $orderRefund */
        $orderRefund = $order->refunds()->findOrFail($input['refundId']);

        $approved = $input['approved'];

        DB::beginTransaction();

        /** @var NotificationService $notificationService */
        $notificationService = App::make(NotificationService::class, [
            'receiver'  => $order->user,
            'sender'    => null,
            'withEmail' => true,
        ]);

        if (!$approved) {
            $orderRefund->status = 'declined';
            $orderRefund->notes = $input['notes'];
            $orderRefund->save();

            $orderRefund->items()->each(function (OrderRefundItem $item) {
                $orderItem = $item->orderItem;
                $orderItem->refunded -= $item->quantity;
                $orderItem->save();
            });
            $notificationService->notifyOrderRefundDeclined($order, $orderRefund);
            DB::commit();
            return $order;
        }

        $transaction = $order->transactions()->where('type', 'charge')->firstOrFail();
        $orderRefund->status = 'approved';
        $orderRefund->notes = $input['notes'];
        $orderRefund->save();
        $user = Auth::user();

        $refundTransaction = new Transaction([
            'type'            => 'refund',
            'amount'          => $orderRefund->amount,
            'currency'        => $transaction->currency,
            'payment_id'      => $transaction->payment_id,
            'payment_status'  => 'pending',
            'payment_gateway' => 'stripe',
            'payment_method'  => $transaction->payment_method,
            'user_id'         => $user->id,
            'status'          => 'pending',
        ]);

        $refundTransaction->transactable()->associate($order);
        $refundTransaction->save();
        /** @var StripeService $stripeService */
        $stripeService = App::make(StripeService::class);

        $results = $stripeService->refundCharge($transaction->payment_id, $orderRefund->amount);

        logger('Refund created', ['refund' => $results]);
        DB::commit();

        $refundTransaction->status = 'completed';
        $refundTransaction->payment_status = $results->status;
        $refundTransaction->data = json_encode($results);
        $refundTransaction->payment_id = $results->id;
        $refundTransaction->save();

        $notificationService->notifyOrderRefundApproved($order, $orderRefund);

        DB::commit();
        return $order;
    }
}
