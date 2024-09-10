@extends('email-layout')

@section('main')
<div>
    We are sorry to inform you that your refund request for order <a class="link" href="{{ url('/dashboard/my-orders/' . $refund->order->order_number) }}">
        {{ $refund->order->order_number }}
    </a>
    could not be approved. <br>
    
    <p style="white-space: pre-line;"><b class="ascend">Reason for refund:</b> {{ $refund->reason }}</p>
    <p style="white-space: pre-line;"><b class="ascend">Notes from our team:</b> {{ $refund->notes }}</p>

    If you have any questions or need further assistance, please contact us at <tel>09 123 321 111</tel> or email us at abc@example.com.
    <br>
    <br>
</div>
@include('partials.refund-details', ['refund' => $refund])
@stop