@extends('email-layout')

@section('main')
<div>
    Great news! Your order has been dispatched. <br>
    <br>
    Your package is with {{ $dispatch->courier }} and
    the tracking number is <a class="link" href="{{$dispatch->tracking_url}}">{{$dispatch->tracking_number}}</a>. <br>
    <br>
    It should arrive within the next few days. <br> 
    <br>
    @include('partials.order-details', ['order' => $order])
</div>
@stop