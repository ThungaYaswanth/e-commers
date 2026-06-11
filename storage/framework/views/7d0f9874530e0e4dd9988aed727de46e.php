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

    <p><strong>Order Number:</strong> #<?php echo e($order->order_number); ?></p>
    <p><strong>Name:</strong> <?php echo e($order->first_name); ?> <?php echo e($order->last_name); ?></p>
    <p><strong>Email:</strong> <?php echo e($order->email); ?></p>
    <p><strong>Phone:</strong> <?php echo e($order->phone); ?></p>

    <p>
        <strong>Address:</strong>
        <?php echo e($order->address); ?>,
        <?php echo e($order->city); ?>,
        <?php echo e($order->pincode); ?>,
        <?php echo e($order->country); ?>

    </p>

    <?php if($order->note): ?>
        <p>
            <strong>Customer Message:</strong><br>
            <?php echo e($order->note); ?>

        </p>
    <?php endif; ?>

    <hr>

    <h3>Payment Details</h3>

    <p><strong>Total Amount:</strong> ₹<?php echo e(number_format($order->total_amount, 2)); ?></p>
    <p><strong>Payment Method:</strong> <?php echo e(strtoupper($order->payment_method)); ?></p>
    <p><strong>Payment Status:</strong> <?php echo e(strtoupper($order->payment_status)); ?></p>
    <p><strong>Order Status:</strong> <?php echo e(strtoupper($order->status)); ?></p>

    <?php if($order->razorpay_payment_id): ?>
        <p><strong>Razorpay Payment ID:</strong> <?php echo e($order->razorpay_payment_id); ?></p>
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
                    <td><?php echo e($item->product->name ?? 'Product Deleted'); ?></td>
                    <td><?php echo e($item->quantity); ?></td>
                    <td>₹<?php echo e(number_format($item->price, 2)); ?></td>
                    <td>₹<?php echo e(number_format($item->subtotal, 2)); ?></td>
                </tr>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
        </tbody>
    </table>

</div>

</body>
</html><?php /**PATH C:\xampp\htdocs\e-commers\resources\views/emails/admin-order.blade.php ENDPATH**/ ?>