<?php

declare(strict_types=1);

namespace App\GraphQL\Mutations\Product;

use App\Exceptions\InvalidInputException;
use App\Models\Product;
use App\Models\ProductReview;
use Illuminate\Support\Facades\Auth;

final readonly class ProductReviewCreate
{
    /** @param  array{}  $args */
    public function __invoke(null $_, array $args)
    {
        $input = $args['input'];
        $product = Product::whereSlug($args['slug'])->firstOrFail();

        $rating = $input['rating'];
        if ($rating < 1 || $rating > 5) {
            throw new InvalidInputException('Rating must be between 1 and 5', 'rating', [
                'rating' => 'Rating must be between 1 and 5',
            ]);
        }

        $review = ProductReview::create([
            'rating'     => $input['rating'],
            'title'      => $input['title'],
            'content'    => $input['content'],
            'product_id' => $product->id,
            'user_id'    => Auth::user()->id,
        ]);

        return $review;
    }
}
