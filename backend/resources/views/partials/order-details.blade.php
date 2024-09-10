<table width="100%">
    <tr class="ascend">
        <th align="left">Product Name</th>
        <th align="right">Quantity</th>
        <th align="right">Price</th>
    </tr>
    <tr>
        <td colspan="3">&nbsp;</td>
    </tr>
    <tr>
        <td colspan="3" style="border-top: 2px solid #399317;">&nbsp;</td>
    </tr>
    @foreach($order->items as $orderItem)
        @include('partials.order-item-row', ['orderItem' => $orderItem])
    @endforeach
    <tr>
        <td colspan="3" style="border-bottom: 2px solid #399317;">&nbsp;</td>
    </tr>
    <tr>
        <td colspan="3" align="right" style="padding-top: 10px;">
            <table>
                <tr>
                    <td width="120"><b class="ascend">Item Total</b></td>
                    <td align="right">@money($order->item_total)</td>
                </tr>
                <tr>
                    <td><b class="ascend">Shipping</b></td>
                    <td align="right">@money($order->shipping_total)</td>
                </tr>
                <tr>
                    <td><b class="ascend">Tax</b></td>
                    <td align="right">@money($order->tax_total)</td>
                </tr>
                <tr>
                    <td><b class="ascend">Grand Total</b></td>
                    <td align="right">@money($order->grand_total)</td>
                </tr>
            </table>
        </td>
    </tr>
</table>