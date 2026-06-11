

<?php $__env->startSection('content'); ?>

<div class="cart-page">
    <div class="container">

        <div class="d-flex justify-content-between align-items-center mb-5 flex-wrap gap-3">
            <div>
                <h1 class="cart-title">Shopping Cart</h1>
                <p class="text-muted mb-0">
                    <?php echo e($cart->items->count()); ?> <?php echo e(Str::plural('item', $cart->items->count())); ?> in your cart
                </p>
            </div>

            <a href="<?php echo e(url('/')); ?>" class="btn btn-dark px-4 py-3 rounded-pill">
                Continue Shopping
            </a>
        </div>

        <?php if(session('success')): ?>
            <div class="alert alert-success"><?php echo e(session('success')); ?></div>
        <?php endif; ?>

        <?php if(session('error')): ?>
            <div class="alert alert-danger"><?php echo e(session('error')); ?></div>
        <?php endif; ?>

        <div class="row">
            <div class="col-lg-8">

                <?php if($cart->items->isEmpty()): ?>

                    <div class="alert alert-info">
                        Your cart is empty.
                        <a href="<?php echo e(route('shop.default')); ?>">Continue shopping</a>.
                    </div>

                <?php else: ?>

                    <?php $__currentLoopData = $cart->items; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $item): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>

                        <?php
                            $product = $item->product;
                            $stock = $product->stock ?? 0;
                        ?>

                        <div class="cart-card mb-4">
                            <div class="row align-items-center">

                                <div class="col-md-3 text-center">
                                    <img src="<?php echo e(asset($product && $product->thumbnail ? 'storage/'.$product->thumbnail : 'frontend/assets/images/products/white-2.jpg')); ?>"
                                         class="cart-product-img"
                                         alt="<?php echo e($product->name ?? 'Product'); ?>">
                                </div>

                                <div class="col-md-5 mt-4 mt-md-0">
                                    <h3 class="cart-product-title">
                                        <?php echo e($product->name ?? 'Product'); ?>

                                    </h3>

                                    <div class="cart-product-variant">
                                        <?php echo e($product && $product->sku ? 'SKU: '.$product->sku : 'Standard item'); ?>

                                    </div>

                                    <div class="cart-price">
                                        ₹<?php echo e(number_format($item->price, 2)); ?>

                                    </div>

                                    <?php if($stock > 0): ?>
                                        <small class="text-success">
                                            Stock Available: <?php echo e($stock); ?>

                                        </small>
                                    <?php else: ?>
                                        <small class="text-danger">
                                            Out of Stock
                                        </small>
                                    <?php endif; ?>
                                </div>

                                <div class="col-md-2 mt-4 mt-md-0">

                                    <?php if($stock > 0): ?>

                                        <form method="POST"
                                              action="<?php echo e(route('cart.update')); ?>"
                                              class="d-flex align-items-center justify-content-center gap-2">

                                            <?php echo csrf_field(); ?>

                                            <input type="hidden" name="item_id" value="<?php echo e($item->id); ?>">

                                            <button type="button" class="qty-btn btn-decrease">
                                                -
                                            </button>

                                            <input type="number"
                                                   name="quantity"
                                                   class="qty-input"
                                                   data-unit-price="<?php echo e($item->price); ?>"
                                                   value="<?php echo e(min($item->quantity, $stock)); ?>"
                                                   min="1"
                                                   max="<?php echo e($stock); ?>"
                                                   style="width: 70px; text-align:center;">

                                            <button type="button" class="qty-btn btn-increase">
                                                +
                                            </button>

                                        </form>

                                    <?php else: ?>

                                        <span class="badge bg-danger">
                                            Out of Stock
                                        </span>

                                    <?php endif; ?>

                                </div>

                                <div class="col-md-2 text-md-end mt-4 mt-md-0">
                                    <form method="POST" action="<?php echo e(route('cart.remove')); ?>">
                                        <?php echo csrf_field(); ?>

                                        <input type="hidden" name="item_id" value="<?php echo e($item->id); ?>">

                                        <button type="submit" class="remove-btn btn btn-link text-danger">
                                            Remove
                                        </button>
                                    </form>
                                </div>

                            </div>
                        </div>

                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>

                <?php endif; ?>

            </div>

            <div class="col-lg-4">
                <div class="summary-card p-4 border rounded">

                    <h3 class="summary-title mb-4">Order Summary</h3>

                    <?php
                        $subtotal = $cart->items->sum(function($item) {
                            return $item->quantity * $item->price;
                        });
                    ?>

                    <div class="summary-row d-flex justify-content-between mb-3">
                        <span>Subtotal</span>
                        <span id="cart-subtotal">₹<?php echo e(number_format($subtotal, 2)); ?></span>
                    </div>

                    <div class="summary-row d-flex justify-content-between mb-3">
                        <span>Shipping</span>
                        <span>Free</span>
                    </div>

                    <div class="summary-row d-flex justify-content-between mb-3">
                        <span>Tax</span>
                        <span>₹0.00</span>
                    </div>

                    <div class="summary-row summary-total d-flex justify-content-between fw-bold fs-5 mb-4">
                        <span>Total</span>
                        <span id="cart-total">₹<?php echo e(number_format($subtotal, 2)); ?></span>
                    </div>

                    <div class="form-check mt-4 mb-4">
                        <input class="form-check-input" type="checkbox" id="agree">
                        <label class="form-check-label" for="agree">
                            I agree to Terms & Conditions
                        </label>
                    </div>

                    <?php if($cart->items->isNotEmpty()): ?>
                        <a href="<?php echo e(route('checkout')); ?>" class="btn btn-dark w-100 py-3 mb-3">
                            Proceed to Checkout
                        </a>
                    <?php endif; ?>

                    <a href="<?php echo e(url('/')); ?>" class="btn btn-outline-dark w-100 py-3">
                        Continue Shopping
                    </a>

                </div>
            </div>

        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function () {
    document.querySelectorAll('.cart-card').forEach(function (card) {
        const decreaseBtn = card.querySelector('.btn-decrease');
        const increaseBtn = card.querySelector('.btn-increase');
        const input = card.querySelector('.qty-input');

        if (!input) return;

        const maxStock = parseInt(input.getAttribute('max'));

        if (decreaseBtn) {
            decreaseBtn.addEventListener('click', function () {
                let value = parseInt(input.value) || 1;

                if (value > 1) {
                    input.value = value - 1;
                    input.form.submit();
                }
            });
        }

        if (increaseBtn) {
            increaseBtn.addEventListener('click', function () {
                let value = parseInt(input.value) || 1;

                if (value < maxStock) {
                    input.value = value + 1;
                    input.form.submit();
                } else {
                    alert('Only ' + maxStock + ' stock available');
                }
            });
        }

        input.addEventListener('change', function () {
            let value = parseInt(input.value) || 1;

            if (value < 1) {
                input.value = 1;
            }

            if (value > maxStock) {
                input.value = maxStock;
                alert('Only ' + maxStock + ' stock available');
            }

            input.form.submit();
        });
    });
});
</script>

<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.frontend.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\xampp\htdocs\e-commers\resources\views/frontend/pages/shopping-cart.blade.php ENDPATH**/ ?>