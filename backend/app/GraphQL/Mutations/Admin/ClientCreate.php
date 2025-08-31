<?php

declare(strict_types=1);

namespace App\GraphQL\Mutations\Admin;

use App\Models\Address;
use App\Models\Client;
use Illuminate\Support\Facades\Auth;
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
        $mailingAddress = $input['mailing_address'] ?? null;
        $billingAddress = $input['billing_address'] ?? null;

        if ($mailingAddress) {
            $address = new Address($mailingAddress);
            $address->targetable()->associate($client);
            $address->save();
            $client->mailing_address_id = $address->id;
        }

        if ($billingAddress) {
            $address = new Address($billingAddress);
            $address->targetable()->associate($client);
            $address->save();
            $client->billing_address_id = $address->id;
        }

        if ($mailingAddress || $billingAddress) {
            $client->save();
        }

        DB::commit();
        return $client->refresh();
    }
}
