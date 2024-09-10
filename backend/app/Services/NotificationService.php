<?php

namespace App\Services;

use App\Mail\OrderCancelled;
use App\Mail\OrderDispatched;
use App\Mail\OrderPlaced;
use App\Mail\OrderRefundApproved;
use App\Mail\OrderRefundDeclined;
use App\Models\Dispatch;
use App\Models\Notification;
use App\Models\Order;
use App\Models\OrderRefund;
use App\Models\User;
use Illuminate\Support\Facades\Mail;

class NotificationService
{
    /**
     * Create a new class instance.
     */
    public function __construct(
        private User $receiver,
        private User|null $sender = null,
        private bool $withEmail = true,
    ) {
        //
    }

    public function notifyOrderConfirmed(Order $order)
    {
        $orderLink = $this->getOrderLink($order);
        $message = <<<EOT
            Your order $orderLink has been confirmed. We are preparing your order for dispatch.
        EOT;

        $notificaiton = new Notification([
            'title'       => 'Order Confirmed',
            'content'     => $message,
            'receiver_id' => $this->receiver->id,
            'sender_id'   => $this->sender?->id,
            'type'        => 'order_confirmed',
        ]);
        $notificaiton->notifiable()->associate($order);

        $notificaiton->save();

        if ($this->shouldSendEmail()) {
            Mail::to($this->receiver->email)->send(new OrderPlaced($order));
        }

        return $notificaiton;
    }

    public function notifyOrderDispatched(Order $order, Dispatch $dispatch)
    {
        $orderLink = $this->getOrderLink($order);
        $dispatchedAt = $dispatch->created_at->format('d/m/Y');
        $message = <<<EOT
            Your order $orderLink has been dispatched.<br />
            Dispatched on: {$dispatchedAt}<br />
            Tracking number: <a href="{$dispatch->tracking_link}">{$dispatch->tracking_number}</a>
        EOT;

        $notificaiton = new Notification([
            'title'       => 'Order Dispatched',
            'content'     => $message,
            'receiver_id' => $this->receiver->id,
            'sender_id'   => $this->sender?->id,
            'type'        => 'order_dispatched',
        ]);
        $notificaiton->notifiable()->associate($order);

        $notificaiton->save();

        if ($this->shouldSendEmail()) {
            Mail::to($this->receiver->email)->send(new OrderDispatched($order, $dispatch));
        }
        return $notificaiton;
    }

    public function notifyOrderCancelled(Order $order, OrderRefund $refund)
    {
        $orderLink = $this->getOrderLink($order);
        $message = <<<EOT
            Your order $orderLink has been cancelled. Your payment of {$refund->amount} has been refunded.<br />
            Reason: {$refund->reason}
        EOT;

        $notificaiton = new Notification([
            'title'       => 'Order Cancelled',
            'content'     => $message,
            'receiver_id' => $this->receiver->id,
            'sender_id'   => $this->sender?->id,
            'type'        => 'order_cancelled',
        ]);
        $notificaiton->notifiable()->associate($order);

        $notificaiton->save();
        if ($this->shouldSendEmail()) {
            Mail::to($this->receiver->email)->send(new OrderCancelled($refund));
        }
        return $notificaiton;
    }

    public function notifyOrderDelivered(Order $order, Dispatch $dispatch)
    {
        $orderLink = $this->getOrderLink($order);
        $formatedDate = $dispatch->delivered_at->format('d/m/Y h:i A');
        $message = <<<EOT
            Your order $orderLink has was delivered on {$formatedDate}. Thank you for shopping with us.
        EOT;

        $notificaiton = new Notification([
            'title'       => 'Order Delivered',
            'content'     => $message,
            'receiver_id' => $this->receiver->id,
            'sender_id'   => $this->sender?->id,
            'type'        => 'order_delivered',
        ]);
        $notificaiton->notifiable()->associate($order);

        $notificaiton->save();
        return $notificaiton;
    }

    public function notifyOrderRefundApproved(Order $order, OrderRefund $refund)
    {
        $orderLink = $this->getOrderLink($order);
        $message = <<<EOT
            Your refund request for order $orderLink has been approved. Your payment of {$refund->amount} has been refunded.<br />
            Reason: {$refund->reason}<br>
            Notes from our team: {$refund->notes}<br />
        EOT;

        $notificaiton = new Notification([
            'title'       => 'Refund Approved',
            'content'     => $message,
            'receiver_id' => $this->receiver->id,
            'sender_id'   => $this->sender?->id,
            'type'        => 'refund_approved',
        ]);
        $notificaiton->notifiable()->associate($order);

        $notificaiton->save();
        if ($this->shouldSendEmail()) {
            Mail::to($this->receiver->email)->send(new OrderRefundApproved($refund));
        }
        return $notificaiton;
    }

    public function notifyOrderRefundDeclined(Order $order, OrderRefund $refund)
    {
        $orderLink = $this->getOrderLink($order);
        $message = <<<EOT
            Your refund request for order $orderLink has been rejected. Please contact our support team for more information.<br />
            Reason: {$refund->reason}<br />
            Notes from our team: {$refund->notes}<br />
        EOT;

        $notificaiton = new Notification([
            'title'       => 'Refund Rejected',
            'content'     => $message,
            'receiver_id' => $this->receiver->id,
            'sender_id'   => $this->sender?->id,
            'type'        => 'refund_rejected',
        ]);
        $notificaiton->notifiable()->associate($order);

        $notificaiton->save();
        if ($this->shouldSendEmail()) {
            Mail::to($this->receiver->email)->send(new OrderRefundDeclined($refund));
        }
        return $notificaiton;
    }

    public function notifyOrderPlaced(Order $order)
    {
        if ($this->shouldSendEmail()) {
            Mail::to($this->receiver->email)->send(new OrderPlaced($order));
        }
    }

    private function shouldSendEmail(): bool
    {
        return $this->withEmail && $this->receiver->email_verified_at;
    }

    private function getOrderLink(Order $order): string
    {
        return "<a href='/dashboard/my-orders/{$order->order_number}'>{$order->order_number}</a>";
    }
}
