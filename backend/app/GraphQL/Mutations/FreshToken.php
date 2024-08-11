<?php

declare(strict_types=1);

namespace App\GraphQL\Mutations;

use App\Entities\AuthResult;
use App\Entities\JwtToken;
use App\Exceptions\InvalidInputException;
use App\Models\User;

final readonly class FreshToken
{
    /** @param  array{}  $args */
    public function __invoke(null $_, array $args)
    {
        $tokenString = $args['token'];
        $token = JwtToken::parse($tokenString, 'refresh');

        if (!$token) {
            throw new InvalidInputException('Invalid fresh token.', 'INVALID_TOKEN');
        }

        return new AuthResult($token->generateAccessToken(), $token->generateRefreshToken(), User::findByUUID($token->getSubject()));
    }
}
