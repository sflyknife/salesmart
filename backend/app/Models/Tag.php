<?php

namespace App\Models;

use App\Traits\ModelSlug;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Tag extends Model
{
    use ModelSlug;
    use SoftDeletes;

    protected $fillable = ['title', 'slug'];

    public static function boot()
    {
        parent::boot();

        static::creating(function ($tag) {
            $tag->slug = static::generateSlug($tag->title);
        });

        static::updating(function ($tag) {
            if ($tag->isDirty('title')) {
                $tag->slug = static::generateSlug($tag->title, $tag->id);
            }
        });
    }

    public function products()
    {
        return $this->belongsToMany(Product::class);
    }

}
