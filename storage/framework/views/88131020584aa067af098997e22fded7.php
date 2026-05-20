
<?php
    $meta = App\Models\SiteSeo::where('page','branch')->first();
?> 
<?php $__env->startSection('title',$meta->title); ?>
<?php $__env->startSection('metatag'); ?>

<meta name="title" content="<?php echo e($meta->title); ?> | Dhaka Fiber Net Ltd.">
<meta name="description" content="<?php echo e($meta->description); ?>">
<meta name="keywords" content="<?php echo e($meta->keywords); ?>" />


<!-- Open Graph general (Facebook, Pinterest & Google+) -->
<meta property="og:title" content="<?php echo e($meta->title); ?> | Dhaka Fiber Net Ltd.">
<meta property="og:description" content="<?php echo e($meta->description); ?>">
<meta property="og:image" content="<?php echo e(asset('assets/images/seo/'. $meta->image )); ?>">

<meta property="og:url" content="<?php echo e(url()->current()); ?>">
<meta property="og:site_name" content="Dhaka Fiber Net Ltd">
<meta property="og:locale" content="bd"> 
<meta property="og:type" content="internet service provider">
<!-- Schema.org for Google -->
<meta itemprop="title" content="<?php echo e($meta->title); ?> | Dhaka Fiber Net Ltd.">
<meta itemprop="description" content="<?php echo e($meta->description); ?>">
<meta itemprop="image" content="<?php echo e(asset('assets/images/seo/'. $meta->image)); ?>">

<!-- Twitter -->
<meta name="twitter:card" content="<?php echo e($meta->title); ?> | Dhaka Fiber Net Ltd.">
<meta name="twitter:title" content="<?php echo e($meta->title); ?> | Dhaka Fiber Net Ltd.">
<meta name="twitter:description" content="<?php echo e($meta->description); ?>">
<meta name="twitter:site" content="<?php echo e(url()->current()); ?>">
<meta name="twitter:creator" content="@dfnbd.net">
<meta name="twitter:image:src" content="<?php echo e(asset('assets/images/seo/'. $meta->image)); ?>">
<!-- Twitter - Product (e-commerce) -->

<?php $__env->stopSection(); ?>
<?php $__env->startSection('content'); ?>
<section class="page-header">
    <div class="page-header__bg"></div>
    <div class="page-header__layer"></div>
    <!-- /.page-header__bg -->
    <div class="container">
        <h2 class="page-header__title bw-split-in-left">Branches</h2>
        <ul class="ienet-breadcrumb list-unstyled">
            <li><a href="<?php echo e(url('/')); ?>">Home</a></li>
            <li><span>Our Branches</span></li>
        </ul>
    </div><!-- /.container -->
</section><!-- /.page-header -->
<section class="mail-one">
    <div class="mail-one__bg" style="background-image: url(assets/images/backgrounds/mail-bg-2.webp);"></div>
    <!-- /.movie-one__bg -->
    
    <div class="container">
        <div class="mail-one__content" style="max-width:90%;">

            <div class="sec-title text-left">
<!--
                <h6 class="sec-title__tagline bw-split-in-right"><span class="sec-title__tagline__left-border"></span>check your area<span class="sec-title__tagline__right-border"></span></h6> /.sec-title__tagline -->

                <h3 class="sec-title__title bw-split-in-left">Check Availability In <span>Your Area</span></h3><!-- /.sec-title__title -->
            </div><!-- /.sec-title -->
            <form method="GET" action="https://dfninternet.com/branch-search" class="mail-one__newsletter ">
                <input type="text" name="search" placeholder="Search Branch by your area..." required="">
                <span class="mail-one__newsletter__icon"><i class="icon-location"></i></span>
                <button type="submit" class="ienet-btn"><span>Check Availability</span></button>
            </form><!-- /.footer-widget__newsletter mc-form -->
        </div>
    </div>
</section>
<section class="branches mt_95 xs_mt_75">
    <div class="container">
        <div class="row">
            <?php $__currentLoopData = $branches; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $branche): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
            <div class="col-xl-4 col-sm-6 col-lg-4 wow fadeInUp">
                <div class="single_branch">
                    

                    <div class="single_branch_text">
                        <a class="title" href="#" ><?php echo e(str_replace('Dhaka Fiber Net Ltd.', '', str_replace('(', '', str_replace(')', '', \Illuminate\Support\Str::limit($branche->company_name, 44, $end='') )))); ?></a>

                        <?php $__currentLoopData = explode(',', $branche->phone); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $mobile): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?> 
                                <a class="call_mail call" href="callto:<?php echo e($mobile); ?>"> <?php echo e($mobile); ?></a>  <?php break; ?>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>

                        <a class="call_mail mail" href="mailto:<?php echo e($branche->email); ?>">  <?php echo e($branche->email); ?></a>
                        <a class="common_btn" href="#" data-bs-toggle="modal" data-bs-target="#branch<?php echo e($branche->id); ?>">See More
                            <i class="fa fa-angle-right" aria-hidden="true"></i></a>
                    </div>
                </div>
            </div>

            <!-- BRANCH POPUT START -->

                <div class="modal fade" id="branch<?php echo e($branche->id); ?>" tabindex="-1" aria-hidden="true">
                    <div class="modal-dialog modal-dialog-centered">
                        <div class="modal-content">
                            <div class="modal-body">
                                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"><i class="fas fa-close"></i></button>
                                <div class="branch_popup_img">
                                    <img loading="lazy" src="<?php echo e(asset('assets/images/branches/56566.webp')); ?>" alt="<?php echo e($branche->company_name); ?>" class="img-fluid w-100">
                                </div>
                                <div class="branch_popup_text">
                                    <a href="#" class="title"><?php echo e(str_replace('Dhaka Fiber Net Ltd.', '', str_replace('(', '', str_replace(')', '', \Illuminate\Support\Str::limit($branche->company_name, 44, $end='') )))); ?></a>
                                    


                                    <?php $__currentLoopData = explode(',', $branche->phone); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $mobile): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?> 
                                    <a class="branch_call_mail" href="callto:<?php echo e($mobile); ?>"><i class="fas fa-phone-alt"></i>  <?php echo e($mobile); ?></a> 
                                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>    
                                    <a class="branch_call_mail" href="mailto:<?php echo e($branche->email); ?>"><i
                                            class="fas fa-envelope"></i><?php echo e($branche->email); ?></a>
                                    <p class="branch_call_mail"><i class="fas fa-map-marker-alt"></i>
                                        <?php echo e($branche->address); ?>

                                    </p>

                                </div>
                                <?php if(!empty($branche->google_map)): ?>
                                <div class="branch_popup_map">
                                    <iframe loading="lazy"
                                        src="<?php echo e($branche->google_map); ?>"
                                        width="600" height="450" style="border:0;" allowfullscreen="" loading="lazy"
                                        referrerpolicy="no-referrer-when-downgrade"></iframe>
                                </div>
                                <?php endif; ?>
                            </div>
                        </div>
                    </div>
                </div>

            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            
        </div>
    </div>
</section>





<?php $__env->stopSection(); ?>
<?php $__env->startSection('scripts'); ?>
<script src="https://ajax.googleapis.com/ajax/libs/jquery/3.6.4/jquery.min.js"></script>
<script>
  $.ajaxSetup({
    headers: {
        'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
    }
});

$(document).on("click","#cust_btn",function(){
  
  $("#myModal").modal("toggle");
  
});



</script> 




<?php $__env->stopSection(); ?>
<?php echo $__env->make('layouts.web.master', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH C:\xampp\htdocs\greetings_online\resources\views/fontend/contact/branches.blade.php ENDPATH**/ ?>