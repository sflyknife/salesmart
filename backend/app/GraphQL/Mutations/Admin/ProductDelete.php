<?php

declare(strict_types=1);

namespace App\GraphQL\Mutations\Admin;

use App\Models\Product;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

/**
 * Class ProductDelete used to delete a product.
 * @package App\GraphQL\Mutations\Admin
 */
final readonly class ProductDelete
{
    /** @param  array{}  $args */
    public function __invoke(null $_, array $args)
    {
        $id   = $args['id'];
        $user = Auth::user();

        /** @var Product $product */
        $product = Product::find($id);
        if (!$product) {
            return true;
        }

        DB::transaction(function () use ($product) {
            $product->delete();
        });


        return true;
    }
}
