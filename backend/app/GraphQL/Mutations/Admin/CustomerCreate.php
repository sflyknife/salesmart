<?php

declare(strict_types=1);

namespace App\GraphQL\Mutations\Admin;

use App\Models\Image;
use App\Models\Role;
use App\Models\User;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\UnauthorizedException;

/**
 * Class CustomerCreate used to create a customer.
 * @package App\GraphQL\Mutations\Admin
 */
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

        /** @var Image|null $image */
        $image = null;
        DB::beginTransaction();

        try {
            // Create the customer

            /** @var User $customer */
            $customer     = new User($input);
            $customerRole = Role::where('key', 'customer')->first();
            $customer->role()->associate($customerRole);
            $customer->save();

            $profile = $customer->profile;

            // Update the profile image if it exists
            $imageFile = $input['image'] ?? null;
            if ($imageFile) {
                $image = Image::createWithUploadedFile($imageFile, $admin->id, $profile);
                $profile->image()->associate($image);
            }
            $profile->update($input);
            $profile->save();
            DB::commit();
        } catch (\Exception $e) {
            DB::rollBack();
            if ($image) {
                Storage::delete($image->path);
            }
            throw $e;
        }

        return $customer;
    }
}
