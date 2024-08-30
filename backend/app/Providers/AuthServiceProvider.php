<?php

namespace App\Providers;

use App\Entities\JwtToken;
use App\Models\User;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\ServiceProvider;

class AuthServiceProvider extends ServiceProvider
{
    /**
     * Register services.
     */
    public function register(): void
    {
        //
    }

    /**
     * Bootstrap services.
     */
    public function boot(): void
    {
        Auth::viaRequest('jwt', function ($request) {
            $auth = $request->header('authorization');
            if (!$auth || !str_starts_with($auth, 'Bearer')) {
                return null;
            }
            $jwt = explode(' ', $auth)[1] ?? null;

            if (!$jwt) {
                return null;
            }
            try {
                $token = JwtToken::parse($jwt);
                if (!$token) {
                    return null;
                }
                logger('Token parsed', ['token' => $token->getPayload()]);

                return User::findByUUID($token->getSubject());
            } catch (\Exception) {
                return null;
            }
        });
    }
}
