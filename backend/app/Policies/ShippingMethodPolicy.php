<?php

namespace App\Policies;

use App\Models\ShippingMethod;
use App\Models\User;
use Illuminate\Auth\Access\Response;

class ShippingMethodPolicy
{
    /**
     * Determine whether the user can view any models.
     */
    public function viewAny(User $user): bool
    {
        return $user->role->isAdmin() || $user->role->hasPermissions(['shipping:viewAny']);
    }

    /**
     * Determine whether the user can view the model.
     */
    public function view(User $user, ShippingMethod $shippingMethod): bool
    {
        return $user->role->isAdmin() || $user->role->hasPermissions(['shipping:view']);
    }

    /**
     * Determine whether the user can create models.
     */
    public function create(User $user): bool
    {
        //
        return $user->role->isAdmin() || $user->role->hasPermissions(['shipping:create']);
    }

    /**
     * Determine whether the user can update the model.
     */
    public function update(User $user, ShippingMethod $shippingMethod): bool
    {
        //
        logger('ShippingMethodPolicy@update');
        return $user->role->isAdmin() || $user->role->hasPermissions(['shipping:update']);
    }

    /**
     * Determine whether the user can delete the model.
     */
    public function delete(User $user, ShippingMethod $shippingMethod): bool
    {
        //
        return $user->role->isAdmin() || $user->role->hasPermissions(['shipping:delete']);
    }

    /**
     * Determine whether the user can restore the model.
     */
    public function restore(User $user, ShippingMethod $shippingMethod): bool
    {
        return $user->role->isAdmin();
    }

    /**
     * Determine whether the user can permanently delete the model.
     */
    public function forceDelete(User $user, ShippingMethod $shippingMethod): bool
    {
        return $user->role->isAdmin();
    }
}
