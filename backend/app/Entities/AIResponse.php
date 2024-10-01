<?php

namespace App\Entities;

class AIResponse
{
    /**
     * Create a new class instance.
     */
    public function __construct(
        public string $content,
        public array $fullResponse,
    ) {
        //
    }
}
