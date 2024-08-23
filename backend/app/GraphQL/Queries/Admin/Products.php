<?php

declare(strict_types=1);

namespace App\GraphQL\Queries\Admin;

use App\Models\Product;

final readonly class Products
{
    /** @param  array{}  $args */
    public function __invoke(null $_, array $args)
    {
        $input = $args['input'] ?? [];
        $searchString = $input['searchString'] ?? '';
        $category = $input['category'] ?? '';

        $query = Product::query();
        if ($searchString) {
            $query = $query->where('title', 'ilike', "%$searchString%");
        }
        if ($category) {
            $query = $query->whereHas('categories', function ($query) use ($category) {
                $query->where('slug', $category);
            });
        }
        return $query;
    }
}
