<?php

declare(strict_types=1);

namespace App\GraphQL\Mutations\Admin;

use App\Models\Image;
use App\Models\Product;
use App\Models\User;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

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
        $product = Product::findOrFail($args['id']);
        $input = $args['input'];
        $imageFile = $input['primaryImage'] ?? null;

        DB::beginTransaction();
        try {
            $product->update($input);

            // Replace the primary image
            if ($imageFile) {
                $image = Image::createWithUploadedFile($imageFile, $user->id, $product);
                if ($image) {
                    $product->primaryImage()->associate($image);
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
