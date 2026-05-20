<?php
    $banners = App\Models\Banner::where('status', 1)->get();
?>



        <section class="main-slider-two" id="home">
            <div class="main-slider-two__carousel ienet-owl__carousel owl-carousel" data-owl-options='{
            "loop": true,
            "animateOut": "fadeOut",
            "animateIn": "fadeIn",
            "items": 1,
            "autoplay": true,
            "autoplayTimeout": 7000,
            "smartSpeed": 1000,
            "nav": false,
            "navText": ["<span class=\"icon-left-arrow\"></span>","<span class=\"icon-right-arrow\"></span>"],
            "dots": true,
            "dotData": true,
            "dotsData": true,
            "margin": 0
            }'>
                <?php $__currentLoopData = $banners; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $banner): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <div class="item" data-dot="<button>01</button>">
                        <div class="main-slider-two__item">
                            <div class="main-slider-two__bg">
                                <img src="<?php echo e(asset('assets/images/banners/'.$banner->image)); ?>" alt="<?php echo e($banner->title); ?>" />
                                <img src="<?php echo e(asset('assets/images/banners/'.$banner->image)); ?>" alt="<?php echo e($banner->title); ?>" />
                            </div>
                            <div class="main-slider-two__content">
                                <h5 class="main-slider-two__sub-title"><span class="main-slider-two__sub-title__border"></span>We make the web a better place!</h5>
                                <!-- slider-sub-title -->
                                <h2 class="main-slider-two__title"><?php echo e($banner->title); ?></h2><!-- slider-title -->
                                
                                <div class="main-slider-two__btn">
                                    <a href="<?php echo e($banner->link); ?>" class="ienet-btn"><span>Visit <span class="ienet-btn__icon"><i class="fas fa-chevron-right"></i></span></span></a><!-- slider-btn -->
                                </div>

                            </div><!-- slider-content -->



                        </div>
                    </div><!-- item -->
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                
            </div>
            <div class="main-slider-two__social">

                <a href="https://facebook.com/">
                    <i class="fab fa-facebook-f" aria-hidden="true"></i>
                    <span class="sr-only">Facebook</span>
                </a>
                <a href="https://twitter.com/">
                    <i class="fab fa-twitter" aria-hidden="true"></i>
                    <span class="sr-only">Twitter</span>
                </a>
                <a href="https://instagram.com/">
                    <i class="fab fa-instagram" aria-hidden="true"></i>
                    <span class="sr-only">Instagram</span>
                </a>
                <a href="https://www.youtube.com/">
                    <i class="fab fa-youtube" aria-hidden="true"></i>
                    <span class="sr-only">Youtube</span>
                </a>
            </div>
        </section><?php /**PATH C:\xampp\htdocs\greetings_online\resources\views/fontend/components/home/banner.blade.php ENDPATH**/ ?>