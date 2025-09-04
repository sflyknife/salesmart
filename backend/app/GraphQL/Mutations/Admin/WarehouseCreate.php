<?php

declare(strict_types=1);

namespace App\GraphQL\Mutations\Admin;

use App\Models\Address;
use App\Models\Image;
use App\Models\User;
use App\Models\Warehouse;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\UnauthorizedException;

final readonly class WarehouseCreate
{
    /** @param  array{}  $args */
    public function __invoke(null $_, array $args)
    {
        /** @var User $user  */
        $user = Auth::user();
        if ($user->role->key !== 'admin') {
            throw new UnauthorizedException('You are not authorized to perform this action');
        }

        DB::beginTransaction();
        $input        = $args['input'];
        $addressInput = $input['address'];

        $address            = new Address($addressInput);
        $address->is_public = true;
        $address->targetable()->associate($user);
        $address->save();

        $warehouse = new Warehouse($input);
        $warehouse->address()->associate($address);

        $warehouse->save();

        $imageFile = $input['image'];
        if ($imageFile) {
            $image = Image::createWithUploadedFile($imageFile, $user->id, $warehouse);
            $warehouse->image()->associate($image);
            $warehouse->save();
        }

        $address->targetable()->associate($warehouse);
        $address->save();
        DB::commit();
        return $warehouse;
    }
}
