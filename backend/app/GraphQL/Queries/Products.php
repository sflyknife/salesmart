<?php

declare(strict_types=1);

namespace App\GraphQL\Queries;

use App\Models\Product;

final readonly class Products
{
    /** @param  array{}  $args */
    public function __invoke(null $_, array $args)
    {
        $input = $args['input'] ?? [];
        $searchString = $input['searchString'] ?? '';
        $category = $input['category'] ?? '';
        $excludes = $input['excludes'] ?? [];

        $query = Product::whereNotNull('live_at');
        if ($searchString) {
            $query = $query->where('name', 'like', "%$searchString%");
        }
        if ($category) {
            $query = $query->whereHas('categories', function ($query) use ($category) {
                $query->where('slug', $category);
            });
        }
        if ($excludes) {
            $query = $query->whereNotIn('slug', $excludes);
        }
        return $query;
    }
}
