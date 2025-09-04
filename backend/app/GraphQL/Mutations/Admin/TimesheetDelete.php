<?php

declare(strict_types=1);

namespace App\GraphQL\Mutations\Admin;

use App\Exceptions\OperationNotAllowedException;
use App\Models\Timesheet;
use Illuminate\Support\Facades\Auth;

final readonly class TimesheetDelete
{
    /** @param  array{}  $args */
    public function __invoke(null $_, array $args)
    {
        $timesheetId = $args['id'];

        $timesheet = Timesheet::findOrFail($timesheetId);
        $user      = Auth::user();
        if ($user->cannot('delete', $timesheet)) {
            throw new OperationNotAllowedException('You are not permitted to delete this timesheet.');
        }

        if ($user->can('forceDelete', $timesheet)) {
            try {
                $timesheet->forceDelete();
            } catch (\Exception $e) { // Foreign key constraint violation
                $timesheet->delete(); // Use soft delete as fallback
            }
        } else {
            $timesheet->delete(); // Use soft delete
        }

        return true;
    }
}
