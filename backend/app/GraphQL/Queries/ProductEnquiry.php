<?php

declare(strict_types=1);

namespace App\GraphQL\Queries;

use App\Entities\AIPrompt;
use App\Entities\AIResponse;
use App\Models\Product;
use App\Models\ShippingMethod;
use App\Services\IAIServiceProvider;
use Illuminate\Support\Facades\App;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Cache;

final readonly class ProductEnquiry
{
    /** @param  array{}  $args */
    public function __invoke(null $_, array $args)
    {
        $input = $args['input'];

        $user   = Auth::user();
        $userId = $user ? $user->id : 'public';

        /** @var Product $product */
        $product = Product::whereSlug($input['slug'])->firstOrFail();
        $enquiry = $input['enquiry'];

        $productData = [
            'title'          => $product->title,
            'description'    => $product->meta_description,
            'price_in_cents' => $product->price,
            'category'       => $product->categories()->first()->title,
            'in_stock'       => $product->stocks()->sum('quantity') > 0,
        ];

        if ($product->on_sale) {
            $productData['sale_price_in_cents'] = $product->sale_price;
        }
        $shippingMethods = ShippingMethod::all();

        $productData['shipping_methods'] = $shippingMethods->map(function ($method) {
            return [
                'title'          => $method->title,
                'price_in_cents' => $method->price / 100,
                'description'    => $method->description,
            ];
        })->toArray();

        $background = 'You are a customer service answering a product enquiry. No greetings are needed. If the enquiry is not product related, politely ask the them to rephrase the question.';

        $prompt = "The customer's input: \n" . $enquiry;
        $prompt .= "\n\n Product data: " . json_encode($productData);


        $cacheKey = "{$userId}:{$background}:{$prompt}";

        try {
            /** @var AIResponse $response */
            $response = Cache::remember($cacheKey, now()->addHour(), function () use ($prompt, $background) {
                $aiPrompt = new AIPrompt(
                    content: $prompt,
                    maxTokens: 512,
                    background: $background,
                );

                /** @var IAIServiceProvider $service */
                $service = App::make(IAIServiceProvider::class);
                return $service->getFastModelResults($aiPrompt);
            });

            return [
                'enquiry'  => $enquiry,
                'response' => $response->content,
            ];
        } catch (\Exception $e) {
            logger()->error('ProductEnquiry', ['error' => $e->getMessage()]);
            return [
                'enquiry' => $enquiry,
                'error'   => 'Sorry, we could not process your request at this time. Please try again later.',
            ];
        }
    }
}
