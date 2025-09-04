<?php

declare(strict_types=1);

namespace App\GraphQL\Mutations\Admin;

use App\Models\Image;
use App\Models\Product;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

/**
 * Class ProductCreate used to create a product.
 * @package App\GraphQL\Mutations\Admin
 */
final readonly class ProductCreate
{
    /** @param  array{}  $args */
    public function __invoke(null $_, array $args)
    {
        /** @var User $user */
        $user = Auth::user();

        /** @var Product $product */
        $input     = $args['input'];
        $imageFile = $input['primaryImage'] ?? null;

        DB::beginTransaction();
        try {
            $product = Product::create($input);

            if ($imageFile) {
                $image = Image::createWithUploadedFile($imageFile, $user->id, $product);
                if ($image) {
                    $product->primaryImage()->associate($image);
                }
            }
            $categories = $input['categories'];
            if ($categories) {
                $product->categories()->sync($categories);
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
