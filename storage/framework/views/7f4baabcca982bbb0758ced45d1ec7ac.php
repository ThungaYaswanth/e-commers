

<?php $__env->startSection('content'); ?>

<div class="tf-page-title">
    <div class="container-full">
        <div class="heading text-center">New Arrival</div>
        <p class="text-center text-2 text_black-2 mt_5">
            Shop through our latest selection of Fashion
        </p>
    </div>
</div>

<section class="flat-spacing-2">
    <div class="container">

        <?php if(session('success')): ?>
            <div class="alert alert-success"><?php echo e(session('success')); ?></div>
        <?php endif; ?>

        <?php if(session('error')): ?>
            <div class="alert alert-danger"><?php echo e(session('error')); ?></div>
        <?php endif; ?>

        <div class="wrapper-control-shop">
            <div class="tf-grid-layout wrapper-shop tf-col-4" id="gridLayout">

                <?php $__currentLoopData = $products; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $product): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>

                    <?php
                        $gallery = $product->gallery ? json_decode($product->gallery, true) : [];

                        $hoverImage = !empty($gallery)
                            ? asset('storage/' . $gallery[0])
                            : asset('storage/' . $product->thumbnail);

                        $colors = $product->color ? explode(',', $product->color) : [];
                    ?>

                    <div class="card-product grid">

                        <div class="card-product-wrapper">

                            <a href="<?php echo e(route('product.details', $product->slug)); ?>" class="product-img">

                                <img class="lazyload img-product"
                                     src="<?php echo e(asset('storage/' . $product->thumbnail)); ?>"
                                     alt="<?php echo e($product->name); ?>">

                                <img class="lazyload img-hover"
                                     src="<?php echo e($hoverImage); ?>"
                                     alt="<?php echo e($product->name); ?>">

                            </a>

                            <div class="list-product-btn absolute-2">

                                
                                <?php if($product->stock > 0): ?>

                                    <form action="<?php echo e(route('cart.add')); ?>" method="POST">
                                        <?php echo csrf_field(); ?>

                                        <input type="hidden" name="product_id" value="<?php echo e($product->id); ?>">
                                        <input type="hidden" name="quantity" value="1">

                                        <button type="submit" class="box-icon bg_white border-0">
                                            <span class="icon icon-bag"></span>
                                        </button>
                                    </form>

                                <?php else: ?>

                                    <button type="button" class="box-icon bg_white border-0" disabled>
                                        <span class="icon icon-bag"></span>
                                    </button>

                                <?php endif; ?>

                                
                                <button type="button"
                                        class="box-icon bg_white border-0 add-to-wishlist"
                                        data-url="<?php echo e(route('wishlist.store', $product->id)); ?>">
                                    <span class="icon icon-heart"></span>
                                </button>

                                
                                <a href="<?php echo e(route('product.details', $product->slug)); ?>"
                                   class="box-icon bg_white">
                                    <span class="icon icon-view"></span>
                                </a>

                            </div>

                        </div>

                        <div class="card-product-info">

                            <a href="<?php echo e(route('product.details', $product->slug)); ?>" class="title link">
                                <?php echo e($product->name); ?>

                            </a>

                            <span class="price current-price">
                                ₹<?php echo e(number_format($product->sale_price, 2)); ?>

                            </span>

                            <?php if($product->original_price): ?>
                                <span class="old-price text-decoration-line-through ms-2">
                                    ₹<?php echo e(number_format($product->original_price, 2)); ?>

                                </span>
                            <?php endif; ?>

                            <div class="mt-2">
                                <?php if($product->stock > 0): ?>
                                    <span class="badge bg-success">
                                        In Stock: <?php echo e($product->stock); ?>

                                    </span>
                                <?php else: ?>
                                    <span class="badge bg-danger">
                                        Out of Stock
                                    </span>
                                <?php endif; ?>
                            </div>

                            <?php if(!empty($colors)): ?>
                                <ul class="list-color-product mt-2">

                                    <?php $__currentLoopData = $colors; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $color): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>

                                        <li class="list-color-item color-swatch">

                                            <span class="tooltip">
                                                <?php echo e(trim($color)); ?>

                                            </span>

                                            <span class="swatch-value"
                                                  style="
                                                    background-color: <?php echo e(strtolower(trim($color))); ?>;
                                                    width:18px;
                                                    height:18px;
                                                    border-radius:50%;
                                                    display:block;
                                                    border:1px solid #ddd;">
                                            </span>

                                        </li>

                                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>

                                </ul>
                            <?php endif; ?>

                        </div>

                    </div>

                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>

            </div>
        </div>

    </div>
</section>

<script>
document.addEventListener('click', function(e) {

    const btn = e.target.closest('.add-to-wishlist');

    if (!btn) return;

    e.preventDefault();

    const url = btn.getAttribute('data-url');

    if (!url) return;

    btn.disabled = true;

    fetch(url, {
        method: 'POST',
        headers: {
            'X-CSRF-TOKEN': '<?php echo e(csrf_token()); ?>',
            'Accept': 'application/json',
            'X-Requested-With': 'XMLHttpRequest',
            'Content-Type': 'application/json'
        },
        body: JSON.stringify({})
    })
    .then(function(response) {

        if (response.status === 401) {
            window.location.href = "<?php echo e(url('/login')); ?>";
            throw new Error('Unauthenticated');
        }

        if (!response.ok) {
            throw new Error('Request Failed');
        }

        return response.json();
    })
    .then(function(data) {

        if (data.message) {
            alert(data.message);
            btn.classList.add('added');
        }

    })
    .catch(function(error) {

        console.log(error);

        if (error.message !== 'Unauthenticated') {
            alert('Failed to add product to wishlist');
        }

    })
    .finally(function() {
        btn.disabled = false;
    });

});
</script>

<?php $__env->stopSection(); ?>
<?php echo $__env->make('layouts.frontend.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\xampp\htdocs\e-commers\resources\views/frontend/pages/shop-default.blade.php ENDPATH**/ ?>