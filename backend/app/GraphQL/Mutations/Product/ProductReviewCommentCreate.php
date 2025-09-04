<?php

declare(strict_types=1);

namespace App\GraphQL\Mutations\Product;

use App\Models\Product;
use Illuminate\Support\Facades\Auth;

final readonly class ProductReviewCommentCreate
{
    /** @param  array{}  $args */
    public function __invoke(null $_, array $args)
    {
        $input = $args['input'];
        /** @var Product */
        $product = Product::whereSlug($args['slug'])->firstOrFail();

        $reviewId = $input['reviewId'];
        $review   = $product->reviews()->findOrFail($reviewId);

        $comment = $review->comments()->create([
            'user_id' => Auth::user()->id,
            'content' => $input['content'],
        ]);

        return $comment;
    }
}
