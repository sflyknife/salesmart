<?php

declare(strict_types=1);

namespace App\GraphQL\Queries;

use App\Entities\AIPrompt;
use App\Services\AnthropicAIService;
use App\Services\IAIServiceProvider;
use Illuminate\Support\Facades\App;

final readonly class AIQuery
{
    /** @param  array{}  $args */
    public function __invoke(null $_, array $args)
    {
        $prompt = $args['prompt'];
        $model = $args['model'] ?? 'fast';

        if (empty($prompt)) {
            return [
                'prompt'   => '',
                'response' => '',
            ];
        }

        // $result = Anthropic::messages()->create([
        //     'model'      => env('ANTHROPIC_MODEL', 'claude-3-5-sonnet-20240620'),
        //     'max_tokens' => intval(env('ANTHROPIC_MAX_TOKENS', 500)),
        //     'system'     => 'You are running a whole sale website',
        //     'messages'   => [
        //         [
        //             'role'    => 'user',
        //             'content' => $prompt,
        //         ],
        //     ],
        // ]);
        /** @var IAIServiceProvider $service */
        $service = App::make(AnthropicAIService::class);
        $aiPrompt = new AIPrompt(
            content: $prompt,
            background: 'You are running a whole sale website',
        );
        $result = $service->getAccurateModelResults($aiPrompt);

        return [
            'prompt'   => $prompt,
            'response' => $result->content,
        ];
    }
}
