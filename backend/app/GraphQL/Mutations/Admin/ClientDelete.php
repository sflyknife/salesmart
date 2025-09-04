<?php

declare(strict_types=1);

namespace App\GraphQL\Mutations\Admin;

use App\Exceptions\OperationNotAllowedException;
use App\Models\Address;
use App\Models\Client;
use Illuminate\Support\Facades\Auth;

final readonly class ClientDelete
{
    /** @param  array{}  $args */
    public function __invoke(null $_, array $args)
    {
        $clientId = $args['id'];

        $client = Client::findOrFail($clientId);
        $user   = Auth::user();
        if ($user->cannot('delete', $client)) {
            throw new OperationNotAllowedException('You are not permitted to delete this client.');
        }

        if ($user->can('forceDelete', $client)) {
            try {
                $client->forceDelete();
                Address::where([
                    'targetable_type' => Client::class,
                    'targetable_id'   => $clientId,
                ])->delete();
            } catch (\Exception $e) { // Foreign key constraint violation
                $client->delete(); // Use soft delete as fallback
            }
        } else {
            $client->delete(); // Use soft delete
        }

        return true;
    }
}
