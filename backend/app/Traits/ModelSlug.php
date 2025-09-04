<?php

namespace App\Traits;

use Illuminate\Support\Str;

trait ModelSlug
{
    protected static function generateSlug(string $title, ?int $id = null): string
    {
        $slug  = Str::slug($title);
        $query = static::query()->withTrashed()->where('slug', 'like', "{$slug}%");
        if ($id) {
            $query->where('id', '!=', $id);
        }
        $count = $query->count();
        return $count ? "{$slug}-{$count}" : $slug;
    }
}
