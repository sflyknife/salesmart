<?php

declare(strict_types=1);

namespace App\GraphQL\Queries;

use App\Models\Notification;
use Illuminate\Support\Facades\Auth;

final readonly class Notifications
{
    /** @param  array{}  $args */
    public function __invoke(null $_, array $args)
    {
        $query = Notification::whereReceiverId(Auth::user()->id);
        $input = $args['input'] ?? [];

        if ($input['unread'] ?? false) {
            $query->whereNull('read_at');
        }

        return $query;
    }
}
