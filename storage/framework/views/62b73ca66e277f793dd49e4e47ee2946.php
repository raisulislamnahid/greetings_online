

<?php
    // Cache SEO data
    $metaCacheKey = 'site_seo_home';
    $meta = Cache::remember($metaCacheKey, 1440, function () {
        return App\Models\SiteSeo::where('page', 'home')
            ->select('title', 'description', 'keywords', 'image')
            ->first();
    });
    
    // Pre-calculate URLs to avoid repeated function calls
    $currentUrl = url()->current();
    $seoImageUrl = $meta ? asset('assets/images/seo/'.$meta->image) : '';
?> 

<?php $__env->startSection('title', $meta->title ?? 'Dhaka Fiber Net Limited'); ?>

<?php $__env->startSection('metatag'); ?>
<?php if($meta): ?>
<meta name="title" content="<?php echo e($meta->title); ?> | Dhaka Fiber Net Limited.">
<meta name="description" content="<?php echo e($meta->description); ?>">
<meta name="keywords" content="<?php echo e($meta->keywords); ?>" />

<!-- Open Graph -->
<meta property="og:title" content="<?php echo e($meta->title); ?> | Dhaka Fiber Net Limited.">
<meta property="og:description" content="<?php echo e($meta->description); ?>">
<meta property="og:image" content="<?php echo e($seoImageUrl); ?>">
<meta property="og:url" content="<?php echo e($currentUrl); ?>">
<meta property="og:site_name" content="Dhaka Fiber Net Limited">
<meta property="og:locale" content="bd"> 
<meta property="og:type" content="internet service provider">

<!-- Schema.org -->
<meta itemprop="title" content="<?php echo e($meta->title); ?> | Dhaka Fiber Net Limited">
<meta itemprop="description" content="<?php echo e($meta->description); ?>">
<meta itemprop="image" content="<?php echo e($seoImageUrl); ?>">

<!-- Twitter -->
<meta name="twitter:card" content="<?php echo e($meta->title); ?> | Dhaka Fiber Net Limited.">
<meta name="twitter:title" content="<?php echo e($meta->title); ?> | Dhaka Fiber Net Limited">
<meta name="twitter:description" content="<?php echo e($meta->description); ?>">
<meta name="twitter:site" content="<?php echo e($currentUrl); ?>">
<meta name="twitter:creator" content="@dfnbd.net">
<meta name="twitter:image:src" content="<?php echo e($seoImageUrl); ?>">
<?php endif; ?>
<?php $__env->stopSection(); ?>

<?php $__env->startSection('content'); ?>
<!-- main-slider-start -->
<?php echo $__env->make('fontend.components.home.banner', compact('banners'), \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>


<!-- About Section with optimized images -->
<section class="about-three" style="margin-top: 20px;">
    <div class="about-three__bg-wrapper pt-5">
        <div class="about-three__bg" style="background-image: url(assets/images/shapes/about-3-bg.png);"></div>
    </div>
    <div class="container">
        <div class="row">
            <div class="col-lg-6">
                <div class="about-three__image wow fadeInLeft" data-wow-delay="100ms">
                    <div class="about-three__image__one">
                        <img loading="lazy" src="<?php echo e(asset('assets/images/resources/about-3-1.jpg')); ?>" alt="Dhaka Fiber Net Limited - Company Image">
                    </div>
                    <div class="about-three__image__two wow fadeInUp" data-wow-delay="200ms">
                        <img loading="lazy" src="assets/images/resources/about-3-2.png" alt="Dhaka Fiber Net Limited - Service Image">
                    </div>
                    <!-- Experience counter - Consider removing if not critical -->
                </div>
            </div>
            <div class="col-lg-6 wow fadeInRight" data-wow-delay="00ms">
                <div class="about-three__content">
                    <div class="sec-title text-left">
                        <h6 class="sec-title__tagline bw-split-in-right"><span class="sec-title__tagline__left-border"></span>About Our Internet<span class="sec-title__tagline__right-border"></span></h6>
                        <h3 style="font-size:46px;" class="sec-title__title bw-split-in-left">The Best <span>Internet</span> Service Provider in Your area</h3>
                    </div>
                    <p class="about-three__content__text">
                        At Dhaka Fiber Net Limited, we take pride in delivering high-speed, reliable, and affordable internet to keep you connected seamlessly. 
                        Whether you're streaming, gaming, or working from home, our cutting-edge fiber-optic network ensures lightning-fast speeds and uninterrupted browsing.
                    </p>
                    <!-- Rest of the about section... -->
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Optimize the availability check form -->
<section class="mail-one mt-5 mb-5 ">
    <div class="mail-one__bg" style="background-image: url(assets/images/backgrounds/mail-bg-1.webp);"></div>
    <div class="container">
        <div class="mail-one__content">
            <div class="sec-title text-left">
                <h6 class="sec-title__tagline bw-split-in-right"><span class="sec-title__tagline__left-border"></span>wifi providers near me <span class="sec-title__tagline__right-border"></span></h6>
                <h3 class="sec-title__title bw-split-in-left">Check Availability In <span>Your Area</span></h3>
            </div>
            <form method="GET" action="<?php echo e(route('search.branch')); ?>" class="mail-one__newsletter" id="availabilityForm">
                <?php echo csrf_field(); ?>
                <input type="text" name="search" placeholder="Search Branch by your area..." required aria-label="Search area for branch availability">
                <span class="mail-one__newsletter__icon"><i class="icon-location"></i></span>
                <button type="submit" class="ienet-btn"><span>Check Availability</span></button>
            </form>
        </div>
    </div>
</section>



        <section class="packages-two mb-5">
            <div class="packages-two__bg jarallax" data-jarallax data-speed="0.3" data-imgPosition="50% -100%" style="background-image: url(assets/images/backgrounds/price-bg-1.jpg);"></div>
            <!-- /.packages-two__bg -->
            <div class="packages-two__shape" style="background-image: url(assets/images/shapes/price-bg-shape-2.png);"></div>
            <div class="container">
                <div class="row">
                    <div class="col-md-8 wow fadeInUp" data-wow-delay="00ms">
                        <div class="sec-title text-left">

                            <h6 class="sec-title__tagline bw-split-in-right"><span class="sec-title__tagline__left-border"></span>Our Best Plan<span class="sec-title__tagline__right-border"></span></h6><!-- /.sec-title__tagline -->

                            <h3 class="sec-title__title bw-split-in-left">Select Your <span>Best Plan</span></h3><!-- /.sec-title__title -->
                        </div><!-- /.sec-title -->
                    </div>
                    <div class="col-md-4 wow fadeInUp" data-wow-delay="00ms">
                        <a href="<?php echo e(url('package/home-internet')); ?>" class="ienet-btn packages-two__btn"><span>View All Service<span class="ienet-btn__icon"><i class="fas fa-chevron-right"></i></span></span></a>
                    </div>
                </div>
                <div class="row gutter-y-30">
                    <?php $__empty_1 = true; $__currentLoopData = $get_data; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $package): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                        <div class="col-lg-4 col-md-6 wow fadeInUp" data-wow-delay="100ms">
                            <div class="packages-two__card">
                                <div class="packages-two__card__inner">
                                    <div class="packages-two__card__bg"></div>
                                    <div class="packages-two__card__hover" style="background-image: url(assets/images/resources/package-2-2.jpg);"></div>
                                    <div class="packages-two__card__price"><?php echo e($package->speed); ?><span>Mbps</span></div>
                                    <h3 class="packages-two__card__title">৳<?php echo e(number_format($package->price)); ?><span>Month</span></h3>
                                    <ul class="packages-two__card__list">
                                        <li><span class="fas fa-check"></span>
                                            <?php if($package->speed_mode == 1): ?>
                                                Bandwidth Shared (1:8 Ratio)
                                            <?php else: ?>
                                                Bandwidth Dedicated 
                                            <?php endif; ?>
                                        </li>
                                        <li><span class="fas fa-check"></span><?php echo e($package->connection_media); ?></li>
                                        <li><span class="fas fa-check"></span>
                                            <?php if($package->connection_charge == 0): ?>
                                                Connection Charge Free 
                                            <?php else: ?>
                                                Connection Charge ৳<?php echo e($package->connection_charge); ?>

                                            <?php endif; ?>
                                        </li>
                                        <li><span class="fas fa-check"></span>24/7 Customer Support</li>
                                    </ul>
                                    <a class="packages-two__card__rm" href="<?php echo e(route('rconnect','package='.$package->id)); ?>"><i class="icon-right-chevron"></i></a>
                                </div>
                            </div>
                        </div><!-- item -->
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
        <div class="text-center py-5">
            <p>No packages available at the moment.</p>
        </div>
        <?php endif; ?>
                </div>
                <div class="packages-two__newsletter wow fadeInUp" style="background-image: url(assets/images/backgrounds/mail-bg-2.jpg);">
                    <div class="packages-two__newsletter__shape-left" style="background-image: url(assets/images/resources/mail-2-shape-1.png);"></div>
                    <div class="packages-two__newsletter__shape-right" style="background-image: url(assets/images/resources/mail-2-shape-2.png);"></div>
                    <h3 class="packages-two__newsletter__title">Check Our Best packages</h3>
                    
                </div>
            </div>
        </section>

<!-- Packages Section - Optimize loop -->


<!-- Feature Start -->
<section class="feature-three">
    <div class="feature-three__bg jarallax" data-jarallax data-speed="0.3" data-imgPosition="50% -100%" style="background-image: url(assets/images/backgrounds/feature-bg-3.jpg);"></div>
    <div class="container">
        <div class="sec-title text-center">

            <h6 class="sec-title__tagline bw-split-in-right"><span class="sec-title__tagline__left-border"></span>Our facility<span class="sec-title__tagline__right-border"></span></h6><!-- /.sec-title__tagline -->

            <h3 class="sec-title__title bw-split-in-left">Our Special <span>Features</span></h3><!-- /.sec-title__title -->
        </div><!-- /.sec-title -->
        <div class="row">
            <div class="col-xl-6 col-lg-6 wow fadeInLeft" data-wow-delay="00ms">
                <div class="feature-three__box">
                    <div class="feature-three__box__icon"><i class="icon-dashboard"></i></div>
                    <h5 class="feature-three__box__title">Ultra-Fast Fiber Optic Internet</h5>
                    <p class="feature-three__box__text">
                        Experience lightning-speed connectivity with our advanced fiber-optic network. 
                    </p>
                </div>
                <div class="feature-three__box">
                    <div class="feature-three__box__icon"><i class="icon-tv"></i></div>
                    <h5 class="feature-three__box__title">Ultra fast FTP</h5>
                    <p class="feature-three__box__text">
                        With enterprise-grade FTP infrastructure, we deliver 99.9% uptime, ensuring your internet never slows down—whether for work, education, or entertainment.
                    </p>
                </div>
                <div class="feature-three__box">
                    <div class="feature-three__box__icon"><i class="icon-planning"></i></div>
                    <h5 class="feature-three__box__title">Flexible & Affordable Plans</h5>
                    <p class="feature-three__box__text">
                       Choose from customized, budget-friendly packages designed for homes and businesses. No hidden fees—just high-speed internet at the best price!
                    </p>
                </div>
            </div>
            <div class="col-xl-6 col-lg-6 wow fadeInUp" data-wow-delay="100ms">
                <div class="feature-three__image">
                    <div class="feature-three__image__one">
                        <img src="assets/images/resources/feature-3-1.jpg" alt="Dhaka Fiber Net Limited">
                    </div>
                    <div class="feature-three__image__border">
                        <img src="assets/images/shapes/feature-3-border.png" alt="Dhaka Fiber Net Limited">
                    </div>
                    <div class="feature-three__image__two">
                        <img src="assets/images/resources/feature-3-2.jpg" alt="Dhaka Fiber Net Limited">
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
<!-- Feature End -->

<section class="faq-one faq-one--home-three">
    <div class="faq-one__bg" style="background-image: url(assets/images/shapes/faq-bg-3.webp);"></div>
    <div class="container">
        <div class="row">
            <div class="col-lg-6">
                <div class="faq-one__content">
                    <div class="sec-title text-left">

                        <h6 class="sec-title__tagline bw-split-in-right"><span class="sec-title__tagline__left-border"></span>frequently asked questions<span class="sec-title__tagline__right-border"></span></h6><!-- /.sec-title__tagline -->

                        <h3 class="sec-title__title bw-split-in-left">Why Should <span>Work</span> With Us</h3><!-- /.sec-title__title -->
                    </div><!-- /.sec-title -->
                    <!-- section-title -->
                    <div class="about-two__content__box">
                        <div class="about-two__content__box__icon"><i class="icon-world"></i></div>
                        <h5 class="about-two__content__box__title">Super Fast Internet</h5>
                        <p class="about-two__content__box__text">
                            Experience lightning-fast browsing and streaming with Dhaka Fiber Net Limited's super-fast internet, delivering unmatched speed and reliability!
                        </p>
                    </div>
                    <div class="about-two__content__box">
                        <div class="about-two__content__box__icon"><i class="icon-wifi-router"></i></div>
                        <h5 class="about-two__content__box__title">Free Installations</h5>
                        <p class="about-two__content__box__text">
                            Enjoy seamless connectivity with Dhaka Fiber Net Limited's free installations—get your high-speed internet set up at no extra cost!
                        </p>
                    </div>
                </div><!-- /.faq-one__contact -->
            </div><!-- /.col-lg-6 -->
            <div class="col-lg-6">
                <div class="faq-one__accordion ienet-accrodion" data-grp-name="ienet-accrodion">
                    <?php $__currentLoopData = $faqs; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $data): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <div class="accrodion">
                        <div class="accrodion-title">
                            <h4>
                                <span class="accrodion-title__icon"></span><!-- /.accrodion-title__icon -->
                                <?php echo e($data->question); ?>

                            </h4>
                        </div><!-- /.accordian-title -->
                        <div class="accrodion-content">
                            <div class="inner">
                                <p>
                                    <?php echo $data->answer; ?>

                                </p>
                            </div><!-- /.accordian-content -->
                        </div>
                    </div><!-- /.accordian-item -->
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>


                </div>
            </div><!-- /.col-lg-6 -->
        </div><!-- /.row -->
    </div><!-- /.container -->
</section><!-- /.faq-one -->

<section class="blog-three">
    <div class="blog-three__bg" style="background-image: url(assets/images/shapes/blog-bg-3.webp);"></div>
    <div class="container">
        <div class="sec-title text-center">

            <h6 class="sec-title__tagline bw-split-in-right"><span class="sec-title__tagline__left-border"></span>latest blog<span class="sec-title__tagline__right-border"></span></h6><!-- /.sec-title__tagline -->

            <h3 class="sec-title__title bw-split-in-left">Our Latest <span>Blog</span> News</h3><!-- /.sec-title__title -->
        </div><!-- /.sec-title -->
        <div class="row">
            <div class="col-lg-9">
                <div class="blog-three__item">
                    <div class="blog-three__item__image">
                        <img src="<?php echo e(asset('assets/images/blogs/'.$latestBlog->image)); ?>" alt="<?php echo e($latestBlog->title); ?>">
                        <img src="<?php echo e(asset('assets/images/blogs/'.$latestBlog->image)); ?>" alt="<?php echo e($latestBlog->title); ?>">
                        <a href="<?php echo e(route('blogs.details',$latestBlog->slug)); ?>" class="blog-three__item__image__link"><span class="sr-only">Dhaka Fiber Net Limited</span><!-- /.sr-only --></a>
                    </div>
                    <!--blog-image-->
                    <div class="blog-three__item__content">
                        
                        <?php $__currentLoopData = $nextTwoBlogs; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $blog): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <div class="blog-three__item__content__item">
                            <div class="blog-three__item__date"><?php echo e(Carbon\Carbon::parse($blog->published_at)->format('d M Y')); ?></div><!-- /.blog-card__date -->
                            <ul class="list-unstyled blog-three__item__meta">
                                <li><a href="<?php echo e(route('blogs.details',$blog->slug)); ?>"><i class="fas fa-user-alt"></i>by Admin</a></li>
                                <li><a href="<?php echo e(route('blogs.details',$blog->slug)); ?>"><i class="fas fa-eye"></i><?php echo e($blog->views); ?> views</a>
                                </li>
                            </ul><!-- /.list-unstyled blog-card__meta -->
                            <h3 class="blog-three__item__title"><a href="<?php echo e(route('blogs.details',$blog->slug)); ?>"><?php echo e($blog->title ?? 'No Translation Available'); ?></a></h3><!-- /.blog-card__title -->
                            <p class="blog-three__item__text">
                                <?php echo e($blog->title ?? 'No Translation Available'); ?>

                            </p><!-- /.blog-card__text -->
                        </div>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                    </div>
                </div>
            </div>

        </div>
    </div><!-- /.container -->
</section><!-- /.blog-one -->

<!-- Client carousel - Consider lazy loading or removing if not critical -->
<div class="client-carousel" style="padding: 36px 0px!important;">
    <div class="container">
        <h3 class="sec-title__title" style="text-align: center;">Our <span>Partners</span></h3>
        <!-- Consider static display for partners instead of carousel -->
        <div class="d-flex justify-content-center flex-wrap">
            <?php
                $partners = [
                    ['src' => 'microsoft.png', 'alt' => 'microsoft'],
                    ['src' => 'google.png', 'alt' => 'google'],
                    ['src' => 'facebook.png', 'alt' => 'facebook'],
                    ['src' => 'akamai.png', 'alt' => 'akamai'],
                    ['src' => 'cloudflare.png', 'alt' => 'cloudflare']
                ];
            ?>
            
            <?php $__currentLoopData = $partners; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $partner): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
            <div class="mx-4 my-2">
                <img loading="lazy" src="<?php echo e(asset('assets/images/patners/'.$partner['src'])); ?>" 
                     alt="<?php echo e($partner['alt']); ?>" 
                     style="height: 150px; width: auto;">
            </div>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
        </div>
    </div>
</div>

<?php $__env->stopSection(); ?>
<?php echo $__env->make('layouts.web.master', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH C:\xampp\htdocs\greetings_online\resources\views/fontend/index.blade.php ENDPATH**/ ?>