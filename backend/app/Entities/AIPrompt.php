<?php

namespace App\Entities;

/**
 * Class AIPrompt
 * The entity class for the AI prompt.
 * @package App\Entities
 */
class AIPrompt
{
    /**
     * Create a new class instance.
     */
    public function __construct(
        /**
         * @var string $content The content of the prompt.
         */
        public string $content,
        /**
         * @var string $background The background of the prompt.
         */
        public string $background,
        /**
         * @var string $role The role of the prompt.
         */
        public string $role = 'user',
        /**
         * @var int $maxTokens The maximum number of tokens to generate.
         */
        public int $maxTokens = 500,
        /**
         * @var array $context The context of the prompt.
         */
        public array $context = [],
    ) {
        //
    }
}
