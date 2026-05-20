
<?php $__env->startSection('style'); ?>
<style>

/* Only animate when parent is hovered */
.packages-two__card:hover .packages-two__card__price::before {
    content: "";
    position: absolute;
    top: -5px;
    left: -5px;
    right: -5px;
    bottom: -5px;
    border: 2px solid rgb(13, 151, 93);
    border-radius: 50%;
    animation: pulseBorder 2s infinite ease-in-out;
    z-index: -1;
}

@keyframes pulseBorder {
    10% {
        box-shadow: 0 0 0 2px rgba(208, 238, 138, 0.5);
    }
    20% {
        box-shadow: 0 0 0 4px rgba(208, 238, 138, 0.5),
                    0 0 0 8px rgba(208, 238, 138, 0.3);
    }

}

    .dev-center-tabs {
        display: flex;
        justify-content: center;
        margin-bottom: 30px;
    }

/* On hover, show the text */
.packages-two__card__rm::after {
    content: "Get Connection";
    position: absolute;
    right: 120%; 
    top: 50%;
    transform: translateY(-150%);
    background-color: #7BA833;
    /* border: 1px solid #7BA833; */
    color: #fff;
    padding: 6px 12px;
    border-radius: 6px;
    white-space: nowrap;
    opacity: 0;
    pointer-events: none;
    transition: opacity 0.3s ease, transform 0.3s ease;
    font-size: 14px;
    box-shadow: 0 4px 10px rgba(0, 0, 0, 0.2);
    z-index: 10;
}

.packages-two__card__rm:hover::after {
    opacity: 1;
    transform: translateY(-50%) translateX(5px);
}
/* Popular Package Badge Only */
    .popular-badge {
        position: absolute;
        top: 28px;
        right: 15px;
        background: #097969;
        color: white;
        font-size: 11px;
        font-weight: 700;
        text-transform: uppercase;
        padding: 4px 10px;
        border-radius: 4px;
        z-index: 2;
        box-shadow: 0 2px 5px rgba(0,0,0,0.1);
        letter-spacing: 0.5px;
        rotate: 13deg;
    }
    
    .popular-badge::after {
        content: "";
        position: absolute;
        bottom: -5px;
        right: 10px;
        width: 0;
        height: 0;
        border-left: 5px solid transparent;
        border-right: 5px solid transparent;
        border-top: 5px solid #097969;
    }
    
    /* Optional: Add subtle animation on hover */
    .packages-two__card:hover .popular-badge {
        animation: bounce 0.5s;
    }
    
    @keyframes bounce {
        0%, 100% { transform: translateY(0); }
        50% { transform: translateY(-3px); }
    }
/* Tab Styling */
.tab-buttons {
    background: #f8f9fa;
    border-radius: 50px;
    padding: 5px;
    box-shadow: 0 4px 15px rgba(0,0,0,0.1);
}

.tab-btn {
    padding: 12px 25px;
    font-weight: 600;
    color: #6c757d;
    border-radius: 50px;
    transition: all 0.3s ease;
    position: relative;
    overflow: hidden;
    cursor: pointer;
}

.tab-btn:hover {
    color: #0066cc;
    transform: translateY(-2px);
}

.tab-btn.active-btn {
    background: linear-gradient(135deg, #0066cc, #004d99);
    color: white;
    box-shadow: 0 4px 15px rgba(0,102,204,0.3);
}

/* OTT Offer Section */
.ott-offer-includes {
    position: absolute;
    top: 90px;
    right: 0;
    width: 150px;
    text-align: center;
    z-index: 2;
}

.ott-includes-text {
    font-size: 11px;
    color: var(--ienet-text, #737177);
    font-weight: 600;
    margin-bottom: 8px;
    text-transform: uppercase;
    letter-spacing: 0.5px;
}

.ott-logos {
    display: flex;
    justify-content: center;
    margin-right: 10px;
}

.ott-logo-grid {
    display: grid;
    grid-template-columns: repeat(3, 1fr);
    gap: 8px;
}

.ott-logos img {
    height: 40px;
    width: 40px;
    opacity: 0.9;
    transition: all 0.3s ease;
    border-radius: 50%;
    background: rgba(255,255,255,0.95);
    padding: 3px;
    filter: grayscale(25%);
    box-shadow: 0 3px 10px rgba(0,0,0,0.1);
    border: 2px solid #271e5c;
    object-fit: fill;
}

.ott-logos img:hover {
    opacity: 1;
    filter: grayscale(0%) contrast(1) brightness(1);
    transform: scale(1.1) rotate(5deg);
    box-shadow: 0 5px 15px rgba(0,0,0,0.2);
}

/* Package List Highlight */
.ott-highlight {
    color: #DF2339;
    font-weight: 600;
    margin-top: 10px;
    position: relative;
    padding-left: 25px;
}

.ott-highlight span {
    color: #DF2339;
}

/* Hover States */
.packages-two__card:hover .ott-offer-badge {
    background: linear-gradient(135deg, #FF6B6B, #DF2339);
    color: white;
}

.packages-two__card:hover .ott-includes-text {
    color: rgba(255,255,255,0.8);
}

.packages-two__card:hover .ott-logos img {
    border-color: white;
    background: rgba(255,255,255,0.2);
}

.packages-two__card:hover .ott-highlight {
    color: white;
}

.packages-two__card:hover .ott-highlight span {
    color: white;
}

/* Animation */
@keyframes pulse {
    0% { transform: scale(1); }
    50% { transform: scale(1.05); }
    100% { transform: scale(1); }
}

    .special-packages {
        width: 100%;
        margin-bottom: 40px;
    }
    .section-title {
        text-align: center;
        margin-bottom: 30px;
        font-size: 28px;
        color: #2a2a2a;
        position: relative;
        padding-bottom: 15px;
    }
    .section-title:after {
        content: '';
        position: absolute;
        left: 50%;
        bottom: 0;
        transform: translateX(-50%);
        width: 80px;
        height: 3px;
        background: linear-gradient(to right, #f32f53, #4a78ef);
    }
</style>
<?php $__env->stopSection(); ?>
<?php $__env->startSection('title','Home Internet Packages'); ?>
<?php $__env->startSection('metatag'); ?>

<meta name="title" content="Home Internet Packages | Dhaka Fiber Net Ltd.">
<meta name="description" content="Dhaka Fiber Net Ltd: Reliable, high-speed fiber-optic internet in Dhaka. Affordable plans, seamless connectivity, and 24/7 support for homes and businesses">
<meta name="keywords" content="Dhaka Fiber Net Ltd,Best ISP in Dhaka, High-speed internet provider Dhaka, Unlimited fiber internet plans, Affordable home internet Dhaka, Reliable business internet service, Fast broadband in Dhaka, Dhaka internet deals 2024, Fiber-optic internet provider, 24/7 internet support Dhaka, Wi-Fi solutions for home and office" />


<!-- Open Graph general (Facebook, Pinterest & Google+) -->
<meta property="og:title" content="Home Internet Packages | Dhaka Fiber Net Ltd.">
<meta property="og:description" content="Dhaka Fiber Net Ltd: Reliable, high-speed fiber-optic internet in Dhaka. Affordable plans, seamless connectivity, and 24/7 support for homes and businesses">
<meta property="og:image" content="<?php echo e(asset('assets/images/seo/homeimage.png')); ?>">

<meta property="og:url" content="<?php echo e(url()->current()); ?>">
<meta property="og:site_name" content="Dhaka Fiber Net Ltd">
<meta property="og:locale" content="bd"> 
<meta property="og:type" content="internet service provider">
<!-- Schema.org for Google -->
<meta itemprop="title" content="Home Internet Packages | Dhaka Fiber Net Ltd.">
<meta itemprop="description" content="Dhaka Fiber Net Ltd: Reliable, high-speed fiber-optic internet in Dhaka. Affordable plans, seamless connectivity, and 24/7 support for homes and businesses">
<meta itemprop="image" content="<?php echo e(asset('assets/images/seo/homeimage.png')); ?>">

<!-- Twitter -->
<meta name="twitter:card" content="Home Internet Packages | Dhaka Fiber Net Ltd.">
<meta name="twitter:title" content="Home Internet Packages | Dhaka Fiber Net Ltd.">
<meta name="twitter:description" content="Dhaka Fiber Net Ltd: Reliable, high-speed fiber-optic internet in Dhaka. Affordable plans, seamless connectivity, and 24/7 support for homes and businesses">
<meta name="twitter:site" content="<?php echo e(url()->current()); ?>">
<meta name="twitter:creator" content="@dfnbd.net">
<meta name="twitter:image:src" content="<?php echo e(asset('assets/images/seo/homeimage.png')); ?>">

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
<?php $__env->startSection('content'); ?>

<section class="page-header">
    <div class="page-header__bg"></div>
    <div class="page-header__layer"></div>
    <!-- /.page-header__bg -->
    <div class="container">
        <h2 class="page-header__title bw-split-in-left">Home Internet</h2><!-- /.page-title -->
        <ul class="ienet-breadcrumb list-unstyled">
            <li><a href="<?php echo e(url('/')); ?>">Home</a></li>
            <li><span>Packages</span></li>
        </ul><!-- /.thm-breadcrumb list-unstyled -->
    </div><!-- /.container -->
</section><!-- /.page-header -->

<section class="packages-two packages-two--page" style="padding-top:50px!important;">
    <div class="container">
        <div class="row gutter-y-30">
            
            
            <!-- Today's Best Packages Section (shown when tab 1 is active) -->
            <div id="todays-best" class="special-packages" style="display: none;">
                <h3 class="section-title">Today's best sales</h3>
                <div class="row gutter-y-30" id="todays-best-container"></div>
            </div>
            
            <!-- Weekend Best Packages Section (shown when tab 1 is active) -->
            <div id="weekend-best" class="special-packages" style="display: none;">
                <h3 class="section-title">Last month best sales</h3>
                <div class="row gutter-y-30" id="weekend-best-container"></div>
            </div>
                            
            <!-- Regular Packages -->
            <?php $__currentLoopData = $get_data; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $data): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
            <div class="col-lg-4 col-md-6 wow fadeInUp package-item" 
                 data-wow-delay="00ms"
                 data-category="<?php echo e($data->pack_group); ?>">
                <div class="packages-two__card">
                    <div class="packages-two__card__inner">
                        <div class="packages-two__card__bg"></div>
                        <div class="packages-two__card__hover" style="background-image: url('<?php echo e(asset('assets/images/resources/package-2-1.jpg')); ?>');"></div>
                        <div class="packages-two__card__price" style="font-size: 56px"><?php echo e($data->speed); ?> <span style="float: right;">Mbps</span></div>
                        <h3 class="packages-two__card__title">৳<?php echo e($data->price); ?> <span>/ Month</span></h3>
                        <!-- OTT Offer Section -->
                        <?php if(!empty($data->ottes)): ?>
                        <?php
                            $ottIds = explode(',', $data->ottes);
                            $ottes = DB::table('ott_platforms')->whereIn('id', $ottIds)->get();
                        ?>
                        <?php if($ottes->isNotEmpty()): ?>
                            <div class="ott-offer-includes">
                                <div class="ott-includes-text">Also includes:</div>
                                <div class="ott-logos">
                                    <div class="ott-logo-grid">
                                        <?php $__currentLoopData = $ottes; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $ott): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                            <img src="<?php echo e(asset('assets/images/otts/' . $ott->logo)); ?>" alt="<?php echo e($ott->name); ?>" title="<?php echo e($ott->name); ?>">
                                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                    </div>
                                </div>
                            </div>
                        <?php endif; ?>
                    <?php endif; ?>
                        
                        <ul class="packages-two__card__list">
                            <li><span class="fas fa-check"></span>
                            <?php if($data->speed_mode == 1): ?>
                                Bandwidth Shared (1:8 Ratio)
                            <?php else: ?>
                                Bandwidth Dedicated 
                            <?php endif; ?>
                            </li>
                            <li><span class="fas fa-check"></span>
                                <?php echo e($data->connection_media); ?>

                            </li>
                            <li><span class="fas fa-check"></span>
                                <?php if($data->connection_charge == 0): ?>
                                    Connection Charge Free 
                                <?php else: ?>
                                    Connection Charge ৳<?php echo e($data->connection_charge); ?>    
                                <?php endif; ?>
                            </li>
                            <li><span class="fas fa-check"></span>24/7 Customer Support</li>
                            <?php
                                $additionalinfos = explode('.', $data->additional_info);
                            ?>

                            <?php $__currentLoopData = $additionalinfos; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $additionalinfo): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                            <?php if(trim($additionalinfo) != ''): ?>
                                <li>
                                    <span class="fas fa-check"></span> <?php echo e(trim($additionalinfo)); ?>

                                </li>
                            <?php endif; ?>
                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                        </ul>
                        <a class="packages-two__card__rm" href="<?php echo e(route('rconnect','package='.$data->id)); ?>"><i class="icon-cart" aria-hidden="true"></i></a>
                    </div>
                </div>
            </div><!-- item -->
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
        </div>
        <div class="col-lg-12 col-md-12 wow fadeInUp pt-5" >
            <h1 style="text-align: center;" >Home Internet Packages in Bangladesh</h1>
            <p>DFN Internet provides reliable and high-speed <a href="<?php echo e(url('package/home-internet')); ?>">home internet packages in Bangladesh</a>, perfect for browsing, online classes, streaming, and gaming. Our affordable fiber broadband internet for home ensures stable WiFi connectivity, unlimited data usage, and low latency at competitive prices. Choose <a href="<?php echo e(url('/')); ?>">DFN Internet</a> for the <a href="<?php echo e(url('package/home-internet')); ?>">best home internet package in BD</a> , backed by strong network performance and <a href="<?php echo e(url('/contact')); ?>">24/7 customer support</a>  for uninterrupted home connectivity.</p>
        </div>
        <p style="text-align: center;margin-top:60px;"> 
            <b> N.B : The packages listed on the website are proposed.</b>
        </p>
    </div>
</section>




<!-- Feature Start -->
<section class="feature-three">
    <div class="feature-three__bg jarallax" data-jarallax data-speed="0.3" data-imgPosition="50% -100%" style="background-image: url('<?php echo e(asset('assets/images/backgrounds/feature-bg-3.jpg')); ?>' );"></div>
    <div class="container">
        <div class="sec-title text-center">

            <h6 class="sec-title__tagline bw-split-in-right"><span class="sec-title__tagline__left-border"></span>Get In Touch<span class="sec-title__tagline__right-border"></span></h6><!-- /.sec-title__tagline -->

            <h3 class="sec-title__title bw-split-in-left">Send us your <span>Requirements</span></h3><!-- /.sec-title__title -->
        </div><!-- /.sec-title -->
        <div class="row">
            <div class="col-xl-4 col-lg-5 wow fadeInLeft" data-wow-delay="00ms">
                <div class="feature-three__box">
                    <div class="feature-three__box__icon"><i class="fas fa-phone"></i></div>
                    <h5 class="feature-three__box__title">24/7 Support</h5>
                    <?php $__currentLoopData = $numbers; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $number): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <a href="tel:+88<?php echo e($number->phone); ?>" class="feature-three__box__text"><?php echo e($number->phone); ?></a>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                    
                </div>
                <div class="feature-three__box">
                    <div class="feature-three__box__icon"><i class="fas fa-envelope"></i></div>
                    <h5 class="feature-three__box__title">Support Mail</h5>
                    <a href="mailto:support@dfnbd.net" class="feature-three__box__text">support@dfnbd.net</a> <br>
                    <a href="mailto:info@dfnbd.net" class="feature-three__box__text">info@dfnbd.net</a>
                </div>
            </div>
            <div class="col-xl-8 col-lg-7 wow fadeInUp" data-wow-delay="100ms">
                <form class="contact-one__form form-one wow fadeInUp animated" action="<?php echo e(route('quotationr')); ?>" id="quotationForm" method="POST"><?php echo csrf_field(); ?>
                    <div class="contact-one__form__bg" style="background-image: url(assets/images/shapes/contact-bg-1.png);"></div> <!-- Form background -->
                    <div class="row">
                        <div class="col-md-12">
                            <div class="form-one__group"> <!-- Form group -->
                                <div class="form-one__control form-one__control--full">
                                    <input type="text" name="name" id="name" placeholder="Name">
                                </div>
                                <div class="col-12">
                                    <div class="form-one__control form-one__control--full">
                                        <input type="text" name="email" id="email" placeholder="Email">
                                    </div>
                                </div>
                                <div class="col-12">
                                    <div class="form-one__control form-one__control--full">
                                        <input type="text" name="phone" id="phone" placeholder="Phone">
                                    </div>
                                </div>
                                

                                <div class="form-one__control form-one__control--full">
                                    <input type="text" name="company" id="company" placeholder="Your Company name">
                                </div>


                                <div class="form-one__control form-one__control--full">
                                    <textarea name="requirement" id="requirement" placeholder="Requirements"></textarea>
                                            <span style="font-size: 12px;color: #000">Requirement Example : Internet 100MBPS , Data connectivity 200 MBPS , Mail Server</span>
                                </div>
                                
                                <div class="form-one__control form-one__control--full">
                                    <textarea name="address" id="address" placeholder="Your Full Address"></textarea>
                                </div>
                                <div class="form-one__control form-one__control--full">
                                    <div class="g-recaptcha" name="recaptcha" data-sitekey="<?php echo e(env('GOOGLE_RECAPTCHA_KEY')); ?>" data-callback="enableSubmit"></div>
                                    <?php if($errors->has('g-recaptcha-response')): ?>
                                        <span class="text-danger"><?php echo e($errors->first('g-recaptcha-response')); ?></span>
                                    <?php endif; ?>
                                </div>
                                <div class="form-one__control form-one__control--full">
                                    <button type="submit" id="submitBtn" class="ienet-btn"> <!-- Submit button -->
                                        <span>Submit<span class="ienet-btn__icon"><i class="fas fa-chevron-right"></i></span></span>
                                    </button>
                                </div>
                            </div>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>
</section>

<section class="faq-one faq-one--home-three">
    <div class="faq-one__bg" style="background-image: url(assets/images/shapes/faq-bg-3.png);"></div>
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
                        <h5 class="about-two__content__box__title">Fast Connected</h5>
                        <p class="about-two__content__box__text">
                            Embarrassing hidden in the middle All the Lorem Ipsum<br> generators on the Internet repeat
                            predefined chunks
                        </p>
                    </div>
                    <div class="about-two__content__box">
                        <div class="about-two__content__box__icon"><i class="icon-wifi-router"></i></div>
                        <h5 class="about-two__content__box__title">Free Installations</h5>
                        <p class="about-two__content__box__text">
                            Embarrassing hidden in the middle All the Lorem Ipsum<br> generators on the Internet repeat
                            predefined chunks
                        </p>
                    </div>
                </div><!-- /.faq-one__contact -->
            </div><!-- /.col-lg-6 -->
            <div class="col-lg-6">
                <div class="faq-one__accordion ienet-accrodion" data-grp-name="ienet-accrodion">
                    <div class="accrodion">
                        <div class="accrodion-title">
                            <h4>
                                <span class="accrodion-title__icon"></span><!-- /.accrodion-title__icon -->
                                What is broadband internet?
                            </h4>
                        </div><!-- /.accordian-title -->
                        <div class="accrodion-content">
                            <div class="inner">
                                <p>
                                    Bring to the table win-win survival strategies to ensure proactive domination. At
                                    the end of the day, going forward,
                                    a new normal that has evolved from generation X is on the
                                </p>
                            </div><!-- /.accordian-content -->
                        </div>
                    </div><!-- /.accordian-item -->
                    <div class="accrodion active">
                        <div class="accrodion-title">
                            <h4>
                                <span class="accrodion-title__icon"></span><!-- /.accrodion-title__icon -->
                                How does broadband internet work?
                            </h4>
                        </div><!-- /.accordian-title -->
                        <div class="accrodion-content">
                            <div class="inner">
                                <p>
                                    Bring to the table win-win survival strategies to ensure proactive domination. At
                                    the end of the day, going forward,
                                    a new normal that has evolved from generation X is on the
                                </p>
                            </div><!-- /.accordian-content -->
                        </div>
                    </div><!-- /.accordian-item -->
                    <div class="accrodion">
                        <div class="accrodion-title">
                            <h4>
                                <span class="accrodion-title__icon"></span><!-- /.accrodion-title__icon -->
                                What is the difference between upload and download speeds?
                            </h4>
                        </div><!-- /.accordian-title -->
                        <div class="accrodion-content">
                            <div class="inner">
                                <p>
                                    Bring to the table win-win survival strategies to ensure proactive domination. At
                                    the end of the day, going forward,
                                    a new normal that has evolved from generation X is on the
                                </p>
                            </div><!-- /.accordian-content -->
                        </div>
                    </div><!-- /.accordian-item -->
                    <div class="accrodion">
                        <div class="accrodion-title">
                            <h4>
                                <span class="accrodion-title__icon"></span><!-- /.accrodion-title__icon -->
                                What factors can affect broadband speed?
                            </h4>
                        </div><!-- /.accordian-title -->
                        <div class="accrodion-content">
                            <div class="inner">
                                <p>
                                    Bring to the table win-win survival strategies to ensure proactive domination. At
                                    the end of the day, going forward,
                                    a new normal that has evolved from generation X is on the
                                </p>
                            </div><!-- /.accordian-content -->
                        </div>
                    </div><!-- /.accordian-item -->
                </div>
            </div><!-- /.col-lg-6 -->
        </div><!-- /.row -->
    </div><!-- /.container -->
</section><!-- /.faq-one -->

<?php $__env->stopSection(); ?>
<?php $__env->startSection('scripts'); ?>
<script src="<?php echo e(asset('assets/admin/plugins/jquery-validation/jquery.validate.min.js')); ?>"></script>
<script src="<?php echo e(asset('assets/admin/plugins/jquery-validation/additional-methods.min.js')); ?>"></script>
<script src="<?php echo e(asset('assets/js/form-validation.js')); ?>"></script>
<script>
document.addEventListener('DOMContentLoaded', function() {
    const tabButtons = document.querySelectorAll('.tab-btn');
    const packageItems = document.querySelectorAll('.package-item');
    
    tabButtons.forEach(button => {
        button.addEventListener('click', function() {
            // Remove active class from all buttons
            tabButtons.forEach(btn => {
                btn.classList.remove('active-btn');
            });
            
            // Add active class to clicked button
            this.classList.add('active-btn');
            
            // Get the tab category to show
            const category = this.getAttribute('data-tab');
            
            // Show/hide packages based on category
            packageItems.forEach(item => {
                const itemCategory = item.getAttribute('data-category').trim();
                
                if (category === 'all') {
                    item.style.display = 'block';
                } else {
                    if (itemCategory === category) {
                        item.style.display = 'block';
                    } else {
                        item.style.display = 'none';
                    }
                }
                
                // Trigger wow.js animation again after display change
                if (item.style.display === 'block') {
                    item.classList.remove('animated');
                    item.classList.remove('fadeInUp');
                    void item.offsetWidth; // Trigger reflow
                    item.classList.add('animated');
                    item.classList.add('fadeInUp');
                }
            });
        });
    });
});
</script>
<script src="https://cdn.jsdelivr.net/npm/seedrandom@3.0.5/seedrandom.min.js"></script>
<script>
document.addEventListener('DOMContentLoaded', function () {
    const tabs = document.querySelectorAll('.tab-btn');
    const packageItems = document.querySelectorAll('.package-item');
    const todaysBestContainer = document.getElementById('todays-best-container');
    const weekendBestContainer = document.getElementById('weekend-best-container');
    const todaysBestSection = document.getElementById('todays-best');
    const weekendBestSection = document.getElementById('weekend-best');

    // Store all packages
    const allPackages = Array.from(packageItems).map(item => ({
        html: item.innerHTML,
        category: item.getAttribute('data-category'),
        element: item
    }));

    // Seeded shuffle for 24-hour consistency
    function getSeededRandomPackages(count, category = null) {
        const today = new Date().toISOString().slice(0, 10); // e.g. '2025-07-07'
        const rng = new Math.seedrandom(today + (category || 'all')); // seed based on date + category

        let filtered = allPackages;
        if (category) {
            filtered = allPackages.filter(pkg => pkg.category === category);
        }

        const shuffled = [...filtered].sort(() => rng() - 0.5);
        return shuffled.slice(0, count);
    }

    // Render packages to container
    function renderPackages(container, packages) {
        container.innerHTML = '';
        packages.forEach(pkg => {
            const div = document.createElement('div');
            div.className = 'col-lg-4 col-md-6 wow fadeInUp';
            div.innerHTML = `
                <div class="packages-two__card">
                    ${pkg.html}
                </div>
            `;
            container.appendChild(div);
        });
    }

    // Show all packages
    function showAllPackages() {
        packageItems.forEach(item => item.style.display = 'block');
        todaysBestSection.style.display = 'none';
        weekendBestSection.style.display = 'none';
    }

    // Show filtered packages by category
    function showFilteredPackages(category) {
        packageItems.forEach(item => {
            const match = item.getAttribute('data-category') === category;
            item.style.display = (match || category === 'all') ? 'block' : 'none';
        });
        todaysBestSection.style.display = 'none';
        weekendBestSection.style.display = 'none';
    }

    // Show daily special offers
    function showSpecialOffers() {
        packageItems.forEach(item => item.style.display = 'none');

        todaysBestSection.style.display = 'block';
        weekendBestSection.style.display = 'block';

        const todaysBest = getSeededRandomPackages(3);
        const weekendBest = getSeededRandomPackages(3);

        renderPackages(todaysBestContainer, todaysBest);
        renderPackages(weekendBestContainer, weekendBest);
    }

    // Tab click handler
    tabs.forEach(tab => {
        tab.addEventListener('click', function () {
            tabs.forEach(t => t.classList.remove('active-btn'));
            this.classList.add('active-btn');

            const tabId = this.getAttribute('data-tab');
            if (tabId === '1') {
                showSpecialOffers();
            } else {
                showFilteredPackages(tabId);
            }
        });
    });

    // Default view
    showAllPackages();
});
</script>


<?php $__env->stopSection(); ?>
<?php echo $__env->make('layouts.web.master', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH C:\xampp\htdocs\greetings_online\resources\views/fontend/packages/packages.blade.php ENDPATH**/ ?>