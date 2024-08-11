<?php

namespace App\Entities;

use App\Models\User;

class AuthResult
{
    public function __construct(
        public string $accessToken,
        public string $refreshToken,
        public User $user,
    ) {}
}
