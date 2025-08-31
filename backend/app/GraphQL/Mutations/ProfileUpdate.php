<?php

declare(strict_types=1);

namespace App\GraphQL\Mutations;

use App\Models\User;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Gate;
use Illuminate\Validation\UnauthorizedException;

final readonly class ProfileUpdate
{
    /** @param  array{}  $args */
    public function __invoke(null $_, array $args)
    {
        $userId = $args['user_id'];
        $input  = $args['input'];

        /** @var User $currentUser */
        $currentUser = Auth::user();
        $user        = $userId ? User::findOrFail($userId) : $currentUser;

        if (!Gate::inspect('update', $user)) {
            throw new UnauthorizedException('You are not authorized to perform this action');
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
