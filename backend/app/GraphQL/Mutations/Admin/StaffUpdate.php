<?php

declare(strict_types=1);

namespace App\GraphQL\Mutations\Admin;

use App\Exceptions\OperationNotAllowedException;
use App\Models\Image;
use App\Models\User;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\UnauthorizedException;

final readonly class StaffUpdate
{
    /** @param  array{}  $args */
    public function __invoke(null $_, array $args)
    {
        $input = $args['input'];
        $id    = $args['id'];

        DB::beginTransaction();

        $user      = null;
        $imagePath = null;
        try {
            /** @var User $user */

            $user = User::findOrFail($id);

            if ($user->id === Auth::user()->id) {
                if (in_array('role_id', array_keys($input))) {
                    throw new OperationNotAllowedException('You cannot change your own role', ['role_id']);
                }
                if (in_array('disabled', array_keys($input))) {
                    throw new OperationNotAllowedException('You cannot update your own disabled status', ['disabled']);
                }
            }
            $user->update($input);
            $user->save();

            $profile   = $user->profile;
            $imageFile = $input['image'] ?? null;

            if ($imageFile) {
                if ($profile->image) {
                    $imagePath = $profile->image->replaceImageFile($imageFile);
                } else {
                    $image = Image::createWithUploadedFile($imageFile, Auth::user()->id, $user->profile);
                    if ($image) {
                        $user->profile()->associate($image);
                        $imagePath = $image->path;
                    }
                }
            }
            $user->profile->update($input);
            $user->profile->save();
            $imagePath = null;
            DB::commit();
        } catch (\Exception $e) {
            DB::rollBack();
            throw $e;
        }

        if ($imagePath) {
            Storage::delete($imagePath);
        }
        return $user;
    }
}
