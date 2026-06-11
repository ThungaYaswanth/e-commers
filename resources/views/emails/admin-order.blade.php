<!DOCTYPE html>
<html>
<head>
    <title>New Order Received</title>
</head>

<body style="font-family: Arial, sans-serif; background:#f4f6f8; padding:20px;">

<div style="max-width:700px; margin:auto; background:#ffffff; padding:25px; border-radius:10px;">

    <h2 style="color:#dc3545;">New Order Received</h2>

    <p>A new order has been placed on your website.</p>

    <hr>

    <h3>Customer Details</h3>

    <p><strong>Order Number:</strong> #{{ $order->order_number }}</p>
    <p><strong>Name:</strong> {{ $order->first_name }} {{ $order->last_name }}</p>
    <p><strong>Email:</strong> {{ $order->email }}</p>
    <p><strong>Phone:</strong> {{ $order->phone }}</p>

    <p>
        <strong>Address:</strong>
        {{ $order->address }},
        {{ $order->city }},
        {{ $order->pincode }},
        {{ $order->country }}
    </p>

    @if($order->note)
        <p>
            <strong>Customer Message:</strong><br>
            {{ $order->note }}
        </p>
    @endif

    <hr>

    <h3>Payment Details</h3>

    <p><strong>Total Amount:</strong> ₹{{ number_format($order->total_amount, 2) }}</p>
    <p><strong>Payment Method:</strong> {{ strtoupper($order->payment_method) }}</p>
    <p><strong>Payment Status:</strong> {{ strtoupper($order->payment_status) }}</p>
    <p><strong>Order Status:</strong> {{ strtoupper($order->status) }}</p>

    @if($order->razorpay_payment_id)
        <p><strong>Razorpay Payment ID:</strong> {{ $order->razorpay_payment_id }}</p>
    @endif

    <hr>

    <h3>Order Items</h3>

    <table width="100%" border="1" cellspacing="0" cellpadding="8">
        <thead>
            <tr>
                <th>Product</th>
                <th>Qty</th>
                <th>Price</th>
                <th>Subtotal</th>
            </tr>
        </thead>

        <tbody>
            @foreach($order->items as $item)
                <tr>
                    <td>{{ $item->product->name ?? 'Product Deleted' }}</td>
                    <td>{{ $item->quantity }}</td>
                    <td>₹{{ number_format($item->price, 2) }}</td>
                    <td>₹{{ number_format($item->subtotal, 2) }}</td>
                </tr>
            @endforeach
        </tbody>
    </table>

</div>

</body>
</html>