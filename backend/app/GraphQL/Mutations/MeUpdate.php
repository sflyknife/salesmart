<?php

declare(strict_types=1);

namespace App\GraphQL\Mutations;

use App\Models\Image;
use App\Models\User;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;

final readonly class MeUpdate
{
    /** @param  array{}  $args */
    public function __invoke(null $_, array $args)
    {
        /** @var User $user */

        $user  = Auth::user();
        $input = $args['input'];

        DB::beginTransaction();

        $user->update($input);
        $imageFile = $input['image'] ?? null;
        $oldImage  = null;
        if ($imageFile) {
            if ($user->profile->image_id) {
                $oldImage = $user->profile->image->replaceImageFile($imageFile);
            } else {
                $image = Image::createWithUploadedFile($imageFile, $user->id, $user->profile);
                $user->profile->image()->associate($image);
            }
        }
        $user->profile->update($input);
        $user->profile->save();

        $user->save();
        DB::commit();
        if ($oldImage) {
            Storage::delete($oldImage);
        }
        return $user;
    }
}
