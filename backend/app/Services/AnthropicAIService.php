<?php

namespace App\Services;

use Anthropic\Laravel\Facades\Anthropic;
use App\Entities\AIPrompt;
use App\Entities\AIResponse;
use App\Entities\AIStreamResponse;

class AnthropicAIService implements IAIServiceProvider
{
    /**
     * Create a new class instance.
     */
    public function __construct()
    {
        //
    }

    public function getFastModelResults(AIPrompt $prompt): AIResponse
    {
        $result = Anthropic::messages()->create([
            'model'      => env('ANTHROPIC_FAST_MODEL', 'claude-3-haiku-20240307'),
            'max_tokens' => $prompt->maxTokens,
            'system'     => $prompt->background,
            'messages'   => [
                [
                    'role'    => 'user',
                    'content' => $prompt->content,
                ],
            ],
        ]);
        $response = new AIResponse(
            content: $result->content[0]->text,
            fullResponse: $result->content,
        );
        return $response;
    }

    public function getAccurateModelResults(AIPrompt $prompt): AIResponse
    {
        $result = Anthropic::messages()->create([
            'model'      => env('ANTHROPIC_ACCURATE_MODEL', 'claude-3-5-sonnet-20240620'),
            'max_tokens' => $prompt->maxTokens,
            'system'     => $prompt->background,
            'messages'   => [
                [
                    'role'    => 'user',
                    'content' => $prompt->content,
                ],
            ],
        ]);
        $response = new AIResponse(
            content: $result->content[0]->text,
            fullResponse: $result->content,
        );
        return $response;
    }

    public function getFastModelStreamResults(AIPrompt $prompt): AIStreamResponse
    {
        throw new \Exception('Not implemented');
    }

    public function getAccurateModelStreamResults(AIPrompt $prompt): AIStreamResponse
    {
        throw new \Exception('Not implemented');
    }


}
