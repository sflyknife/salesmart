<?php

declare(strict_types=1);

namespace App\GraphQL\Mutations;

use App\Models\Image;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;

/**
 * @deprecated
 */
final readonly class ProfileImageUpload
{
    /** @param  array{}  $args */
    public function __invoke(null $_, array $args)
    {
        /** @var \App\Models\User $user */
        $user    = Auth::user();
        $profile = $user->profile;
        $input   = $args['input'];

        /** @var \Illuminate\Http\UploadedFile $file $imageFile */
        $imageFile = $input['image'];
        $userId    = $input['user_id'];

        if ($userId !== $user->id) {
            $role = $user->role;
            if ($role->key !== 'admin') {
                $role->permissions()->where('key', 'user.edit')->firstOrFail();
            }

        }

        DB::beginTransaction();

        if (!$profile) {
            $profile = $user->profile()->create();
        }
        $oldImageFile = null;

        if ($profile->image_id) {
            $oldImageFile = $profile->image->replaceImageFile($imageFile);
        } else {
            $image = Image::createWithUploadedFile($imageFile, $user->id, $profile);
            $profile->associate($image);
        }

        $profile->save();
        DB::commit();
        if ($oldImageFile) {
            Storage::delete($oldImageFile);
        }
        return $profile;

    }
}
