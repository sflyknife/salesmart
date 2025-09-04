<?php

declare(strict_types=1);

namespace App\GraphQL\Mutations\Product;

use App\Entities\AIPrompt;
use App\Exceptions\InvalidInputException;
use App\Models\Product;
use App\Models\ProductReview;
use App\Services\IAIServiceProvider;
use Illuminate\Support\Facades\App;
use Illuminate\Support\Facades\Auth;

final readonly class ProductReviewCreate
{
    /** @param  array{}  $args */
    public function __invoke(null $_, array $args)
    {
        $input   = $args['input'];
        $product = Product::whereSlug($args['slug'])->firstOrFail();

        $rating = $input['rating'];
        if ($rating < 1 || $rating > 5) {
            throw new InvalidInputException('Rating must be between 1 and 5', 'rating', [
                'rating' => 'Rating must be between 1 and 5',
            ]);
        }

        /** @var IAIServiceProvider $aiService */
        $aiService = App::make(IAIServiceProvider::class);
        $prompt    = "Verify the customer's input for the product '{$product->title}', and find out if the review is relevant and helpful. It must be suitable for a general audience. Review title: >>>";
        $prompt .= $input['title'];
        $prompt .= '<<<. Review content: >>>';
        $prompt .= $input['content'];
        $prompt .= '<<<. Output a JSON string with the format of { pass: boolean; reason: string }';

        $aiPrompt = new AIPrompt(
            content: $prompt,
            background: 'A customer is adding a product review',
            role: 'user',
            maxTokens: 500,
        );

        $response = $aiService->getFastModelResults($aiPrompt);
        try {
            $obj = json_decode($response->content);
            if (!$obj->pass) {
                logger('Validation failed', ['reason' => $obj->reason]);
                throw new InvalidInputException($obj->reason, 'content', [
                    'content' => '',
                ]);
            }

            $review = ProductReview::create([
                'rating'     => $input['rating'],
                'title'      => $input['title'],
                'content'    => $input['content'],
                'product_id' => $product->id,
                'user_id'    => Auth::user()->id,
            ]);

        } catch (InvalidInputException $e) {
            throw $e;
        } catch (\Exception $e) {
            throw new InvalidInputException(
                'The review is not suitable for a general audience.',
                'content',
                [
                    'content' => $input['content'],
                ],
            );
        }
        return $review;
    }
}
