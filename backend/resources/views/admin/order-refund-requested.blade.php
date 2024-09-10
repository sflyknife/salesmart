@extends('email-layout')

@section('main')
<div>
    You have received a refund request for order <a class="link" href="#">{{ $order->order_number }}</a>. <br>
    Please review the request and take appropriate action. <br>
    <br>
    <a class="button" href="#">Review Refund Request</a>
</div>
@stop
