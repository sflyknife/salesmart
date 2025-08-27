<?php

namespace App\Policies;

use App\Models\Timesheet;
use App\Models\User;

class TimesheetPolicy
{
    /**
     * Determine whether the user can view any models.
     */
    public function viewAny(User $user): bool
    {
        return $user->role->hasPermissions(['timesheet:viewAny']);
    }

    /**
     * Determine whether the user can view the model.
     */
    public function view(User $user, Timesheet $timesheet): bool
    {
        if ($timesheet->createdBy->id === $user->id) {
            return true;
        }
        return $user->role->hasPermissions(['timesheet:view']);
    }

    /**
     * Determine whether the user can create models.
     */
    public function create(User $user): bool
    {
        return $user->role->hasPermissions(['timesheet:create']);
    }

    /**
     * Determine whether the user can update the model.
     */
    public function update(User $user, Timesheet $timesheet): bool
    {
        if ($timesheet->createdBy->id === $user->id) {
            return true;
        }
        return $user->role->hasPermissions(['timesheet:update']);
    }

    /**
     * Determine whether the user can delete the model.
     */
    public function delete(User $user, Timesheet $timesheet): bool
    {
        if ($timesheet->createdBy->id === $user->id) {
            return true;
        }
        return $user->role->hasPermissions(['timesheet:delete']);
    }

    /**
     * Determine whether the user can restore the model.
     */
    public function restore(User $user, Timesheet $timesheet): bool
    {
        return $user->role->isAdmin();
    }

    /**
     * Determine whether the user can permanently delete the model.
     */
    public function forceDelete(User $user, Timesheet $timesheet): bool
    {
        return $user->role->isAdmin();
    }
}
