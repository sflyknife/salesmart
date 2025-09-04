<?php

declare(strict_types=1);

namespace App\GraphQL\Mutations\Admin;

use App\Models\Address;
use App\Models\User;
use App\Models\Warehouse;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\UnauthorizedException;

final readonly class WarehouseUpdate
{
    /** @param  array{}  $args */
    public function __invoke(null $_, array $args)
    {
        /** @var User $user  */
        $user = Auth::user();
        if ($user->role->key !== 'admin') {
            throw new UnauthorizedException('You are not authorized to perform this action');
        }
        $id = $args['id'];

        /** @var Warehouse $warehouse */
        $warehouse = Warehouse::findOrFail($id);
        $input     = $args['input'];

        DB::beginTransaction();
        $warehouse->fill($input);
        $warehouse->save();

        $addressInput = $input['address'] ?? null;
        if ($addressInput) {
            $address = $warehouse->address;
            $address->update($addressInput);
            $address->save();
        }

        $imageFile        = $input['image'] ?? null;
        $currentImageFile = null;
        if ($imageFile) {
            $currentImageFile = $warehouse->image->replaceImageFile($imageFile);
        }
        $warehouse->save();

        DB::commit();
        if ($currentImageFile) {
            Storage::delete($currentImageFile);
        }

        return $warehouse;
    }
}
