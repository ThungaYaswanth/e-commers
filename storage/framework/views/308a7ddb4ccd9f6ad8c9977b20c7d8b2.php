

<?php $__env->startSection('content'); ?>

<div class="tf-page-title">
    <div class="container-full">
        <div class="heading text-center">Order Tracking</div>
    </div>
</div>

<section class="flat-spacing-11">
    <div class="container">
        <div class="row">

            <div class="col-lg-3">
                <div class="wrap-sidebar-account">
                    <ul class="my-account-nav">
                        <li>
                            <a href="<?php echo e(route('my.account')); ?>" class="my-account-nav-item">
                                Dashboard
                            </a>
                        </li>

                        <li>
                            <a href="<?php echo e(route('my.account.orders')); ?>" class="my-account-nav-item active">
                                Orders
                            </a>
                        </li>

                        <li>
                            <a href="<?php echo e(route('my.account.wishlist')); ?>" class="my-account-nav-item">
                                Wishlist
                            </a>
                        </li>

                        <li>
                            <form action="<?php echo e(route('admin.logout')); ?>" method="POST">
                                <?php echo csrf_field(); ?>
                                <button type="submit" class="my-account-nav-item w-100 text-start bg-transparent">
                                    Logout
                                </button>
                            </form>
                        </li>
                    </ul>
                </div>
            </div>

            <div class="col-lg-9">

                <div class="wd-form-order">

                    <div class="order-head">

                        <figure class="img-product">

                            <?php
                            $firstItem = $order->items->first();
                            ?>

                            <?php if($firstItem && $firstItem->product && $firstItem->product->thumbnail): ?>
                            <img src="<?php echo e(asset('storage/' . $firstItem->product->thumbnail)); ?>" alt="product">
                            <?php else: ?>
                            <img src="<?php echo e(asset('frontend/assets/images/products/brown.jpg')); ?>" alt="product">
                            <?php endif; ?>

                        </figure>

                        <div class="content">

                            <div class="badge">
                                <?php echo e(ucfirst(str_replace('_', ' ', $order->status))); ?>

                            </div>

                            <h6 class="mt-8 fw-5">
                                Order #<?php echo e($order->order_number); ?>

                            </h6>

                        </div>

                    </div>

                    <div class="tf-grid-layout md-col-2 gap-15">

                        <div class="item">
                            <div class="text-2 text_black-2">Customer</div>
                            <div class="text-2 mt_4 fw-6">
                                <?php echo e($order->first_name); ?> <?php echo e($order->last_name); ?>

                            </div>
                        </div>

                        <div class="item">
                            <div class="text-2 text_black-2">Payment Method</div>
                            <div class="text-2 mt_4 fw-6">
                                <?php if($order->payment_method == 'cod'): ?>
                                Cash on Delivery
                                <?php elseif($order->payment_method == 'razorpay'): ?>
                                Razorpay
                                <?php else: ?>
                                <?php echo e(ucfirst($order->payment_method ?? 'N/A')); ?>

                                <?php endif; ?>
                            </div>
                        </div>

                        <div class="item">
                            <div class="text-2 text_black-2">Payment Status</div>
                            <div class="text-2 mt_4 fw-6">
                                <?php if($order->payment_status == 'paid'): ?>
                                <span class="badge bg-success">Paid</span>
                                <?php elseif($order->payment_status == 'unpaid'): ?>
                                <span class="badge bg-danger">Unpaid</span>
                                <?php elseif($order->payment_status == 'failed'): ?>
                                <span class="badge bg-danger">Failed</span>
                                <?php else: ?>
                                <span class="badge bg-warning text-dark">Pending</span>
                                <?php endif; ?>
                            </div>
                        </div>

                        <div class="item">
                            <div class="text-2 text_black-2">Order Date</div>
                            <div class="text-2 mt_4 fw-6">
                                <?php echo e($order->created_at->format('d F Y, h:i A')); ?>

                            </div>
                        </div>

                        <div class="item">
                            <div class="text-2 text_black-2">Address</div>
                            <div class="text-2 mt_4 fw-6">
                                <?php echo e($order->address); ?>,
                                <?php echo e($order->city); ?>,
                                <?php echo e($order->pincode); ?>

                            </div>
                        </div>

                    </div>

                    <div class="widget-tabs style-has-border widget-order-tab">

                        <ul class="widget-menu-tab">
                            <li class="item-title active">
                                <span class="inner">Order History</span>
                            </li>

                            <li class="item-title">
                                <span class="inner">Item Details</span>
                            </li>

                            <li class="item-title">
                                <span class="inner">Receiver</span>
                            </li>
                        </ul>

                        <div class="widget-content-tab">

                            
                            <div class="widget-content-inner active">

                                <?php
                                $steps = [
                                'pending' => 'Order Placed',
                                'processing' => 'Order Processing',
                                'shipped' => 'Order Shipped',
                                'out_for_delivery' => 'Out For Delivery',
                                'delivered' => 'Order Delivered',
                                ];

                                $statusKeys = array_keys($steps);
                                $currentIndex = array_search($order->status, $statusKeys);
                                ?>

                                <div class="widget-timeline">

                                    <ul class="timeline">

                                        <?php $__currentLoopData = $steps; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $key => $label): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>

                                        <?php
                                        $stepIndex = array_search($key, $statusKeys);
                                        $completed = $currentIndex !== false && $stepIndex <= $currentIndex;
                                            ?>

                                            <li>
                                            <div class="timeline-badge <?php echo e($completed ? 'success' : ''); ?>"></div>

                                            <div class="timeline-box">

                                                <a class="timeline-panel" href="javascript:void(0);">
                                                    <div class="text-2 fw-6">
                                                        <?php echo e($label); ?>

                                                    </div>

                                                    <span>
                                                        <?php if($completed): ?>
                                                        <?php echo e($stepIndex == 0 ? $order->created_at->format('d/m/Y h:i A') : $order->updated_at->format('d/m/Y h:i A')); ?>

                                                        <?php else: ?>
                                                        Waiting
                                                        <?php endif; ?>
                                                    </span>
                                                </a>

                                                <?php if($key == 'pending'): ?>
                                                <p>
                                                    <strong>Payment Method : </strong>
                                                    <?php echo e($order->payment_method == 'cod' ? 'Cash on Delivery' : ucfirst($order->payment_method)); ?>

                                                </p>

                                                <p>
                                                    <strong>Payment Status : </strong>
                                                    <?php echo e(ucfirst($order->payment_status ?? 'pending')); ?>

                                                </p>
                                                <?php endif; ?>

                                            </div>
                                            </li>

                                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>

                                            <?php if($order->status == 'cancelled'): ?>

                                            <li>
                                                <div class="timeline-badge"></div>

                                                <div class="timeline-box">
                                                    <a class="timeline-panel" href="javascript:void(0);">
                                                        <div class="text-2 fw-6 text-danger">
                                                            Order Cancelled
                                                        </div>

                                                        <span>
                                                            <?php echo e($order->updated_at->format('d/m/Y h:i A')); ?>

                                                        </span>
                                                    </a>
                                                </div>
                                            </li>

                                            <?php endif; ?>

                                    </ul>

                                </div>

                            </div>

                            
                            <div class="widget-content-inner">

                                <?php $__currentLoopData = $order->items; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $item): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>

                                <div class="order-head mb-3">

                                    <figure class="img-product">
                                        <?php if($item->product && $item->product->thumbnail): ?>
                                        <img src="<?php echo e(asset('storage/' . $item->product->thumbnail)); ?>" alt="product">
                                        <?php else: ?>
                                        <img src="<?php echo e(asset('frontend/assets/images/products/brown.jpg')); ?>" alt="product">
                                        <?php endif; ?>
                                    </figure>

                                    <div class="content">

                                        <div class="text-2 fw-6">
                                            <?php echo e($item->product->name ?? 'Product Deleted'); ?>

                                        </div>

                                        <div class="mt_4">
                                            <span class="fw-6">Price :</span>
                                            ₹<?php echo e(number_format($item->price, 2)); ?>

                                        </div>

                                        <div class="mt_4">
                                            <span class="fw-6">Quantity :</span>
                                            <?php echo e($item->quantity); ?>

                                        </div>

                                        <div class="mt_4">
                                            <span class="fw-6">Subtotal :</span>
                                            ₹<?php echo e(number_format($item->subtotal, 2)); ?>

                                        </div>

                                    </div>

                                </div>

                                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>

                                <ul>
                                    <li class="d-flex justify-content-between text-2 mt_8">
                                        <span>Order Total</span>

                                        <span class="fw-6">
                                            ₹<?php echo e(number_format($order->total_amount, 2)); ?>

                                        </span>
                                    </li>
                                </ul>

                            </div>
                            

                            <?php if($order->status == 'delivered'): ?>

                            <div class="mt-4 p-4 border rounded bg-light">

                                <h5 class="mb-3">Give Your Review ⭐</h5>

                                <form action="<?php echo e(route('review.store')); ?>" method="POST">
                                    <?php echo csrf_field(); ?>

                                    <input type="hidden" name="order_id" value="<?php echo e($order->id); ?>">

                                    <div class="mb-3">
                                        <label>Rating</label>
                                        <select name="rating" class="form-control" required>
                                            <option value="">Select Rating</option>
                                            <option value="5">5 ⭐</option>
                                            <option value="4">4 ⭐</option>
                                            <option value="3">3 ⭐</option>
                                            <option value="2">2 ⭐</option>
                                            <option value="1">1 ⭐</option>
                                        </select>
                                    </div>

                                    <div class="mb-3">
                                        <label>Comment</label>
                                        <textarea name="comment" class="form-control" placeholder="Write your experience..."></textarea>
                                    </div>

                                    <button type="submit" class="btn btn-primary">
                                        Submit Review
                                    </button>

                                </form>

                            </div>

                            <?php endif; ?>
                            
                            <div class="widget-content-inner">

                                <p class="text-2 text_success">
                                    Thank you. Your order has been received.
                                </p>

                                <ul class="mt_20">

                                    <li>
                                        Order Number :
                                        <span class="fw-7">
                                            #<?php echo e($order->order_number); ?>

                                        </span>
                                    </li>

                                    <li>
                                        Date :
                                        <span class="fw-7">
                                            <?php echo e($order->created_at->format('d/m/Y, h:i A')); ?>

                                        </span>
                                    </li>

                                    <li>
                                        Total :
                                        <span class="fw-7">
                                            ₹<?php echo e(number_format($order->total_amount, 2)); ?>

                                        </span>
                                    </li>

                                    <li>
                                        Order Status :
                                        <span class="fw-7">
                                            <?php echo e(ucfirst(str_replace('_', ' ', $order->status))); ?>

                                        </span>
                                    </li>

                                    <li>
                                        Payment Method :
                                        <span class="fw-7">
                                            <?php if($order->payment_method == 'cod'): ?>
                                            Cash on Delivery
                                            <?php elseif($order->payment_method == 'razorpay'): ?>
                                            Razorpay
                                            <?php else: ?>
                                            <?php echo e(ucfirst($order->payment_method ?? 'N/A')); ?>

                                            <?php endif; ?>
                                        </span>
                                    </li>

                                    <li>
                                        Payment Status :
                                        <span class="fw-7">
                                            <?php echo e(ucfirst($order->payment_status ?? 'pending')); ?>

                                        </span>
                                    </li>

                                    <?php if($order->razorpay_payment_id): ?>
                                    <li>
                                        Razorpay Payment ID :
                                        <span class="fw-7">
                                            <?php echo e($order->razorpay_payment_id); ?>

                                        </span>
                                    </li>
                                    <?php endif; ?>

                                    <li>
                                        Email :
                                        <span class="fw-7">
                                            <?php echo e($order->email); ?>

                                        </span>
                                    </li>

                                    <li>
                                        Phone :
                                        <span class="fw-7">
                                            <?php echo e($order->phone); ?>

                                        </span>
                                    </li>

                                    <li>
                                        Address :
                                        <span class="fw-7">
                                            <?php echo e($order->address); ?>,
                                            <?php echo e($order->city); ?>,
                                            <?php echo e($order->pincode); ?>

                                        </span>
                                    </li>

                                </ul>

                            </div>

                        </div>

                    </div>

                </div>

            </div>

        </div>
    </div>
</section>

<div class="btn-sidebar-account">
    <button data-bs-toggle="offcanvas" data-bs-target="#mbAccount" aria-controls="offcanvas">
        <i class="icon icon-sidebar-2"></i>
    </button>
</div>

<?php $__env->stopSection(); ?>
<?php echo $__env->make('layouts.frontend.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\xampp\htdocs\e-commers\resources\views/frontend/pages/accounts/my-account-orders-details.blade.php ENDPATH**/ ?>