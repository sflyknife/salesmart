<?php

declare(strict_types=1);

namespace App\GraphQL\Mutations;

use App\Models\User;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\UnauthorizedException;

final readonly class ProfileUpdate
{
    /** @param  array{}  $args */
    public function __invoke(null $_, array $args)
    {
        $userId = $args['user_id'];
        $input = $args['input'];

        /** @var User $currentUser */
        $currentUser = Auth::user();
        if ($userId && $currentUser->id !== $userId) {
            $role = $currentUser->role;
            if ($role?->key !== 'admin') {
                throw new UnauthorizedException('You are not authorized to update this profile');
            }
            $user = User::query()->findOrFail($userId);
        } else {
            $user = $currentUser;
        }
        DB::beginTransaction();
        $user->update($input);
        if ($input['phone']) {
            $user->profile->update(['phone' => $input['phone']]);
            $user->profile->save();
        }
        $user->save();
        DB::commit();

        return $user;
    }
}
