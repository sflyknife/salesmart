<?php

namespace App\Services;

use App\Entities\AuthAttemptResult;
use App\Models\User;
use Illuminate\Support\Facades\Auth;

class AuthService
{
    /**
     * Create a new class instance.
     */
    public function __construct()
    {
        //
    }

    public function attempt(string $email, string $password): AuthAttemptResult
    {
        $result = new AuthAttemptResult(false, 'Invalid credentials');
        $success = Auth::guard('web')
            ->attempt([
                'email'    => $email,
                'password' => $password,
                'disabled' => false,
                function ($query) {
                    $query->whereNull('locked_until')
                        ->orWhere('locked_until', '<=', now());
                },
            ]);

        if (!$success) {
            $this->logAttempt($email, false);
            return $result;
        }

        /** @var User $user */
        $user = Auth::guard('web')->user();
        if ($user->locked_until) {
            $user ->locked_until = null;
            $user->save();
        }
        $this->logAttempt($email, true);
        $result->success = true;
        $result->message = 'Login successful';
        return $result;
    }

    private function logAttempt(string $email, bool $successful): void
    {
        $user = User::where('email', $email)->first();
        if (!$user) {
            return;
        }

        if ($user->locked_until && $user->locked_until->isFuture()) {
            return;
        }

        if ($user) {
            $user->attempts()->create([
                'type'       => 'login',
                'ip_address' => request()->ip(),
                'user_agent' => request()->userAgent(),
                'successful' => $successful,
            ]);
        }
        // Get the failed attempts for the last 24 hours
        $failedAttempts = $user->attempts()
            ->where('type', 'login')
            ->where('successful', false)
            ->where('attempted_at', '>=', now()->subDay())
            ->orderBy('attempted_at', 'desc')
            ->get();

        // If the total of attempts in the last 24 hours if 10 or more, lock the user account for 1 day
        if ($failedAttempts->count() >= 10) {
            $user->locked_until = now()->addDay();
            $user->save();
            return;
        }

        // filter by the last hour
        $recentFailedAttempts = $failedAttempts->filter(function ($attempt) {
            return $attempt->attempted_at >= now()->subHour();
        });

        // If there are 5 or more failed attempts, lock the user account for 1 hour
        if ($recentFailedAttempts->count() >= 5) {
            $user->locked_until = now()->addHour();
            $user->save();
        }
    }
}
