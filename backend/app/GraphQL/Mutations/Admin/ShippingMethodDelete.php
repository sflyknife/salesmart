<?php

declare(strict_types=1);

namespace App\GraphQL\Mutations\Admin;

use App\Models\ShippingMethod;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\UnauthorizedException;

final readonly class ShippingMethodDelete
{
    /** @param  array{}  $args */
    public function __invoke(null $_, array $args)
    {
        $id   = $args['id'];
        $user = Auth::user();

        if ($user->role->key !== 'admin') {
            throw new UnauthorizedException('You are not authorized to delete products');
        }

        /** @var ShippingMethod $shippingMethod */
        $shippingMethod = ShippingMethod::find($id);
        if (!$shippingMethod) {
            return true;
        }

        DB::transaction(function () use ($shippingMethod) {
            $shippingMethod->delete();
        });

        return true;
    }
}
