
<?php
    $meta = App\Models\SiteSeo::where('page','home')->first();
?> 
<?php $__env->startSection('title', $meta->title ); ?>
<?php $__env->startSection('metatag'); ?>
<meta name="title" content="<?php echo e($meta->title); ?> | Dhaka Fiber Net Ltd.">
<meta name="description" content="<?php echo e($meta->description); ?>">
<meta name="keywords" content="<?php echo e($meta->keywords); ?>" />


<!-- Open Graph general (Facebook, Pinterest & Google+) -->
<meta property="og:title" content="<?php echo e($meta->title); ?> | Dhaka Fiber Net Ltd.">
<meta property="og:description" content="<?php echo e($meta->description); ?>">
<meta property="og:image" content="<?php echo e(asset('assets/images/seo/'.$meta->image )); ?>">

<meta property="og:url" content="<?php echo e(url()->current()); ?>">
<meta property="og:site_name" content="Dhaka Fiber Net Ltd">
<meta property="og:locale" content="bd"> 
<meta property="og:type" content="internet service provider">
<!-- Schema.org for Google -->
<meta itemprop="title" content="<?php echo e($meta->title); ?> | Dhaka Fiber Net Ltd.">
<meta itemprop="description" content="<?php echo e($meta->description); ?>">
<meta itemprop="image" content="<?php echo e(asset('assets/images/seo/'.$meta->image)); ?>">

<!-- Twitter -->
<meta name="twitter:card" content="<?php echo e($meta->title); ?> | Dhaka Fiber Net Ltd.">
<meta name="twitter:title" content="<?php echo e($meta->title); ?> | Dhaka Fiber Net Ltd.">
<meta name="twitter:description" content="<?php echo e($meta->description); ?>">
<meta name="twitter:site" content="<?php echo e(url()->current()); ?>">
<meta name="twitter:creator" content="@dfnbd.net">
<meta name="twitter:image:src" content="<?php echo e(asset('assets/images/seo/'.$meta->image)); ?>">
<!-- Twitter - Product (e-commerce) -->

<?php $__env->stopSection(); ?>

<?php $__env->startSection('content'); ?>
<section class="page-header">
    <div class="page-header__bg"></div>
    <div class="page-header__layer"></div>
    <div class="container">
        <h2 class="page-header__title bw-split-in-left">Page Not Found</h2>
        <ul class="ienet-breadcrumb list-unstyled">
            <li><a href="<?php echo e(url('/')); ?>">Home</a></li>
            <li><span>404</span></li>
        </ul>
    </div>
</section>


<section class="error-404">
    <div class="container">
        <div class="row">
            <div class="col-lg-7 wow fadeInLeft animated" data-wow-delay="100ms" style="visibility: visible; animation-delay: 100ms; animation-name: fadeInLeft;">
                <div class="error-404__image">
                    <img src="<?php echo e(asset('assets/images/shapes/404.png')); ?> " alt="404">
                </div>
            </div>
            <div class="col-lg-5 d-flex align-items-center wow fadeInUp animated" data-wow-delay="300ms" style="visibility: visible; animation-delay: 300ms; animation-name: fadeInUp;">
                <div class="error-404__content">
                    <h2 class="error-404__title">404</h2><!-- /.error-404__title -->
                    <h3 class="error-404__sub-title">Page Not Found</h3><!-- /.error-404__title -->
                    <p class="error-404__text">
                        Neque porro est qui dolorem ipsum quia quaed inventor veritatis et quasi architecto beatae vitae dicta sunt explicabo. Aelltes port lacus quis enim
                    </p><!-- /.error-404__text -->
                    <a href="<?php echo e(URL::previous()); ?>" class="ienet-btn"><span>Return Back</span></a>
                </div>
            </div>
        </div>
    </div><!-- /.container -->
</section>

<?php $__env->stopSection(); ?>
<?php echo $__env->make('layouts.web.master', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH C:\xampp\htdocs\greetings_online\resources\views/fontend/404.blade.php ENDPATH**/ ?>