<?php

namespace App\Services;

use App\Entities\AIPrompt;
use App\Entities\AIResponse;
use App\Entities\AIStreamResponse;

interface IAIServiceProvider
{
    /**
     * Get the results from the fast model
     *
     * @param mixed $model
     * @param mixed $input
     * @return mixed
     */
    public function getFastModelResults(AIPrompt $prompt): AIResponse;

    public function getAccurateModelResults(AIPrompt $prompt): AIResponse;

    public function getFastModelStreamResults(AIPrompt $prompt): AIStreamResponse;

    public function getAccurateModelStreamResults(AIPrompt $prompt): AIStreamResponse;
}
