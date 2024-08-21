<?php

declare(strict_types=1);

namespace App\GraphQL\Mutations\Admin;

use App\Models\ProductStock;
use App\Models\User;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\UnauthorizedException;

final readonly class ProductStockSave
{
    /** @param  array{}  $args */
    public function __invoke(null $_, array $args)
    {
        $input = $args['input'];
        /** @var User $user */
        $user = Auth::user();
        if ($user->role->key !== 'admin') {
            throw new UnauthorizedException('You are not authorized to perform this action');
        }

        $productStock = ProductStock::firstOrNew([
            'product_id'   => $input['product_id'],
            'warehouse_id' => $input['warehouse_id'],
        ]);

        $productStock->quantity = $input['quantity'];
        $productStock->save();
        return $productStock;
    }
}
