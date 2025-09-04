<?php

declare(strict_types=1);

namespace App\GraphQL\Mutations;

use App\Entities\AuthResult;
use App\Entities\JwtToken;
use App\Exceptions\InvalidInputException;
use Illuminate\Support\Facades\Auth;
use App\Models\User;
use App\Services\AuthService;
use Illuminate\Support\Facades\App;

final readonly class Login
{
    /** @param  array{}  $args */
    public function __invoke(null $_, array $args)
    {
        /** @var AuthService $authService */
        $authService = App::make(AuthService::class);
        $input       = $args['input'];

        $result = $authService->attempt(
            $input['email'],
            $input['password'],
        );

        if (!$result->success) {
            throw new InvalidInputException($result->message ?? 'Login failed', $result->failedType ?? 'INVALID_CREDENTIALS');
        }

        /** @var User $user */
        $user = Auth::guard('web')->user();

        $token = new JwtToken($user->uuid, [
            'auth', 'offline_access',
        ]);

        return new AuthResult($token->generateAccessToken(), $token->generateRefreshToken(), $user);
    }

}
