<?php

use App\Models\Order;
use App\Models\OrderRefund;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/cancelled-email', function () {
    $orderRefund = OrderRefund::find(2);
    return new App\Mail\OrderCancelled($orderRefund);
});

Route::get('/refund-request', function () {
    $orderRefund = OrderRefund::find(8);
    return new App\Mail\OrderRefundRequested($orderRefund->order, $orderRefund);
});

Route::get('/refund-approve', function () {
    $orderRefund = OrderRefund::find(8);
    return new App\Mail\OrderRefundApproved($orderRefund);
});

Route::get('/refund-decline', function () {
    $orderRefund = OrderRefund::find(6);
    return new App\Mail\OrderRefundDeclined($orderRefund);
});
