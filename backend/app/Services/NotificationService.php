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
use Carbon\Exceptions\InvalidFormatException;
use Error;
use Illuminate\Database\Eloquent\InvalidCastException;
use Illuminate\Database\Eloquent\JsonEncodingException;
use Illuminate\Contracts\Encryption\EncryptException;
use Illuminate\Database\ClassMorphViolationException;
use Illuminate\Support\Facades\Mail;
use ValueError;
use RuntimeException;
use InvalidArgumentException;

/**
 * Class NotificationService for sending notifications to users
 * @package App\Services
 */
class NotificationService
{
    public function __construct(
        private User $receiver,
        private ?User $sender = null,
        private bool $withEmail = true,
    ) {
        //
    }

    /**
     * Notify user that their order has been confirmed
     * @param Order $order The order that has been confirmed
     */
    public function notifyOrderConfirmed(Order $order)
    {
        $orderLink = $this->getOrderLink($order);
        $message   = <<<EOT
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

    /**
     * Notify user that their order has been dispatched
     * @param Order $order The order that has been dispatched
     * @param Dispatch $dispatch The dispatch record for the order
     *
     * @return Notification The notification record
     */
    public function notifyOrderDispatched(Order $order, Dispatch $dispatch)
    {
        $orderLink    = $this->getOrderLink($order);
        $dispatchedAt = $dispatch->created_at->format('d/m/Y');
        $message      = <<<EOT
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

    /**
     * Notify user that their order has been cancelled
     * @param Order $order The order that has been cancelled
     * @param OrderRefund $refund The refund record for the order
     *
     * @return Notification The notification record
     */
    public function notifyOrderCancelled(Order $order, OrderRefund $refund)
    {
        $orderLink = $this->getOrderLink($order);
        $message   = <<<EOT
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

    /**
     * Notify user that their order has been delivered
     * @param Order $order The order that has been delivered
     * @param Dispatch $dispatch The dispatch record for the order
     * @return Notification The notification record
     */
    public function notifyOrderDelivered(Order $order, Dispatch $dispatch)
    {
        $orderLink    = $this->getOrderLink($order);
        $formatedDate = $dispatch->delivered_at->format('d/m/Y h:i A');
        $message      = <<<EOT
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

    /**
     * Notify user that their refund request has been approved
     * @param Order $order The order that the refund request was made for
     * @param OrderRefund $refund The refund request that was approved
     * @return Notification The notification record
     */
    public function notifyOrderRefundApproved(Order $order, OrderRefund $refund)
    {
        $orderLink = $this->getOrderLink($order);
        $message   = <<<EOT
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

    /**
     * Notify user that their refund request has been declined
     * @param Order $order The order that the refund request was made for
     * @param OrderRefund $refund The refund request that was declined
     */
    public function notifyOrderRefundDeclined(Order $order, OrderRefund $refund)
    {
        $orderLink = $this->getOrderLink($order);

        $message = <<<EOT
            Your refund request for order $orderLink has been rejected. Please contact our support team for more information.<br />
            Reason: {$refund->reason}<br />
            Notes from our team: {$refund->notes}<br />
        EOT;

        // On site notification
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

    /**
     * Notify user that their order has been placed
    */
    public function notifyOrderPlaced(Order $order)
    {
        if ($this->shouldSendEmail()) {
            Mail::to($this->receiver->email)->send(new OrderPlaced($order));
        }
    }

    /**
     * Check if the notification should be sent via email
    */
    private function shouldSendEmail(): bool
    {
        // Check if the user's email is verified
        return $this->withEmail && $this->receiver->email_verified_at;
    }

    /**
     * Get the order link based on the order number
     * @param Order $order
     * @return string The order link in HTML format
     */
    private function getOrderLink(Order $order): string
    {
        return "<a href='/dashboard/my-orders/{$order->order_number}' target='_blank'>{$order->order_number}</a>";
    }
}
