<?php

declare(strict_types=1);

namespace App\GraphQL\Mutations;

use Illuminate\Support\Facades\Auth;

final readonly class Login
{
    /** @param  array{}  $args */
    public function __invoke(null $_, array $args)
    {
        // TODO implement the resolver
        if (Auth::attempt($args['input'])) {
            // Issue token
            return Auth::user()->email;
        } else {
            // Throw error
            return null;
        }
    }
}
