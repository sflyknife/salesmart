@extends('email-layout')

@section('main')
<div>
    We have received your refund request for order <a class="link" href="#">{{ $order->order_number }}</a>. <br> 
    <br>
    We are sorry that you are not satisfied with your purchase. 
    Your reason for refund: <br>
    <p style="white-space: pre-line;">{{ $refund->reason }}</p>

    Please allow us some time to review your request. <br>
    <br>
    <a class="link" href="{{ url('/dashboard/my-orders/' . $order->order_number) }}">
        View Refund Request Status
    </a>
    <br>
    <br>
    @include('partials.refund-details', ['refund' => $refund])
</div>
@stop
