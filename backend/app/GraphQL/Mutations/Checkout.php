<?php

declare(strict_types=1);

namespace App\GraphQL\Mutations;

use App\Exceptions\InvalidInputException;
use App\Models\Address;
use App\Models\Order;
use App\Models\Product;
use App\Models\ShippingMethod;
use App\Models\Transaction;
use App\Services\IPaymentService;
use App\Services\NotificationService;
use App\Services\StripeService;
use Illuminate\Support\Facades\App;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

final readonly class Checkout
{
    /** @param  array{}  $args */
    public function __invoke(null $_, array $args)
    {


        /** @var \App\Models\User $customer */
        $customer = Auth::user();

        $input    = $args['input'];
        $items    = $input['items'];
        $slugs    = collect($items)->pluck('slug')->toArray();
        $products = Product::whereIn('slug', $slugs)
            ->get()->keyBy('slug');
        $itemTotal     = 0;
        $discountTotal = 0;
        foreach ($items as $item) {
            $slug    = $item['slug'];
            $product = $products[$slug] ?? null;
            if (!$product) {
                throw new InvalidInputException("Product with slug $slug not found", 'product', [
                    'slug' => $slug,
                ]);
            }
            $price = $product->on_sale && $product->sale_price
                ? $product->sale_price
                : $product->price;
            $itemTotal     += $price * $item['quantity'];
            $discountTotal += $product->price - $price;
        }
        $shipping   = ShippingMethod::findOrFail($input['shippingMethod']);
        $orderTotal = $itemTotal + $shipping->price;
        $gst        = round($orderTotal * 0.15);
        $token      = $input['token'];
        $intentId   = $input['intentId'];


        // $paymentId = ... from Stripe using $itemTotal and $customerId

        /** @var NotificationService $notificationService */
        $notificationService = App::make(NotificationService::class, [
            'receiver'  => $customer,
            'sender'    => null,
            'withEmail' => true,
        ]);

        $charge = null;
        DB::beginTransaction();
        try {
            $shippingAddressData = $input['shippingAddress'] ?? null;
            if ($shippingAddressData) {
                $shippingAddress = new Address(
                    $shippingAddressData,
                );
                $shippingAddress->targetable()->associate($customer);
                $shippingAddress->save();
                if (!$customer->profile->shipping_address_id) {
                    $customer->profile->shipping_address_id = $shippingAddress->id;
                    $customer->profile->save();
                }
            } else {
                $shippingAddress = $customer->profile->shippingAddress;
                if (!$shippingAddress) {
                    throw new InvalidInputException('Shipping address is required', 'shippingAddress');
                }
            }

            $billingAddressData = $input['billingAddress'] ?? null;
            if ($billingAddressData) {
                $billingAddress = new Address(
                    $billingAddressData,
                );
                $billingAddress->targetable()->associate($customer);
                $billingAddress->save();
                if (!$customer->profile->billing_address_id) {
                    $customer->profile->billing_address_id = $billingAddress->id;
                    $customer->profile->save();
                }
            } else {
                $billingAddress = $customer->profile->billingAddress;
                if (!$billingAddress) {
                    throw new InvalidInputException('Billing address is required', 'billingAddress');
                }
            }

            $orderNumber = date('YmdHis') . str_pad((string) mt_rand(1000, 9999), 4, '0', STR_PAD_LEFT);
            $order       = new Order([
                'user_id'             => $customer->id,
                'order_number'        => $orderNumber,
                'item_total'          => $itemTotal,
                'discount_total'      => $discountTotal,
                'shipping_total'      => $shipping->price,
                'grand_total'         => $orderTotal,
                'tax_total'           => $gst,
                'invoice_number'      => '',
                'status'              => 'pending',
                'shipping_method_id'  => $shipping->id,
                'shipping_address_id' => $shippingAddress->id,
                'billing_address_id'  => $billingAddress->id,
                'snapshot'            => json_encode([
                    'shipping_method' => $shipping->getSnapshot(),
                ]),
            ]);
            $order->save();
            foreach ($items as $item) {
                $slug = $item['slug'];
                /** @var Product $product */
                $product = $products[$slug];
                $order->items()->create([
                    'product_id' => $product->id,
                    'price'      => $product->price,
                    'sale_price' => $product->sale_price && $product->on_sale
                        ? $product->sale_price
                        : null,
                    'quantity' => $item['quantity'],
                    'snapshot' => json_encode([
                        'product' => $product->getSnapshot(),
                    ]),
                ]);
            }
            /** @var IPaymentService $service */
            $service = App::make(IPaymentService::class);

            $charge = $service->charge($orderTotal, $token, [
                'order_number' => $orderNumber,
                'customer_id'  => $customer->id,
            ]);

            logger('Charge created', ['charge' => $charge, $charge->id]);
            if (!$charge) {
                throw new \Exception('Failed to create charge');
            }

            $transaction = Transaction::create([
                'user_id'           => $customer->id,
                'type'              => 'charge',
                'amount'            => $orderTotal,
                'status'            => 'completed',
                'payment_method'    => $charge->payment_method,
                'payment_gateway'   => 'stripe',
                'payment_id'        => $charge->id,
                'payment_status'    => $charge->status,
                'currency'          => 'NZD',
                'data'              => json_encode($charge),
                'transactable_id'   => $order->id,
                'transactable_type' => Order::class,
            ]);
            $order->transactions()->attach($transaction);
            $order->save();

            $notificationService->notifyOrderPlaced($order);

            DB::commit();
            return $order;
        } catch (\Exception $e) {
            DB::rollBack();
            if ($charge) {
                $service->cancelCharge($charge->id);
            }
            throw $e;
        }
    }
}
