<?php

namespace Tests\Unit;

use Anthropic\Laravel\Facades\Anthropic;
use Anthropic\Responses\Messages\CreateResponse;
use App\Entities\AIPrompt;
use Illuminate\Support\Facades\App;
use Tests\TestCase;

class AnthropicAIServiceTest extends TestCase
{
    public function test_getFastModelResults(): void
    {
        Anthropic::fake([
            CreateResponse::fake([
                'content' => [
                    [
                        'text' => 'Hello, world!',
                    ],
                ],
            ]),
        ]);

        $service = App::make(\App\Services\AnthropicAIService::class);

        $prompt = new AIPrompt(
            content: 'content',
            maxTokens: 100,
            background: 'test',
            role: 'user',
        );

        $response = $service->getFastModelResults($prompt);

        $this->assertEquals('Hello, world!', $response->content);
    }

    public function test_getAccurateModelResults(): void
    {
        Anthropic::fake([
            CreateResponse::fake([
                'content' => [
                    [
                        'text' => 'Accurate model response',
                    ],
                ],
            ]),
        ]);

        $service = App::make(\App\Services\AnthropicAIService::class);

        $prompt = new AIPrompt(
            content: 'content',
            maxTokens: 100,
            background: 'test',
            role: 'user',
        );

        $response = $service->getAccurateModelResults($prompt);

        $this->assertEquals('Accurate model response', $response->content);
    }
}
