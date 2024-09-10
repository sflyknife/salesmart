<?php

declare(strict_types=1);

namespace App\GraphQL\Mutations;

use App\Models\Notification;

final readonly class NotificationRead
{
    /** @param  array{}  $args */
    public function __invoke(null $_, array $args)
    {
        $notification = Notification::findOrFail($args['id']);

        $notification->read_at = now();
        $notification->save();
        return $notification;
    }
}
