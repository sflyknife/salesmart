<?php

declare(strict_types=1);

namespace App\GraphQL\Types\Product;

use App\Models\Product;

final readonly class ReviewSummaryField
{
    /** @param  array{}  $args */
    public function __invoke(Product $product, array $args)
    {
        $avg        = $product->reviews()->avg('rating');
        $count      = $product->reviews()->count();
        $breakdowns = $product->reviews()->selectRaw('rating, count(*) as count')->groupBy('rating')->get();

        $breakdownsArray = [];
        $id              = "product-review-summary-{$product->id}";
        for ($i = 5; $i >= 1; $i--) {
            $breakdownsArray[$i] = [
                'id'     => "{$id}-{$i}",
                'rating' => $i,
                'count'  => 0,
            ];
        }
        $breakdowns->each(function ($breakdown) use (&$breakdownsArray) {
            $breakdownsArray[$breakdown->rating]['count'] = $breakdown->count;
        });
        return [
            'id'         => $id,
            'overall'    => $avg ?: 0,
            'count'      => $count,
            'breakdowns' => $breakdownsArray,
        ];
    }
}
