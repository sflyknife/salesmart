<?php

declare(strict_types=1);

namespace App\GraphQL\Mutations\Admin;

use App\Models\Address;
use App\Models\Client;
use Illuminate\Support\Facades\DB;

final readonly class ClientCreate
{
    /** @param  array{}  $args */
    public function __invoke(null $_, array $args)
    {
        $input = $args['input'];
        DB::beginTransaction();

        $client = new Client($input);
        $client->save();

        if ($input['mailing_address'] ?? false) {
            $address = new Address($input['mailing_address']);
            $address->targetable()->associate($client);
            $address->save();
            $client->mailing_address_id = $address->id;
        }

        if ($input['billing_address'] ?? false) {
            $address = new Address($input['billing_address']);
            $address->targetable()->associate($client);
            $address->save();
            $client->billing_address_id = $address->id;
        }

        if ($input['mailing_address'] ?? false || $input['billing_address'] ?? false) {
            $client->save();
        }

        DB::commit();
        return $client->refresh();
    }
}
