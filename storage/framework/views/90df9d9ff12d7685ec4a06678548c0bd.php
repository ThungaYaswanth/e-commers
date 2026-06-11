<!DOCTYPE html>

<html xmlns="http://www.w3.org/1999/xhtml" xml:lang="en-US" lang="en-US">


<!-- Mirrored from themesflat.co/html/ecomus/index.html by HTTrack Website Copier/3.x [XR&CO'2014], Fri, 22 May 2026 13:09:51 GMT -->

<head>
    <meta charset="utf-8">
    <title>yaswanth</title>

    <meta name="author" content="themesflat.com">
    <meta name="viewport" content="width=device-width, initial-scale=1, maximum-scale=1">

    <!-- font -->
    <link rel="stylesheet" href="<?php echo e(asset('frontend/assets/fonts/fonts.css')); ?>">
    <link rel="stylesheet" href="<?php echo e(asset('frontend/assets/fonts/font-icons.css')); ?>">
    <link rel="stylesheet" href="<?php echo e(asset('frontend/assets/css/bootstrap.min.css')); ?>">
    <link rel="stylesheet" href="<?php echo e(asset('frontend/assets/css/swiper-bundle.min.css')); ?>">
    <link rel="stylesheet" href="<?php echo e(asset('frontend/assets/css/animate.css')); ?>">
    <link rel="stylesheet" href="<?php echo e(asset('frontend/assets/css/styles.css')); ?>">
    <link rel="stylesheet" href="<?php echo e(asset('frontend/assets/css/shopping-cart.css')); ?>">
    <link rel="stylesheet" type="text/css" href="<?php echo e(asset('frontend/assets/css/styles.css')); ?>" />

    <!-- Favicon and Touch Icons  -->
    <link rel="shortcut icon" href="<?php echo e(asset('frontend/assets/images/logo/favicon.png')); ?>">
    <link rel="apple-touch-icon-precomposed" href="<?php echo e(asset('frontend/assets/images/logo/favicon.png')); ?>">
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
</head>

<body class="preload-wrapper popup-loader">

    <div class="tp-page-wrapper">

        <?php echo $__env->make('frontend.partials.header', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>



        <div class="ltn__utilize-overlay"></div>
        <?php if(session('success')): ?>
        <script>
            Swal.fire({
                toast: true,
                position: 'top-end',
                icon: 'success',
                title: '<?php echo e(session("success")); ?>',
                showConfirmButton: false,
                timer: 2000,
                timerProgressBar: true
            });
        </script>
        <?php endif; ?>

        <?php echo $__env->yieldContent('content'); ?>


        <!-- FOOTER AREA START -->
        <?php echo $__env->make('frontend.partials.footer', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
        <!-- FOOTER AREA END -->

    </div>


    <!-- Javascript -->
    <script type="text/javascript" src="<?php echo e(asset('frontend/assets/js/jquery.min.js')); ?>"></script>
    <script type="text/javascript" src="<?php echo e(asset('frontend/assets/js/bootstrap.min.js')); ?>"></script>
    <script type="text/javascript" src="<?php echo e(asset('frontend/assets/js/swiper-bundle.min.js')); ?>"></script>
    <script type="text/javascript" src="<?php echo e(asset('frontend/assets/js/carousel.js')); ?>"></script>
    <script type="text/javascript" src="<?php echo e(asset('frontend/assets/js/bootstrap-select.min.js')); ?>"></script>
    <script type="text/javascript" src="<?php echo e(asset('frontend/assets/js/lazysize.min.js')); ?>"></script>
    <script type="text/javascript" src="<?php echo e(asset('frontend/assets/js/count-down.js')); ?>"></script>
    <script type="text/javascript" src="<?php echo e(asset('frontend/assets/js/wow.min.js')); ?>"></script>
    <script type="text/javascript" src="<?php echo e(asset('frontend/assets/js/multiple-modal.js')); ?>"></script>
    <script type="text/javascript" src="<?php echo e(asset('frontend/assets/js/main.js')); ?>"></script>
</body>


<!-- Mirrored from themesflat.co/html/ecomus/index.html by HTTrack Website Copier/3.x [XR&CO'2014], Fri, 22 May 2026 13:12:02 GMT -->

</html><?php /**PATH C:\xampp\htdocs\e-commers\resources\views/layouts/frontend/app.blade.php ENDPATH**/ ?>