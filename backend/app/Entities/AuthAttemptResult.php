<?php

namespace App\Entities;

class AuthAttemptResult
{
    public bool $success;
    public ?string $message;
    public ?string $failedType;

    /**
     * Create a new class instance.
     */
    public function __construct(bool $success, ?string $message = null, ?string $failedType = null)
    {
        $this->success    = $success;
        $this->message    = $message;
        $this->failedType = $failedType;
    }
}
