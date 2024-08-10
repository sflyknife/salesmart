<?php

declare(strict_types=1);

namespace App\GraphQL\Mutations;

use Illuminate\Support\Facades\Auth;

final readonly class Login
{
    /** @param  array{}  $args */
    public function __invoke(null $_, array $args)
    {
        if (Auth::attempt($args['input'])) {
            return Auth::user();
        } else {
            return null;
        }
    }
}
