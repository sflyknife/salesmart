@extends('email-layout')

@section('main')
<div>
    We have received your refund request for order <a class="link" href="#">{{ $order->order_number }}</a>. <br> 
    Please allow us some time to review your request. <br>
    <br>
    <a class="button" href="#">
        View Refund Request Status
    </a>
</div>
@stop
