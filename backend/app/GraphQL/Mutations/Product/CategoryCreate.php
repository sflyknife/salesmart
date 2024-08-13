<?php

declare(strict_types=1);

namespace App\GraphQL\Mutations\Product;

use App\Models\Category;
use App\Models\Image;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

final readonly class CategoryCreate
{
    /** @param  array{}  $args */
    public function __invoke(null $_, array $args)
    {
        $input = $args['input'];

        $file = $input['image'];
        DB::beginTransaction();
        $user = Auth::user();

        try {
            $category = new Category();
            $category->title = $input['title'];
            $category->description = $input['description'];
            $category->sort_order = Category::all()->count() + 1;
            $category->save();

            if ($file) {
                $image = Image::createWithUploadedFile($file, $user->id, $category);
                $category->primary_image_id = $image->id;
                $category->save();
            }

            DB::commit();
            return $category;
        } catch (\Exception $e) {
            DB::rollBack();
            throw $e;
        }
    }
}
