@extends('email-layout')

@section('main')
<div>
    <br>
    Thank you for shopping with us, we have received your order and will get it proccessed shortly. <br>
    <br>
    Your order number is <a class="link" href="{{ url('/dashboard/my-orders/' . $order->order_number) }}">{{ $order->order_number }}</a>. <br>
    <br>
</div>
@include('partials.order-details', ['order' => $order])
@stop
