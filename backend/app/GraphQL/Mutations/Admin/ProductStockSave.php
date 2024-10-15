<?php

declare(strict_types=1);

namespace App\GraphQL\Mutations\Admin;

use App\Models\ProductStock;

/**
 * Class ProductStockSave used to create/update a product stock.
 * @package App\GraphQL\Mutations\Admin
 */
final readonly class ProductStockSave
{
    /** @param  array{}  $args */
    public function __invoke(null $_, array $args)
    {
        $input = $args['input'];

        $productStock = ProductStock::firstOrNew([
            'product_id'   => $input['product_id'],
            'warehouse_id' => $input['warehouse_id'],
        ]);

        $productStock->quantity = $input['quantity'];
        $productStock->save();
        return $productStock;
    }
}
