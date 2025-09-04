<?php

declare(strict_types=1);

namespace App\GraphQL\Queries;

use App\Entities\AIPrompt;
use App\Exceptions\OperationNotAllowedException;
use App\Services\IAIServiceProvider;
use Illuminate\Support\Facades\App;
use Illuminate\Support\Facades\Auth;

final readonly class AIQuery
{
    /** @param  array{}  $args */
    public function __invoke(null $_, array $args)
    {
        if (!Auth::check()) {
            throw new OperationNotAllowedException('Please log in to use our AI features.');
        }
        $prompt = $args['prompt'];
        $model  = $args['model'] ?? 'fast';

        if (empty($prompt) || !trim($prompt)) {
            return [
                'prompt'   => '',
                'response' => '',
            ];
        }


        /** @var IAIServiceProvider $service */
        $service  = App::make(IAIServiceProvider::class);
        $aiPrompt = new AIPrompt(
            content: $prompt,
            background: 'You are running a whole sale website',
            role: 'user',
            maxTokens: 500,
        );
        $result = $model === 'accurate' ? $service->getAccurateModelResults($aiPrompt) : $service->getFastModelResults($aiPrompt);

        return [
            'prompt'   => $prompt,
            'response' => $result->content,
        ];
    }
}
