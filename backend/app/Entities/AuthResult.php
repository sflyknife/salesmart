<?php

namespace App\Entities;

use App\Models\User;

/**
 * Class AuthResult The entity class for the authentication result.
 * @package App\Entities
 */
class AuthResult
{
    public function __construct(
        /**
         * @var string $accessToken The access token.
         */
        public string $accessToken,
        /**
         * @var string $refreshToken The refresh token.
         */
        public string $refreshToken,

        /**
         * @var User $user The authenticated user.
         */
        public User $user,
    ) {}
}
