<?php

namespace App\GraphQL\Mutations;

use App\Entities\JwtToken;

final class Ping
{
    /**
     * @param  null  $_
     * @param  array{}  $args
     */
    public function __invoke($_, array $args)
    {
        $jwt = new JwtToken('ping');
        $reParsed = JwtToken::parse($jwt->generateAccessToken());
        return [
            'version'   => (new JwtToken('ping'))->getExpiration() . ', ' . $reParsed->getExpiration(),
            'timestamp' => new \DateTime(),
        ];
    }
}
