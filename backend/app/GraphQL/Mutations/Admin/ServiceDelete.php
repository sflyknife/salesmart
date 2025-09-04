<?php

declare(strict_types=1);

namespace App\GraphQL\Mutations\Admin;

use App\Exceptions\OperationNotAllowedException;
use App\Models\Service;
use Illuminate\Support\Facades\Auth;

final readonly class ServiceDelete
{
    /** @param  array{}  $args */
    public function __invoke(null $_, array $args)
    {
        $clientId = $args['id'];

        $client = Service::findOrFail($clientId);
        $user   = Auth::user();
        if ($user->cannot('delete', $client)) {
            throw new OperationNotAllowedException('You are not permitted to delete this service.');
        }

        if ($user->can('forceDelete', $client)) {
            try {
                $client->forceDelete();
            } catch (\Exception $e) { // Foreign key constraint violation
                $client->delete(); // Use soft delete as fallback
            }
        } else {
            $client->delete(); // Use soft delete
        }

        return true;
    }
}
