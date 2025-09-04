<?php

declare(strict_types=1);

namespace App\GraphQL\Mutations\Admin;

use App\Models\AuditTrail;
use App\Models\Category;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

/**
 * Class CategoryDelete used to delete a category.
 * @package App\GraphQL\Mutations\Admin
 */
final readonly class CategoryDelete
{
    /** @param  array{}  $args */
    public function __invoke(null $_, array $args)
    {
        $id   = $args['id'];
        $user = Auth::user();

        /** @var Category $category */
        $category = Category::find($id);
        if (!$category) {
            return true; // If the category does not exist, we can consider it deleted
        }

        DB::beginTransaction();

        $auditTrail = new AuditTrail([
            'user_id'    => $user->id,
            'event'      => 'category:delete',
            'ip_address' => request()->ip(),
            'old_values' => $category,
            'new_values' => null,
        ]);
        $auditTrail->auditable()->associate($category);
        $auditTrail->save();
        $category->delete();

        DB::commit();

        return true;
    }
}
