<?php

declare(strict_types=1);

namespace App\GraphQL\Mutations\Admin;

use App\Models\Image;
use App\Models\User;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\UnauthorizedException;

final readonly class CustomerCreate
{
    /** @param  array{}  $args */
    public function __invoke(null $_, array $args)
    {
        /** @var User $admin */
        $admin = Auth::user();
        if ($admin->role->key !== 'admin') {
            throw new UnauthorizedException('You are not authorized to perform this action.');
        }

        $input = $args['input'];
        /** @var User $customer */
        DB::beginTransaction();

        $customer = User::create($input);
        $profile = $customer->profile;

        $imageFile = $input['image'] ?? null;
        if ($imageFile) {
            $image = Image::createWithUploadedFile($imageFile, $admin->id, $profile);
            $profile->image()->associate($image);
        }
        $profile->update($input);
        $profile->save();
        DB::commit();

        return $customer;
    }
}
