<?php

declare(strict_types=1);

namespace App\GraphQL\Mutations\Admin;

use App\Models\Image;
use App\Models\Product;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

final readonly class ProductCreate
{
    /** @param  array{}  $args */
    public function __invoke(null $_, array $args)
    {
        /** @var User $user */
        $user = Auth::user();

        if ($user->role->key !== 'admin') {
            throw new \Exception('You are not authorized to perform this action');
        }
        /** @var Product $product */
        $input = $args['input'];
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
