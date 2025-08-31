<?php

declare(strict_types=1);

namespace App\GraphQL\Mutations\Product;

use App\Models\Category;
use App\Models\Image;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;

final readonly class CategoryUpdate
{
    /** @param  array{}  $args */
    public function __invoke(null $_, array $args)
    {
        $input = $args['input'];
        $id    = $args['id'];

        $imageFile = $input['image'] ?? null;
        DB::beginTransaction();
        $user = Auth::user();


        /** @var Category $category */
        $category = Category::find($id);

        $oldImageFile = null;
        try {
            $category->fill($input);

            if ($imageFile) {
                if ($category->primary_image_id) {
                    $image        = $category->primaryImage;
                    $oldImageFile = $image->replaceImageFile($imageFile);
                } else {
                    $image = Image::createWithUploadedFile($imageFile, $user->id, $category);
                    $category->primaryImage()->associate($image);
                }
            }
            $category->save();

            DB::commit();
            if ($oldImageFile) {
                Storage::delete($oldImageFile);
            }
            return $category;
        } catch (\Exception $e) {
            DB::rollBack();
            throw $e;
        }
    }
}
