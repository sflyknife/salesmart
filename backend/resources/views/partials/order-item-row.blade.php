<tr>
    @php
    $snapshot = json_decode($orderItem->snapshot);
    @endphp
    <td>{{ $snapshot->product->title }}</td>
    <td align="right">{{ $orderItem->quantity }}</td>
    <td align="right">
        @money($orderItem->sale_price ?? $orderItem->price) 
        @if($orderItem->salePrice)
            <del>@money($orderItem->price)</del>
        @endif
    </td>
</tr>
