<?php

declare(strict_types=1);

namespace App\GraphQL\Mutations;

use App\Entities\AuthResult;
use App\Entities\JwtToken;
use App\Exceptions\InvalidInputException;
use App\Models\User;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\UnauthorizedException;
use Ramsey\Uuid\Uuid;

final readonly class PasswordUpdate
{
    /** @param  array{}  $args */
    public function __invoke(null $_, array $args)
    {
        /** @var User $user */
        $user  = Auth::user();
        $input = $args['input'];
        if (!Hash::check($input['current_password'], $user->password)) {
            throw new InvalidInputException('Incorrect password.', 'password', ['current_password']);
        }
        $user->update([
            'password' => Hash::make($input['new_password']),
            'uuid'     => Uuid::uuid4()->toString(),
        ]);
        $user->save();
        $token = new JwtToken($user->uuid, [
            'auth', 'offline_access',
        ]);

        return new AuthResult($token->generateAccessToken(), $token->generateRefreshToken(), $user);
    }
}
