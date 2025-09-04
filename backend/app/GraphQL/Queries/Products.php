<?php

declare(strict_types=1);

namespace App\GraphQL\Queries;

use App\Models\Category;
use App\Models\Product;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Str;

final readonly class Products
{
    /** @param  array{}  $args */
    public function __invoke(null $_, array $args)
    {
        $input        = $args['input']         ?? [];
        $searchString = $input['searchString'] ?? '';
        $category     = $input['category']     ?? '';
        $excludes     = $input['excludes']     ?? [];
        $slugs        = $input['slugs']        ?? [];
        $filters      = $input['filters']      ?? null;

        /** @var Builder */
        $query = Product::whereNotNull('live_at');
        if ($searchString) {
            $query = $query->where('title', 'ilike', "%$searchString%");
        }
        if ($category) {
            $query = $query->whereHas('categories', function ($query) use ($category) {
                $query->where('slug', $category);
            });
        }
        if ($excludes) {
            $query = $query->whereNotIn('slug', $excludes);
        }
        if (!empty($slugs)) {
            $query = $query->whereIn('slug', $slugs);
        }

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
            $baseQuery = $query->clone();

            if (isset($filters['suggestedProducts'])) {
                $suggestedProducts = array_reduce($filters['suggestedProducts'], function ($carry, $item) {
                    return array_merge($carry, explode(' ', $item));
                }, []);

                $suggestedProducts = array_unique($suggestedProducts);

                $query = $query->where(function (Builder $sub) use ($suggestedProducts) {
                    foreach ($suggestedProducts as $suggestedProduct) {
                        $singular = Str::singular($suggestedProduct);
                        $plural   = Str::plural($singular);
                        $sub->orWhereLike('title', "%$singular%")
                            ->orWhereLike('title', "%$plural%");
                    }
                });
            }

            if ($categories && $categories->count() > 0 && !$baseQuery->exists()) {
                logger('Enter categories scope??');
                $query = $baseQuery->whereHas('categories', function ($query) use ($categories) {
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
