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
        $result  = new AuthAttemptResult(false, 'Your email or password is incorrect.', 'INVALID_CREDENTIALS');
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
            $this->logAttempt($email, $result);
            return $result;
        }

        /** @var User $user */
        $user = Auth::guard('web')->user();
        if ($user->locked_until) {
            $user ->locked_until = null;
            $user->save();
        }
        $result->success    = true;
        $result->message    = null;
        $result->failedType = null;

        $this->logAttempt($email, $result);
        return $result;
    }

    private function logAttempt(string $email, AuthAttemptResult $result): void
    {
        $user = User::where('email', $email)->first();
        if (!$user) {
            return;
        }

        if ($user->locked_until && $user->locked_until->isFuture()) {
            $result->message = 'Your account is locked due to too many failed login attempts.'
                . ' Please try again after '
                . $user->locked_until->diffForHumans()
                . ' or contact support.';
            return;
        }

        if ($user) {
            $user->attempts()->create([
                'type'       => 'login',
                'ip_address' => request()->ip(),
                'user_agent' => request()->userAgent(),
                'successful' => $result->success,
            ]);
        }
        $lastSucessfulAttempt = $user->attempts()
            ->where('type', 'login')
            ->where('successful', true)
            ->orderBy('id', 'desc')
            ->first();

        $attemptedSince = $lastSucessfulAttempt ? $lastSucessfulAttempt->attempted_at : now()->subDay();
        /// Use last 24 hours or the last successful attempt, whichever is more recent
        $attemptedSince = max($attemptedSince, now()->subDay());

        // Get the failed attempts for the last 24 hours
        $failedAttempts = $user->attempts()
            ->where('type', 'login')
            ->where('successful', false)
            ->where('attempted_at', '>=', $attemptedSince)
            ->orderBy('attempted_at', 'desc')
            ->get();

        // If the total of attempts in the last 24 hours if 10 or more, lock the user account for 1 day
        if ($failedAttempts->count() >= 10) {
            $user->locked_until = now()->addDay();
            $user->save();
            $result->message = 'Your account has been locked due to too many failed login attempts. '
                . 'Please try again after 1 day or contact support.';
            $result->failedType = 'ACCOUNT_LOCKED';
            return;
        }

        // filter by the last hour
        $recentFailedAttempts = $failedAttempts->filter(function ($attempt) {
            return $attempt->attempted_at >= now()->subHour();
        });

        // If there are 5 or more failed attempts, lock the user account for 1 hour
        if ($recentFailedAttempts->count() >= 5) {
            $user->locked_until = $lastSucessfulAttempt
                ? max($lastSucessfulAttempt->attempted_at, now()->subHour())
                : now()->addHour();
            $user->save();
            $result->message = 'Your account has been locked due to too many failed login attempts. '
                . 'Please try again after 1 hour or contact support.';
            $result->failedType = 'ACCOUNT_LOCKED';
        }
    }
}
