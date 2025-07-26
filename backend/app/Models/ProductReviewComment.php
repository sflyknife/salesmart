<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

/**
 *
 *
 * @property int $id
 * @property int $product_review_id
 * @property int $user_id
 * @property string $content
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 * @method static \Illuminate\Database\Eloquent\Builder|ProductReviewComment newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder|ProductReviewComment newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder|ProductReviewComment query()
 * @method static \Illuminate\Database\Eloquent\Builder|ProductReviewComment whereContent($value)
 * @method static \Illuminate\Database\Eloquent\Builder|ProductReviewComment whereCreatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder|ProductReviewComment whereId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|ProductReviewComment whereProductReviewId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|ProductReviewComment whereUpdatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder|ProductReviewComment whereUserId($value)
 * @property-read \App\Models\ProductReview $productReview
 * @property-read \App\Models\User $user
 * @mixin \Eloquent
 */
class ProductReviewComment extends Model
{
    use HasFactory;

    protected $fillable = [
        'product_review_id',
        'user_id',
        'content',
    ];

    public function productReview()
    {
        return $this->belongsTo(ProductReview::class);
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
