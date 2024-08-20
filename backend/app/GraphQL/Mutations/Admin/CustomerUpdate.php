<?php

declare(strict_types=1);

namespace App\GraphQL\Mutations\Admin;

use App\Models\Image;
use App\Models\User;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\UnauthorizedException;

final readonly class CustomerUpdate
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
        $customer = User::findOrFail($args['id']);
        DB::beginTransaction();

        $profile = $customer->profile;
        $imageFile = $input['image'] ?? null;

        $oldImagePath = null;
        if ($imageFile) {
            if ($profile->image_id) {
                $image = $profile->image;
                $oldImagePath = $image->replaceImageFile($imageFile);
            } else {
                $image = Image::createWithUploadedFile($imageFile, $admin->id, $profile);
                $profile->image()->associate($image);
            }
        }
        $customer->update($input);
        $profile->update($input);
        DB::commit();

        if ($oldImagePath) {
            Storage::delete($oldImagePath);
        }
        return $customer;
    }
}
