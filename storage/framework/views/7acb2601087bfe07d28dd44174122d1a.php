<?php
    $pages = App\Models\Page::get();
?>
<footer class="main-footer background-black ">
    <div class="main-footer__bg background-black" style="background-image: url('<?php echo e(asset('assets/images/shapes/footer-bg-1-1.webp')); ?>');"></div>

    <div class="container pt-5 mt-5">
        <div class="row">
            <div class="col-md-6 col-xl-3">
                <div class="footer-widget footer-widget--about">
                    <h2 class="footer-widget__title">About Us</h2><!-- /.footer-widget__title -->
                    <p class="footer-widget__text">
                        We believe it has the power to do amazing things. 
                    </p>
                    <div class="single-footer-widget">
                        <!--<div class="widget-head">-->
                        <!--    <h5>Install app</h5>-->
                        <!--</div>-->
                                                <div class="main-footer__middle__call__title">Trade License</div>
                        <div class="footer-apps-items">
                            <p class="footer-widget__text">TRAD/DNCC/009696/2022</p>

                        </div>
                        
                        <div class="main-footer__middle__call__title">Install app</div>
                        <div class="footer-apps-items">
                            <div class="apps-image d-flex align-items-center">
                                <a href="#" target="_blank" ><img src="<?php echo e(asset('assets/img/app-store.png')); ?>" alt="store-img"></a>
                                <a href="" target="_blank" title="Download Selfcare App" ><img src="<?php echo e(asset('assets/img/google-play.png')); ?>" alt="store-img"></a>
                            </div>

                        </div>

                    </div>
                </div>
            </div><!-- /.col-md-6 -->
    
            <div class="col-sm-6 col-md-6 col-xl-3">
                <div class="footer-widget footer-widget--links">
                    <h2 class="footer-widget__title"><?php echo e(__('footer.services')); ?></h2><!-- /.footer-widget__title -->
                    <ul class="list-unstyled footer-widget__links">
                        <li>
                            <a href="<?php echo e(url('/service/domain-registration')); ?>"> 
                                Domain 
                            </a>
                        </li>
                        <li>
                            <a href="<?php echo e(url('/service/web-hosting')); ?>">
                                Web Hosting
                            </a>
                        </li>
                        <li>
                            <a href="<?php echo e(url('/service/website-design-development')); ?>">
                                Web Dev
                            </a>
                        </li>

                        <li>
                            <a href="<?php echo e(url('/service/ip-telephony-voice-communication-solutions')); ?>">
                                IP Telephony
                            </a>
                        </li>
                                                
                        <li>
                            <a href="<?php echo e(url('/products')); ?>">
                                <?php echo e(__('footer.shop')); ?>

                            </a>
                        </li>
                    </ul><!-- /.list-unstyled footer-widget__links -->
                </div><!-- /.footer-widget -->
            </div><!-- /.col-md-6 -->
    
            <!-- Use this column for mobile view -->
            <div class="col-sm-6 col-md-6 col-xl-3">
                <div class="footer-widget footer-widget--links">
                    <h2 class="footer-widget__title"><?php echo e(__('footer.quick_links')); ?></h2><!-- /.footer-widget__title -->
                    <ul class="list-unstyled footer-widget__links">
                        <li>
                            <a href="<?php echo e(url('/about')); ?>">
                                <?php echo e(__('footer.aboutus')); ?>

                            </a>
                        </li>
                        <li>
                            <a href="<?php echo e(route('faqlist')); ?>">
                                <?php echo e(__('footer.faq')); ?>

                            </a>
                        </li>
                        <li>
                            <a href="<?php echo e(route('contact.office')); ?>">
                                <?php echo e(__('footer.contact')); ?>

                            </a>
                        </li>
                        <li>
                            <a href="<?php echo e(url('/career')); ?>">
                                <?php echo e(__('footer.career')); ?>

                            </a>
                        </li>
                        <li>
                            <a href="<?php echo e(url('/blogs')); ?>">
                                <?php echo e(__('footer.blogs')); ?>

                            </a>
                        </li>
                    </ul><!-- /.list-unstyled footer-widget__links -->
                </div><!-- /.footer-widget -->
            </div><!-- /.col-md-6 -->
    
            <div class="col-md-6 col-xl-3">
                <div class="footer-widget footer-widget--gallery">
                    <h2 class="footer-widget__title">Address</h2><!-- /.footer-widget__title -->
                    <div class="main-footer__middle__call__title" style="margin-bottom: 0px!important;font-size:16px;" >76, Shohid Buddhijibi Munir Chowdhury Shorak, Cental Road, Dhada-1205</div>
                </div>
                <div class="footer-widget footer-widget--gallery">
                    <h2 class="footer-widget__title">Payment Methods</h2><!-- /.footer-widget__title -->
                    <div class="footer-widget__gallery" style="margin-bottom: 5px;">
                        <a href="#" class="footer-widget__gallery__link">
                            <img src="<?php echo e(asset('assets/images/payment2.png')); ?> " alt="Dhaka Fiber Net Ltd. Payment Methods">
                        </a><!-- /.footer-widget__gallery__link -->

                    </div><!-- /.footer-widget__gallery -->
                </div>
                
            </div><!-- /.col-md-6 -->
        </div><!-- /.row -->
    </div><!-- /.container -->
    
    <div class="main-footer__bottom">
        <div class="container">
            <div class="row">
                <div class="col-sm-12 col-md-6 col-xl-6">
                    <div class="main-footer__bottom__inner">
                        <p class="main-footer__copyright" style="color: #ffffff!important" >
                            <a href="<?php echo e(url('/')); ?>" style="color: #ffffff!important" >Greetings Online. </a> © <script>document.write(new Date().getFullYear())</script> . All Rights Reserved.
                        </p>
                    </div><!-- /.main-footer__inner -->
                </div>
                <div class="col-sm-12 col-md-6 col-xl-6">
                    <div class="main-footer__bottom__inner">

                        <ul style="list-style: none; padding: 0; margin: 0; display: flex; justify-content: center; gap: 20px;">
                          <?php $__currentLoopData = $pages; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $page): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>  
                            <li><a href="<?php echo e(route('page.index',$page->slug)); ?>" style="text-decoration: none; color: #ffffff; font-size: 16px;"><?php echo e($page->title); ?></a></li>
                          <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                        </ul>
                    </div>
                </div>
                
            </div>

        </div><!-- /.container -->
    </div><!-- /.main-footer__bottom -->
</footer><?php /**PATH C:\xampp\htdocs\greetings_online\resources\views/layouts/web/footer.blade.php ENDPATH**/ ?>