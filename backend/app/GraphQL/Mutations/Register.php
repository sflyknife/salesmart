<?php

declare(strict_types=1);

namespace App\GraphQL\Mutations;

use App\Exceptions\InvalidInputException;
use App\Models\Role;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

final readonly class Register
{
    /** @param  array{}  $args */
    public function __invoke(null $_, array $args)
    {
        $input = $args['input'];
        $email = $input['email'];

        // Check if the email is already taken
        $user = User::where('email', $email)->first();
        if ($user) {
            throw new InvalidInputException(
                'Please check your inputs.',
                'EMAIL_TAKEN',
                ['email' => 'Email is already taken'],
            );
        }

        $customerRole = Role::where('key', 'customer')->first();

        // if (strlen($input['password']) < 10) {
        //     throw new InvalidInputException(
        //         'Please check your inputs.',
        //         'INVALID_PASSWORD',
        //         ['password' => 'Password must be at least 10 characters long'],
        //     );
        // }

        $fields             = $input;
        $fields['password'] = Hash::make($fields['password']);
        $user               = new User($fields);
        $user->role()->associate($customerRole);
        $user->save();

        return $user;
    }
}
