<?php

declare(strict_types=1);

namespace App\GraphQL\Mutations\Admin;

use App\Models\Image;
use App\Models\Product;
use App\Models\User;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

final readonly class ProductUpdate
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
        $product = Product::findOrFail($args['id']);
        $input = $args['input'];
        $imageFile = $input['primaryImage'] ?? null;

        DB::beginTransaction();
        try {
            $product->update($input);

            if ($imageFile) {
                $image = Image::createWithUploadedFile($imageFile, $user->id, $product);
                if ($image) {
                    $product->primaryImage()->associate($image);
                }
            }
            $categories = $input['categories'] ?? null;
            if ($categories) {
                $product->categories()->sync($categories);
            }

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
