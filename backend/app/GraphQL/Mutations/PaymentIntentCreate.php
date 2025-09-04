<?php

declare(strict_types=1);

namespace App\GraphQL\Mutations;

use App\Services\StripeService;
use Illuminate\Support\Facades\App;
use Illuminate\Support\Facades\Auth;

final readonly class PaymentIntentCreate
{
    /** @param  array{}  $args */
    public function __invoke(null $_, array $args)
    {
        $user = Auth::user();

        $input  = $args['input'];
        $amount = $input['amount'];


        /** @var StripeService $service */
        $service = App::make(StripeService::class);

        $paymentIntent = $service->createPaymentIntent($amount);

        logger('Payment intent created', ['paymentIntent' => $paymentIntent]);
        return [
            'id'           => $paymentIntent->id,
            'clientSecret' => $paymentIntent->client_secret,
            'amount'       => $paymentIntent->amount,
        ];
    }
}
