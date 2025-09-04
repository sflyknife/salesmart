<?php

declare(strict_types=1);

namespace App\GraphQL\Mutations\Admin;

use App\Entities\AIPrompt;
use App\Exceptions\InvalidInputException;
use App\Models\Category;
use App\Models\Product;
use App\Services\IAIServiceProvider;
use Illuminate\Support\Facades\App;
use Illuminate\Support\Facades\DB;

/**
 * Class ProductAICreate used to create a product using AI.
 * @package App\GraphQL\Mutations\Admin
 */
final readonly class ProductAICreate
{
    /** @param  array{}  $args */
    public function __invoke(null $_, array $args)
    {
        $input       = $args['input'];
        $inputPrompt = $input['prompt'];
        $model       = $args['model'] ?? 'fast';

        $existingCategories = Category::all()->sortBy('sort_order')
            ->take(20)
            ->pluck('title')->toArray();

        // Structure the prompt to get a JSON response from AI

        $prompt = "Use the following information to create a new product.";
        $prompt .= "Try to extra or suggest title, description, original price, catetgory, and optional sale price.";
        $prompt .= "Try to match the category to an existing one: " . implode(', ', $existingCategories) . ", if not found or less than 75% relevancy, suggest a new one in plural.";
        $prompt .= "Use New Zealand english, prices in cents. Output only a JSON with { error: string } if the information is not enough to create a product.";
        $prompt .= "Output only with a JSON with format as {originalPrice: number; salePrice?: number; title: string; description: string; category: string}";
        $prompt .= "User input: >>> $inputPrompt <<<.";

        /** @var IAIServiceProvider $aiService */
        $aiService = App::make(IAIServiceProvider::class);
        $aiPrompt  = new AIPrompt(
            content: $prompt,
            background: 'You are running a whole sale website, you are on a product creation page.',
            maxTokens: 4096,
        );


        // Call the AI service to get the results
        $output = $model === 'accurate' ? $aiService->getAccurateModelResults($aiPrompt) : $aiService->getFastModelResults($aiPrompt);

        logger('Prompt', ['prompt' => $prompt, 'output' => $output]);

        if (empty($output->content)) {
            throw new InvalidInputException('The information provided is not enough to create a product.', 'input', [
                'prompt' => $inputPrompt,
            ]);
        }

        $obj = json_decode($output->content);

        if ($obj->error ?? false) {
            throw new InvalidInputException($obj->error, 'input', [
                'prompt' => $inputPrompt,
            ]);
        }

        DB::beginTransaction();

        // Create the product

        /** @var Product|null $product */
        $product = null;
        try {
            $category = Category::where('title', 'ilike', $obj->category)->first();
            if (!$category) {
                $category = Category::create([
                    'title'       => $obj->category,
                    'description' => $obj->category,
                    'sort_order'  => Category::max('sort_order') + 1,
                ]);
            }

            $product = Product::create([
                'title'       => $obj->title,
                'description' => $obj->description,
                'price'       => $obj->originalPrice,
                'sale_price'  => $obj->salePrice ?? null,
                'on_sale'     => ($obj->salePrice ?? false) ? true : false,
            ]);

            $product->categories()->attach($category->id);
            $product->save();
            DB::commit();
        } catch (\Exception $e) {
            DB::rollBack();
            throw $e;
        }

        return $product;
    }
}
