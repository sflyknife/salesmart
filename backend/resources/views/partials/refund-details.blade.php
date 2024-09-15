<table width="100%">
    <tr class="ascend">
        <th align="left">Product Name</th>
        <th align="right">Price</th>
        <th align="right">Quantity</th>
    </tr>
    <tr>
        <td colspan="3">&nbsp;</td>
    </tr>
    <tr>
        <td colspan="3" style="border-top: 2px solid #399317;">&nbsp;</td>
    </tr>
    @foreach($refund->items as $refundItem)
        @php
            $orderItem = $refundItem->orderItem;
            $snapshot = json_decode($orderItem->snapshot);
        @endphp
    <tr>
        <td>{{ $snapshot->product->title }}</td>
        <td align="right">@money($orderItem->sale_price ?? $orderItem->price)</td>
        <td align="right">{{ $refundItem->quantity }}</td>
    </tr>
    @endforeach
    <tr>
        <td colspan="3" style="border-bottom: 2px solid #399317;">&nbsp;</td>
    </tr>
    <tr>
        <td colspan="3" align="right" style="padding-top: 10px;">
            <table>
                <tr>
                    <td width="120"><b class="ascend">Refund total</b></td>
                    <td align="right">@money($refund->amount)</td>
                </tr>
            </table>
        </td>
    </tr>
</table>