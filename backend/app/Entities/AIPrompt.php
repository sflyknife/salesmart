<?php

namespace App\Entities;

class AIPrompt
{
    /**
     * Create a new class instance.
     */
    public function __construct(
        public string $content,
        public string $background,
        public string $role = 'user',
        public int $maxTokens = 500,
        public array $context = [],
    ) {
        //
    }
}
