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
                <?php echo e($order->first_name); ?> <?php echo e($order->last_name); ?>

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
            #<?php echo e($order->order_number); ?>

        </p>

        <p>
            <strong>Order Date:</strong>
            <?php echo e($order->created_at->format('d M Y h:i A')); ?>

        </p>

        <p>
            <strong>Payment Method:</strong>
            <?php echo e(strtoupper($order->payment_method)); ?>

        </p>

        <p>
            <strong>Payment Status:</strong>
            <?php echo e(strtoupper($order->payment_status)); ?>

        </p>

        <p>
            <strong>Order Status:</strong>
            <?php echo e(strtoupper($order->status)); ?>

        </p>

        <hr>

        <h3>Delivery Address</h3>

        <p>
            <?php echo e($order->first_name); ?> <?php echo e($order->last_name); ?><br>

            <?php echo e($order->address); ?><br>

            <?php echo e($order->city); ?> -
            <?php echo e($order->pincode); ?><br>

            <?php echo e($order->country); ?><br>

            Phone:
            <?php echo e($order->phone); ?>

        </p>

        <?php if($order->note): ?>

        <hr>

        <h3>Customer Message</h3>

        <p>
            <?php echo e($order->note); ?>

        </p>

        <?php endif; ?>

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

                <?php $__currentLoopData = $order->items; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $item): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>

                <tr>
                    <td>
                        <?php echo e($item->product->name ?? 'Product Deleted'); ?>

                    </td>

                    <td>
                        <?php echo e($item->quantity); ?>

                    </td>

                    <td>
                        ₹<?php echo e(number_format($item->price, 2)); ?>

                    </td>

                    <td>
                        ₹<?php echo e(number_format($item->subtotal, 2)); ?>

                    </td>
                </tr>

                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>

            </tbody>

        </table>

        <br>

        <h3>
            Total Amount:
            ₹<?php echo e(number_format($order->total_amount, 2)); ?>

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

</html><?php /**PATH C:\xampp\htdocs\e-commers\resources\views/emails/order-success.blade.php ENDPATH**/ ?>