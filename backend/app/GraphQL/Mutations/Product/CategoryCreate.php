<?php

declare(strict_types=1);

namespace App\GraphQL\Mutations\Product;

use App\Exceptions\InvalidInputException;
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

        $existingCategories = Category::whereTitle($input['title'])->get();
        if ($existingCategories->count() > 0) {
            throw new InvalidInputException('Category already exists.', 'input', [
                'title' => 'Category already exists.',
            ]);
        }

        try {
            $category             = new Category($input);
            $category->sort_order = Category::all()->count() + 1;
            $category->save();

            if ($file) {
                $image                      = Image::createWithUploadedFile($file, $user->id, $category);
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
