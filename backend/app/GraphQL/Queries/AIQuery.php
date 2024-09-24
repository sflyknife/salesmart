<?php

declare(strict_types=1);

namespace App\GraphQL\Queries;

use Anthropic\Laravel\Facades\Anthropic;

final readonly class AIQuery
{
    /** @param  array{}  $args */
    public function __invoke(null $_, array $args)
    {
        $prompt = $args['prompt'];
        if (empty($prompt)) {
            return [
                'prompt'   => '',
                'response' => '',
            ];
        }

        $result = Anthropic::messages()->create([
            'model'      => env('ANTHROPIC_MODEL', 'claude-3-5-sonnet-20240620'),
            'max_tokens' => intval(env('ANTHROPIC_MAX_TOKENS', 500)),
            'system'     => 'You are running a whole sale website',
            'messages'   => [
                [
                    'role'    => 'user',
                    'content' => $prompt,
                ],
            ],
        ]);
        logger('Anthropic response', $result->content);

        return [
            'prompt'   => $prompt,
            'response' => $result->content[0]->text,
        ];
    }
}
