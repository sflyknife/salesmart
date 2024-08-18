<?php

declare(strict_types=1);

namespace App\GraphQL\Mutations\Admin;

use App\Models\AuditTrail;
use App\Models\Product;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\UnauthorizedException;

final readonly class ProductDelete
{
    /** @param  array{}  $args */
    public function __invoke(null $_, array $args)
    {
        $id = $args['id'];
        $user = Auth::user();

        if ($user->role->key !== 'admin') {
            throw new UnauthorizedException('You are not authorized to delete products');
        }

        /** @var Product $category */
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
