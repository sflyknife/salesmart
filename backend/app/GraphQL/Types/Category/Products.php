<?php

declare(strict_types=1);

namespace App\GraphQL\Types\Category;

use App\Models\Category;
use App\Models\Product;

final readonly class Products
{
    /** @param  array{}  $args */
    public function __invoke(Category $category, array $args)
    {
        // $input = $args['input'] ?? [];
        return Product::query()
            ->whereNotNull('live_at')
            ->whereHas('categories', function ($query) use ($category) {
                $query->where('slug', $category->slug);
            });
    }
}
