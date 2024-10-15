<?php

namespace App\Entities;

/**
 * Class AIResponse
 * The entity class for the AI response.
 * @package App\Entities
 */
class AIResponse
{
    /**
     * Create a new class instance.
     */
    public function __construct(
        /**
         * @var string $content The content of the response.
         */
        public string $content,

        /**
         * @var array $fullResponse The full response from the AI.
         */
        public array $fullResponse,
    ) {
        //
    }
}
