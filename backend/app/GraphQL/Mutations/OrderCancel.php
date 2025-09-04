<?php

declare(strict_types=1);

namespace App\GraphQL\Mutations;

use App\Exceptions\OperationNotAllowedException;
use App\Models\AuditTrail;
use App\Models\Order;
use App\Models\OrderRefund;
use App\Models\OrderRefundItem;
use App\Models\Transaction;
use App\Services\StripeService;
use Illuminate\Support\Facades\App;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

final readonly class OrderCancel
{
    /** @param  array{}  $args */
    public function __invoke(null $_, array $args)
    {
        /** @var Order $order */
        $order  = Order::whereOrderNumber($args['order_number'])->firstOrFail();
        $user   = Auth::user();
        $input  = $args['input'];
        $reason = $input['reason'];

        if ($order->status !== 'pending') {
            throw new OperationNotAllowedException('Only pending orders can be cancelled');
        }

        $orderDate = $order->created_at;
        if ($orderDate->diffInHours() < 48) {
            throw new OperationNotAllowedException('Orders can only be cancelled after 48 hours of being placed');
        }

        /** @var StripeService $service */
        $service = App::make(StripeService::class);
        $charge  = $order->transactions()->where('type', 'charge')->orderBy('created_at', 'asc')->first();
        if (!$charge) {
            throw new OperationNotAllowedException('No payment found for this order');
        }
        DB::beginTransaction();

        $refund = new Transaction([
            'type'            => 'refund',
            'amount'          => $charge->amount,
            'currency'        => $charge->currency,
            'payment_id'      => $charge->payment_id,
            'payment_status'  => 'pending',
            'payment_gateway' => 'stripe',
            'payment_method'  => $charge->payment_method,
            'user_id'         => $user->id,
            'status'          => 'pending',
        ]);
        $refund->transactable()->associate($order);
        $refund->save();

        $orderRefund = new OrderRefund([
            'reason'   => $reason,
            'amount'   => $charge->amount,
            'status'   => 'pending',
            'order_id' => $order->id,
        ]);
        $orderRefund->save();

        $order->items()->each(function ($item) use ($orderRefund) {
            OrderRefundItem::create([
                'quantity'        => $item->quantity,
                'order_item_id'   => $item->id,
                'order_refund_id' => $orderRefund->id,
            ]);
        });

        $auditTrail = new AuditTrail([
            'user_id'    => $user->id,
            'event'      => 'order:cancel',
            'ip_address' => request()->ip(),
            'old_values' => $order->toJson(),
        ]);

        $order->status = 'cancelled';
        $order->save();
        $auditTrail->new_values = $order->toJson();
        $auditTrail->auditable()->associate($order);
        $auditTrail->save();
        try {
            $results = $service->cancelCharge($charge->payment_id);
            logger('Refund created', ['refund' => $results]);
            DB::commit();

            $refund->status         = 'completed';
            $refund->payment_status = $results->status;
            $refund->data           = json_encode($results);
            $refund->payment_id     = $results->id;
            $refund->save();

            $orderRefund->status = 'approved';
            $orderRefund->save();

            DB::commit();
            return $order;
        } catch (\Exception $e) {
            Log::error('Refund failed', ['refund' => $e->getMessage()]);
            DB::rollBack();
            throw $e;
        }

        return $order;
    }
}
