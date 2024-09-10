@extends('email-layout')

@section('main')
<div>
    Your refund request for order <a class="link" href="{{ url('/dashboard/my-orders/' . $refund->order->order_number) }}">
        {{ $refund->order->order_number }}
    </a>
     has been approved. <br>
    <br>
    The refund amount will be return to your original payment method and should be back in your account within a few days. <br>
    <br>
    Thank you for shopping with us.
    <br>
    <br>
</div>
@include('partials.refund-details', ['refund' => $refund])
<p style="white-space: pre-line;"><b class="ascend">Reason for refund:</b> {{ $refund->reason }}</p>
<p style="white-space: pre-line;"><b class="ascend">Notes from our team:</b> {{ $refund->notes }}</p>
@stop