<?php

declare(strict_types=1);

namespace App\GraphQL\Mutations;

use App\Entities\AuthResult;
use App\Entities\JwtToken;
use App\Exceptions\InvalidInputException;
use Illuminate\Support\Facades\Auth;

final readonly class Login
{
    /** @param  array{}  $args */
    public function __invoke(null $_, array $args)
    {
        if (!Auth::guard('web')->attempt($args['input'])) {
            throw new InvalidInputException('Username or password is incorrect.', 'INVALID_CREDENTIALS');
        }
        $user = Auth::guard('web')->user();
        if ($user->disabled) {
            throw new InvalidInputException('Your account is suspended, please contact the administrator.', 'ACCOUNT_SUSPENDED');
        }

        $token = new JwtToken($user->uuid, [
            'auth', 'offline_access',
        ]);

        return new AuthResult($token->generateAccessToken(), $token->generateRefreshToken(), $user);
    }
}
