<?php

declare(strict_types=1);

namespace App\GraphQL\Mutations\Admin;

use App\Models\Image;
use App\Models\User;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;

final readonly class StaffCreate
{
    /** @param  array{}  $args */
    public function __invoke(null $_, array $args)
    {
        $input = $args['input'];

        DB::beginTransaction();

        $user = null;
        /** @var Image|null $image */
        $image = null;
        try {
            /** @var User $user */

            $user      = User::create($input);
            $imageFile = $input['image'] ?? null;

            if ($imageFile) {
                $image = Image::createWithUploadedFile($imageFile, Auth::user()->id, $user->profile);
                if ($image) {
                    $user->profile->image()->associate($image);
                    $user->profile->update($input);
                    $user->profile->save();
                }
            }
            DB::commit();
            $image = null;
        } catch (\Exception $e) {
            DB::rollBack();
            throw $e;
        }

        if ($image) {
            Storage::delete($image->path);
        }
        return $user;
    }
}
