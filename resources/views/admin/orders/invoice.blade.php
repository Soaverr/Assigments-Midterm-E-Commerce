<!DOCTYPE html>
<html><head><title>Invoice {{ $order->order_number }}</title><style>body{font-family:Arial;padding:40px}table{width:100%;border-collapse:collapse}td,th{border:1px solid #ddd;padding:8px}</style></head>
<body onload="window.print()">
<h2>Smart Grocery - Invoice</h2>
<p>Order: <strong>{{ $order->order_number }}</strong><br>Date: {{ $order->created_at->format('Y-m-d H:i') }}<br>Customer: {{ $order->customer_name }}<br>Phone: {{ $order->phone }}</p>
<table><thead><tr><th>Item</th><th>Qty</th><th>Price</th><th>Total</th></tr></thead>
<tbody>@foreach($order->items as $i)<tr><td>{{ $i->product_name }}</td><td>{{ $i->quantity }}</td><td>${{ number_format($i->price,2) }}</td><td>${{ number_format($i->total,2) }}</td></tr>@endforeach</tbody></table>
<p>Subtotal: ${{ number_format($order->subtotal,2) }} | Shipping: ${{ number_format($order->shipping_fee,2) }} | <strong>Total: ${{ number_format($order->total,2) }}</strong></p>
</body></html>
