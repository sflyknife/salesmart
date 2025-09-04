<?php

declare(strict_types=1);

namespace App\GraphQL\Queries\Admin;

use App\Models\Category;
use App\Models\Product;
use Illuminate\Contracts\Database\Query\Builder;
use Illuminate\Support\Str;

final readonly class Products
{
    /** @param  array{}  $args */
    public function __invoke(null $_, array $args)
    {
        $input        = $args['input']         ?? [];
        $searchString = $input['searchString'] ?? '';
        $category     = $input['category']     ?? '';
        $filters      = $input['filters']      ?? null;

        $query = Product::query();
        if ($searchString) {
            $query = $query->where('title', 'ilike', "%$searchString%");
        }
        if ($category) {
            $query = $query->whereHas('categories', function ($query) use ($category) {
                $query->where('slug', $category);
            });
        }
        // input ProductFilterInput {
        //     suggestedProducts: [String!]
        //     minPriceInCents: Int
        //     maxPriceInCents: Int
        //     sortBy: String
        //     sortAsc: Boolean
        //     onSale: Boolean
        //     inStock: Boolean
        //     categories: [String!]
        //     startTimestamp: Int
        //     endTimestamp: Int
        //   }
        if ($filters) {
            $categories = [];

            $categoryNames = $filters['categories'] ?? []; // Category names, should do a partial match of the category title
            if (!empty($categoryNames)) {
                $categories = Category::where(function (Builder $sub) use ($categoryNames) {
                    foreach ($categoryNames as $category) {
                        $singular = Str::singular($category);
                        $plural   = Str::plural($singular);
                        $sub->orWhere('title', 'ilike', "%$singular%")
                            ->orWhere('title', 'ilike', "%$plural%");
                    }
                })->take(10)->get();
            }
            if (isset($filters['suggestedProducts'])) {
                $suggestedProducts = $filters['suggestedProducts'];
                $query             = $query->where(function (Builder $sub) use ($suggestedProducts) {
                    foreach ($suggestedProducts as $suggestedProduct) {
                        $singular = Str::singular($suggestedProduct);
                        $plural   = Str::plural($singular);
                        $sub->orWhereLike('title', "%$singular%")
                            ->orWhereLike('title', "%$plural%");
                    }
                });
            }
            if (isset($filters['minPriceInCents'])) {
                $minPriceInCents = $filters['minPriceInCents'];
                $query           = $query->where(function (Builder $sub) use ($minPriceInCents) {
                    $sub->where('price', '>=', $minPriceInCents)
                        ->orWhere(function (Builder $sub) use ($minPriceInCents) {
                            $sub->where('sale_price', '>=', $minPriceInCents)
                                ->where('on_sale', true);
                        });

                });
            }
            if (isset($filters['maxPriceInCents'])) {
                $maxPriceInCents = $filters['maxPriceInCents'];
                $query           = $query->where(function (Builder $sub) use ($maxPriceInCents) {
                    $sub->where('price', '<=', $maxPriceInCents)
                        ->orWhere(function (Builder $sub) use ($maxPriceInCents) {
                            $sub
                                ->whereNotNull('sale_price')
                                ->where('sale_price', '<=', $maxPriceInCents)
                                ->where('on_sale', true);
                        });

                });
            }

            // if (isset($filters['sortBy'])) {
            //     $sortAsc = $filters['sortAsc'] ?? true;
            //     $query = $query->orderBy($filters['sortBy'], $sortAsc ? 'asc' : 'desc');
            // }

            if (isset($filters['onSale'])) {
                $query = $query->where('on_sale', $filters['onSale']);
            }

            if ($categories && $categories->count() > 0) {
                logger('Enter categories scope??');
                $query = $query->whereHas('categories', function ($query) use ($categories) {
                    $query->whereIn('categories.id', $categories->pluck('id'));
                });
            }

            // if (isset($filters['inStock'])) {
            //     $query = $query->whereHas('stocks', function ($query) {
            //         $query->where('quantity', '>', 0);
            //     });
            // }

        }
        return $query;
    }
}
