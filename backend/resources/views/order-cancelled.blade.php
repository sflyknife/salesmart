@extends('email-layout')
@section('main')
<div>
    We are sorry to inform you that your order
        [<a class="link" href="{{ url('/dashboard/my-orders/' . $order->order_number) }}">{{ $order->order_number }}</a>]
        has been cancelled. Due to the following reason:
    <br>
    <p style="white-space: pre-line;">{{ $refund->reason }}</p>
    <br>
    An amount of <b>@money($refund->amount)</b> has been refund
    to your original payment method
    and should be back in your account within a few days. <br>
    <br>
    <br>
    @include('partials.order-details', ['order' => $order])
</div>
@stop
