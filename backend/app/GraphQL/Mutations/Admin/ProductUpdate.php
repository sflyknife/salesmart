<?php

declare(strict_types=1);

namespace App\GraphQL\Mutations\Admin;

use App\Entities\AIPrompt;
use App\Models\Image;
use App\Models\Product;
use App\Models\Tag;
use App\Models\User;
use App\Services\IAIServiceProvider;
use Illuminate\Support\Facades\App;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use PHPUnit\Event\Runtime\Runtime;
use RuntimeException;

/**
 * Class ProductUpdate used to update a product.
 * @package App\GraphQL\Mutations\Admin
 */
final readonly class ProductUpdate
{
    /** @param  array{}  $args */
    public function __invoke(null $_, array $args)
    {
        /** @var User $user */
        $user = Auth::user();

        /** @var Product $product */
        $product   = Product::findOrFail($args['id']);
        $input     = $args['input'];
        $imageFile = $input['primaryImage'] ?? null;

        DB::beginTransaction();
        try {
            $product->update($input);

            // Replace the primary image
            if ($imageFile) {
                $image = Image::createWithUploadedFile($imageFile, $user->id, $product);
                if ($image) {
                    $product->primaryImage()->associate($image);
                } else {
                    throw new RuntimeException('Unable to store primary image');
                }
            }

            // Update the categories
            $categories = $input['categories'] ?? null;
            if ($categories) {
                $product->categories()->sync($categories);
            }

            // Check if the product should be live
            $shouldLive = $input['live'] ?? null;
            if ($shouldLive) {
                $product->live_at = now();
                if (!$product->meta_description) {
                    /** @var IAIServiceProvider $service */
                    $service = App::make(IAIServiceProvider::class);

                    $shortDescription = substr($product->description, 0, 500);

                    $promptText = "Generate a SEO meta description and search tags for the product: '{$product->title}', description: \n{$shortDescription}\n\n.";
                    $promptText .= 'Output as a json string only with format of { "meta_description": string, "tags": string[] }, no explanation.';

                    $aiPrompt = new AIPrompt(
                        content: $promptText,
                        background: 'Generate a SEO meta description and search tags for the product',
                        maxTokens: 512,
                    );
                    try {
                        $response        = $service->getFastModelResults($aiPrompt);
                        $responseContent = $response->content;
                        $jsonStartIndex  = strpos($responseContent, '{');
                        $jsonEndIndex    = strrpos($responseContent, '}');

                        // In case the model returns the json with some extra text
                        $response = json_decode(
                            substr($responseContent, $jsonStartIndex, $jsonEndIndex - $jsonStartIndex + 1),
                            true,
                        );
                        logger()->debug('AI response', $response);

                        $product->meta_description = $response['meta_description'];
                        if (isset($response['tags'])) {
                            $tags   = $response['tags'];
                            $tagIds = [];
                            foreach ($tags as $tag) {
                                $tag      = strtolower($tag);
                                $tagModel = Tag::firstOrCreate(['title' => $tag]);
                                $tagIds[] = $tagModel->id;
                            }
                            $product->tags()->sync($tagIds);
                        }
                    } catch (\Exception $e) {
                        // Log the error
                        logger()->error($e->getMessage());
                    }

                }
            } elseif ($shouldLive === false) {
                $product->live_at = null;
            }

            $product->save();
            DB::commit();
            return $product;
        } catch (\Exception $e) {
            DB::rollBack();
            throw new \Exception($e->getMessage());
        }
    }
}
