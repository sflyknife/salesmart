<?php

namespace App\Services;

use Stripe\Charge;
use Stripe\PaymentIntent;
use Stripe\Refund;
use Stripe\Stripe;
use Stripe\StripeClient;
use Stripe\StripeObject;

class StripeService implements IPaymentService
{
    protected string $currency = 'nzd';
    protected StripeClient $client;
    /**
     * Create a new class instance.
     */
    public function __construct()
    {

        $apiKey = env('STRIPE_SECRET_KEY', 'foo');
        Stripe::setApiKey($apiKey);
        $this->client = new StripeClient($apiKey);
    }

    public function createPaymentIntent(int $amount): StripeObject
    {
        return PaymentIntent::create([
            'amount'   => $amount,
            'currency' => $this->currency,
        ]);
    }

    public function confirmPaymentIntent(string $id): StripeObject
    {
        return $this->client->paymentIntents->confirm($id);
    }

    public function charge(int $amount, string $token, array $metadata = []): StripeObject
    {
        return Charge::create([
            'amount'   => $amount,
            'currency' => $this->currency,
            'source'   => $token,
            'metadata' => $metadata,
        ]);
    }

    public function cancelCharge(string $id): StripeObject
    {
        return Refund::create([
            'charge' => $id,
        ]);
    }

    public function getPaymentIntent(string $id): StripeObject
    {
        return PaymentIntent::retrieve($id);
    }

    public function refundCharge(string $id, int $amount): StripeObject
    {
        return Refund::create([
            'charge' => $id,
            'amount' => $amount,
        ]);
    }
}
