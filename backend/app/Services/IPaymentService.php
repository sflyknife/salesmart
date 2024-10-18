<?php

namespace App\Services;

use ArrayAccess;

interface IPaymentService
{
    public function createPaymentIntent(int $amount): ArrayAccess;

    public function confirmPaymentIntent(string $id): ArrayAccess;

    public function charge(int $amount, string $token, array $metadata = []): ArrayAccess;

    public function cancelCharge(string $id): ArrayAccess;

    public function getPaymentIntent(string $id): ArrayAccess;

    public function refundCharge(string $id, int $amount): ArrayAccess;
}
