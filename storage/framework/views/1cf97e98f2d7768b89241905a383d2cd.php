
<?php
    $meta = App\Models\SiteSeo::where('page','contact')->first();
?> 
<?php $__env->startSection('title',$meta->title); ?>
<?php $__env->startSection('metatag'); ?>
<meta name="title" content="<?php echo e($meta->title); ?> | Dhaka Fiber Net Ltd.">
<meta name="description" content="<?php echo e($meta->description); ?>">
<meta name="keywords" content="<?php echo e($meta->keywords); ?>" />


<!-- Open Graph general (Facebook, Pinterest & Google+) -->
<meta property="og:title" content="<?php echo e($meta->title); ?> | Dhaka Fiber Net Ltd.">
<meta property="og:description" content="<?php echo e($meta->description); ?>">
<meta property="og:image" content="<?php echo e(asset('assets/images/seo/'. $meta->image)); ?>">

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
<meta name="twitter:image:src" content="<?php echo e(asset('assets/images/seo/'. $meta->image )); ?>">
<!-- Twitter - Product (e-commerce) -->
<script src="https://www.google.com/recaptcha/api.js?render=<?php echo e(env('NOCAPTCHA_SITEKEY')); ?>"></script>
<script>
    grecaptcha.ready(function() {
        grecaptcha.execute('<?php echo e(env('NOCAPTCHA_SITEKEY')); ?>', {action: 'submit'}).then(function(token) {
            document.getElementById("recaptchaResponse").value = token;
        });
    });
</script>
<?php $__env->stopSection(); ?>
<?php $__env->startSection('style'); ?>
<script async src="https://www.google.com/recaptcha/api.js"></script>

<?php $__env->stopSection(); ?>
<?php $__env->startSection('content'); ?>
<section class="page-header">
    <div class="page-header__bg"></div>
    <div class="page-header__layer"></div>
    <!-- /.page-header__bg -->
    <div class="container">
        <h2 class="page-header__title bw-split-in-left">Contact Us</h2><!-- /.page-title -->
        <ul class="ienet-breadcrumb list-unstyled">
            <li><a href="<?php echo e(url('/')); ?>">Home</a></li>
            <li><span>Contact</span></li>
        </ul><!-- /.thm-breadcrumb list-unstyled -->
    </div><!-- /.container -->
</section><!-- /.page-header -->

<section class="contact-one">
    <div class="container">
        <div class="row">
            <div class="col-xl-4">
                <ul class="list-unstyled contact-one__info">
                    <li class="contact-one__info__item">
                        <div class="contact-one__info__icon">
                            <i class="icon-maps-and-flags"></i>
                        </div><!-- /.contact-one__info__icon -->
                        <div class="contact-one__info__content">
                            <h4 class="contact-one__info__title">Location</h4>
                            <!-- /.contact-one__info__title -->
                            <p class="contact-one__info__text">76, Shohid Buddhijibi Munir Chowdhury Shorak, Cental Road, Dhada-1205
</p><!-- /.contact-one__info__text -->
                        </div><!-- /.contact-one__info__content -->
                    </li>
                    <li class="contact-one__info__item">
                        <div class="contact-one__info__icon">
                            <i class="icon-telephone"></i>
                        </div><!-- /.contact-one__info__icon -->
                        <div class="contact-one__info__content">
                            <h4 class="contact-one__info__title"><?php echo e(__('contact.phone')); ?></h4>
                            <!-- /.contact-one__info__title -->
                            <p class="contact-one__info__text">
                                <a href="tel:01741636674">01741636674</a><br>
                                <a href="tel:01674899194">01674899194</a>
                            </p><!-- /.contact-one__info__text -->
                        </div><!-- /.contact-one__info__content -->
                    </li>
                    <li class="contact-one__info__item">
                        <div class="contact-one__info__icon">
                            <i class="icon-mail"></i>
                        </div><!-- /.contact-one__info__icon -->
                        <div class="contact-one__info__content">
                            <h4 class="contact-one__info__title">Support Email</h4>
                            <!-- /.contact-one__info__title -->
                            <p class="contact-one__info__text">
                                <a href="mailto:kudrathp@yahoo.com" class="link">kudrathp@yahoo.com</a> <br>
                                            <a href="mailto:info@dfnbd.net" class="link">info@greetingsonline.com</a>
                            </p><!-- /.contact-one__info__text -->
                        </div><!-- /.contact-one__info__content -->
                    </li>
                </ul><!-- /.list-unstyled -->
            </div><!-- /.col-xl-4 -->
            <div class="col-xl-8">
                <form class="contact-one__form contact-form-validated form-one wow fadeInUp" data-wow-duration="1500ms" action="<?php echo e(route('contact.sendmessage')); ?>" method="POST" id="contact-form"> <?php echo csrf_field(); ?>
                    <div class="contact-one__form__bg" style="background-image: url(assets/images/shapes/contact-bg-1.png);"></div>
                    <div class="row">
                        <div class="col-md-6">
                            <div class="contact-one__form__image">
                                <img src="<?php echo e(asset('assets/images/resources/contact-1-1.jpg')); ?> " alt="Dhaka fiber net">
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-one__group">
                                <div class="form-one__control form-one__control--full">
                                    <input type="text" name="name" placeholder="Your Name *">
                                </div>
                                <div class="form-one__control form-one__control--full">
                                    <input type="email" name="email" placeholder="Email Address *">
                                </div>                                
                                <div class="form-one__control form-one__control--full">
                                    <input type="text" name="phone" id="phone" placeholder="Phone Number *">
                                </div>
                                
                                <div class="form-one__control form-one__control--full">
                                    <textarea name="message" id="message" class="bubble-editor" placeholder="Enter Your Messege here * "></textarea>
                                </div>
                                <div class="form-one__control form-one__control--full">
                                    <div class="g-recaptcha" name="recaptcha" data-sitekey="<?php echo e(env('GOOGLE_RECAPTCHA_KEY')); ?>" data-callback="enableSubmit"></div>
                                    <?php if($errors->has('g-recaptcha-response')): ?>
                                        <span class="text-danger"><?php echo e($errors->first('g-recaptcha-response')); ?></span>
                                    <?php endif; ?>
                                </div>
                                
                                <div class="form-one__control form-one__control--full">
                                    <button type="submit" class="ienet-btn" id="submitBtn"><span><?php echo e(__('contact.submit_button')); ?><span class="ienet-btn__icon"><i class="fas fa-chevron-right"></i></span></span></button>
                                </div>
                            </div>
                        </div>
                    </div>
                </form>
            </div><!-- /.col-xl-8 -->
        </div><!-- /.row -->
    </div><!-- /.container -->
</section><!-- /.contact-one -->

<section class="google-map">
    <div class="google-map google-map__@@extraClassName">
        <iframe title="template google map" src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d1825.9303473562777!2d90.3833505463443!3d23.75234656343872!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x3755b93b2814f21f%3A0x185b5a79e0e48b6!2sDhaka%20Fiber%20Net%20Ltd.(Head%20Office)!5e0!3m2!1sen!2sbd!4v1731127067861!5m2!1sen!2sbd" class="map__@@extraClassName" allowfullscreen></iframe>
    </div>
    <!-- /.google-map -->
</section><!-- /.contact-map -->
<?php $__env->stopSection(); ?>
<?php $__env->startSection('scripts'); ?>
<script src="<?php echo e(asset('assets/admin/plugins/jquery-validation/jquery.validate.min.js')); ?>"></script>
<script src="<?php echo e(asset('assets/admin/plugins/jquery-validation/additional-methods.min.js')); ?>"></script>
<script src="<?php echo e(asset('assets/js/form-validation.js')); ?>"></script>
<script>
    function enableSubmit() {
        document.getElementById("submitBtn").disabled = false;
    }
</script>

<?php $__env->stopSection(); ?>
<?php echo $__env->make('layouts.web.master', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH C:\xampp\htdocs\greetings_online\resources\views/fontend/contact/contact.blade.php ENDPATH**/ ?>