<?php

namespace App\Entities;

use Serializable;

/**
 * Class AIResponse
 * The entity class for the AI response.
 * @package App\Entities
 */
class AIResponse implements Serializable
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

    /**
     * Serialize the object to a value that can be serialized natively by json_encode.
     * @return string
     */
    public function serialize(): string
    {
        return json_encode([
            'content'      => $this->content,
            'fullResponse' => $this->fullResponse,
        ]);
    }

    /**
     * Constructs the object.
     * @param string $serialized The string representation of the object.
     */
    public function unserialize($serialized)
    {
        $data = json_decode($serialized, true);

        $this->content      = $data['content'];
        $this->fullResponse = $data['fullResponse'];
    }
}
