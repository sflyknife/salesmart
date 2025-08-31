<?php

declare(strict_types=1);

namespace App\GraphQL\Mutations\Admin;

use App\Models\Image;
use App\Models\User;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;

/**
 * Class CustomerUpdate used to update a customer.
 * @package App\GraphQL\Mutations\Admin
 */
final readonly class CustomerUpdate
{
    /** @param  array{}  $args */
    public function __invoke(null $_, array $args)
    {
        /** @var User $admin */
        $admin = Auth::user();

        $input = $args['input'];
        /** @var User $customer */
        $customer = User::findOrFail($args['id']);
        DB::beginTransaction();

        $profile   = $customer->profile;
        $imageFile = $input['image'] ?? null;

        // Replace the image if it exists
        $oldImagePath = null;
        if ($imageFile) {
            if ($profile->image_id) {
                $image        = $profile->image;
                $oldImagePath = $image->replaceImageFile($imageFile);
            } else {
                $image = Image::createWithUploadedFile($imageFile, $admin->id, $profile);
                $profile->image()->associate($image);
            }
        }
        $customer->update($input);
        $profile->update($input);
        $emailVerified = $input['emailVerified'] ?? null;
        if ($emailVerified === true && !$customer->email_verified_at) {
            $customer->email_verified_at = now();
            $customer->save();
        } elseif ($emailVerified === false && $customer->email_verified_at) {
            $customer->email_verified_at = null;
            $customer->save();
        }

        DB::commit();

        if ($oldImagePath) {
            Storage::delete($oldImagePath);
        }
        return $customer;
    }
}
