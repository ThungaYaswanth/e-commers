<!DOCTYPE html>
<html>

<head>
    <title>Order Confirmation</title>
</head>

<body style="font-family: Arial, sans-serif; background:#f4f6f8; padding:20px;">

    <div style="max-width:700px; margin:auto; background:#ffffff; padding:25px; border-radius:10px;">

        <h2 style="color:#198754;">
            Order Placed Successfully 🎉
        </h2>

        <p>
            Hello
            <strong>
                {{ $order->first_name }} {{ $order->last_name }}
            </strong>,
        </p>

        <p>
            Thank you for shopping with us.
            Your order has been received successfully.
        </p>

        <hr>

        <h3>Order Information</h3>

        <p>
            <strong>Order Number:</strong>
            #{{ $order->order_number }}
        </p>

        <p>
            <strong>Order Date:</strong>
            {{ $order->created_at->format('d M Y h:i A') }}
        </p>

        <p>
            <strong>Payment Method:</strong>
            {{ strtoupper($order->payment_method) }}
        </p>

        <p>
            <strong>Payment Status:</strong>
            {{ strtoupper($order->payment_status) }}
        </p>

        <p>
            <strong>Order Status:</strong>
            {{ strtoupper($order->status) }}
        </p>

        <hr>

        <h3>Delivery Address</h3>

        <p>
            {{ $order->first_name }} {{ $order->last_name }}<br>

            {{ $order->address }}<br>

            {{ $order->city }} -
            {{ $order->pincode }}<br>

            {{ $order->country }}<br>

            Phone:
            {{ $order->phone }}
        </p>

        @if($order->note)

        <hr>

        <h3>Customer Message</h3>

        <p>
            {{ $order->note }}
        </p>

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
                    <td>
                        {{ $item->product->name ?? 'Product Deleted' }}
                    </td>

                    <td>
                        {{ $item->quantity }}
                    </td>

                    <td>
                        ₹{{ number_format($item->price, 2) }}
                    </td>

                    <td>
                        ₹{{ number_format($item->subtotal, 2) }}
                    </td>
                </tr>

                @endforeach

            </tbody>

        </table>

        <br>

        <h3>
            Total Amount:
            ₹{{ number_format($order->total_amount, 2) }}
        </h3>

        <hr>

        <p>
            We will notify you once your order is processed.
        </p>

        <p>
            Thank you for choosing us.
        </p>

        <br>

        <strong>
            E-Commerce Store
        </strong>

    </div>

</body>

</html>