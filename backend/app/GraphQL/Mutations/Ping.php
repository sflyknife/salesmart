<?php

namespace App\GraphQL\Mutations;

final class Ping
{
    /**
     * @param  null  $_
     * @param  array{}  $args
     */
    public function __invoke($_, array $args)
    {
        return [
            'version'   => \app()->version(),
            'timestamp' => new \DateTime(),
        ];
    }
}
