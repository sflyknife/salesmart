<?php

declare(strict_types=1);

namespace App\GraphQL\Mutations;

use App\Exceptions\InvalidInputException;
use App\Mail\OrderRefundRequested;
use App\Models\Image;
use App\Models\Order;
use App\Models\OrderRefund;
use App\Models\OrderRefundItem;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Storage;

final readonly class OrderRefundRequest
{
    /** @param  array{}  $args */
    public function __invoke(null $_, array $args)
    {
        /** @var Ordels\User $customer */
        $order       = Order::where('order_number', $args['order_number'])->firstOrFail();
        $input       = $args['input'];
        $reason      = $input['reason'];
        $refundItems = $input['refundItems'];
        if (empty($refundItems)) {
            throw new InvalidInputException('Refund items are required', 'refundItems', [
                'refundItems' => 'At least one refund item is required',
            ]);
        }
        if (count($refundItems) > $order->items->count()) {
            throw new InvalidInputException('Invalid refund items', 'refundItems', [
                'refundItems' => 'Refund items exceed the number of items in the order',
            ]);
        }

        /** @var UploadedFile|null $attachment */
        $attachment = $input['attachment'] ?? null;

        DB::beginTransaction();

        $orderRefund = new OrderRefund([
            'reason'   => $reason,
            'status'   => 'pending',
            'order_id' => $order->id,
            'amount'   => 0,
        ]);
        $orderRefund->save();

        $image = null;
        if ($attachment) {
            $image = Image::createWithUploadedFile($attachment, Auth::user()->id, $orderRefund);
        }
        try {
            $refundTotal = 0;
            foreach ($refundItems as $item) {
                /** @var OrderItem $orderItem */
                $orderItem = $order->items()->where('id', $item['id'])->firstOrFail();
                $quantity  = $item['quantity'];

                if ($quantity > $orderItem->quantity - $orderItem->refunded) {
                    throw new InvalidInputException('Invalid refund quantity', 'refundItems', [
                        'quantity' => 'Refund quantity exceeds the quantity of the item in the order',
                    ]);
                }
                $refundTotal += $quantity * ($orderItem->sale_price ?? $orderItem->price);

                OrderRefundItem::create([
                    'quantity'        => $quantity,
                    'order_item_id'   => $orderItem->id,
                    'order_refund_id' => $orderRefund->id,
                ]);
                $orderItem->refunded += $quantity;
                $orderItem->save();
            }

            $orderRefund->amount = $refundTotal;
            $orderRefund->save();
            DB::commit();
            $image = null;

            Mail::to($order->user->email)
                ->send(new OrderRefundRequested($order, $orderRefund));

        } catch (\Exception $e) {
            if ($image) {
                Storage::delete($image->path);
            }
            throw $e;
        }

        return $order;
    }
}
