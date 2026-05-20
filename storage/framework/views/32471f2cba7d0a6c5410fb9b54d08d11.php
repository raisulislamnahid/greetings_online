<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8" />
    <meta name='robots' content='index,follow'>
    <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=no">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="<?php echo e(csrf_token()); ?>">
    <link rel="canonical" href="<?php echo e(url()->current()); ?>" />

    <!-- favicons Icons -->
    <link rel="icon" type="image/png" sizes="32x32" href="<?php echo e(asset('assets/images/favicons/1737457612.png')); ?>" />
    <title>
        <?php echo $__env->yieldContent('title'); ?> | <?php echo e(config('app.name')); ?>

    </title>
    <?php echo $__env->yieldContent('metatag'); ?>

<!-- Google tag (gtag.js) -->
<script async src="https://www.googletagmanager.com/gtag/js?id=G-LW47K8C6X7"></script>
<script>
  window.dataLayer = window.dataLayer || [];
  function gtag(){dataLayer.push(arguments);}
  gtag('js', new Date());

  gtag('config', 'G-LW47K8C6X7');
</script>
<script src="https://analytics.ahrefs.com/analytics.js" data-key="zoJvct4Zi0Jpq56zmzRSww" async></script>
<script>
  var ahrefs_analytics_script = document.createElement('script');
  ahrefs_analytics_script.async = true;
  ahrefs_analytics_script.src = 'https://analytics.ahrefs.com/analytics.js';
  ahrefs_analytics_script.setAttribute('data-key', 'zoJvct4Zi0Jpq56zmzRSww');
  document.getElementsByTagName('head')[0].appendChild(ahrefs_analytics_script);
</script>
<!-- Google tag (gtag.js) -->
<script async src="https://www.googletagmanager.com/gtag/js?id=G-LW47K8C6X7"></script>
<script>
  window.dataLayer = window.dataLayer || [];
  function gtag(){dataLayer.push(arguments);}
  gtag('js', new Date());

  gtag('config', 'G-LW47K8C6X7');
</script>
<!-- Google Tag Manager -->
<script>(function(w,d,s,l,i){w[l]=w[l]||[];w[l].push({'gtm.start':
new Date().getTime(),event:'gtm.js'});var f=d.getElementsByTagName(s)[0],
j=d.createElement(s),dl=l!='dataLayer'?'&l='+l:'';j.async=true;j.src=
'https://www.googletagmanager.com/gtm.js?id='+i+dl;f.parentNode.insertBefore(j,f);
})(window,document,'script','dataLayer','GTM-WV24247G');</script>
<!-- End Google Tag Manager -->
    <!-- fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com/">
    <link rel="preconnect" href="https://fonts.gstatic.com/" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@100..900&amp;display=swap" rel="stylesheet">
    
    <link rel="stylesheet" href="<?php echo e(asset('assets/css/master.css')); ?>" />
    <link rel="stylesheet" href="<?php echo e(asset('assets/css/custom.css')); ?>" />
    <?php echo $__env->yieldContent('style'); ?>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.7.0/jquery.min.js" ></script>
    
</script>
<!-- Meta Pixel Code -->
<script>
!function(f,b,e,v,n,t,s)
{if(f.fbq)return;n=f.fbq=function(){n.callMethod?
n.callMethod.apply(n,arguments):n.queue.push(arguments)};
if(!f._fbq)f._fbq=n;n.push=n;n.loaded=!0;n.version='2.0';
n.queue=[];t=b.createElement(e);t.async=!0;
t.src=v;s=b.getElementsByTagName(e)[0];
s.parentNode.insertBefore(t,s)}(window, document,'script',
'https://connect.facebook.net/en_US/fbevents.js');

fbq('init', '1819598295394809');
fbq('track', 'PageView');
</script>

<noscript>
<img height="1" width="1" style="display:none"
src="https://www.facebook.com/tr?id=1819598295394809&ev=PageView&noscript=1"/>
</noscript>
<!-- End Meta Pixel Code -->
</head>

<body class="custom-cursor">
    <?php echo Toastr::message(); ?>

    <?php echo $__env->make('sweetalert::alert', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>  
    <!-- Google Tag Manager (noscript) -->
<noscript><iframe src="https://www.googletagmanager.com/ns.html?id=GTM-WV24247G"
height="0" width="0" style="display:none;visibility:hidden"></iframe></noscript>
<!-- End Google Tag Manager (noscript) -->
    
<!--
    <div class="preloader">
        <div class="preloader__image" style="background-image: url('<?php echo e(asset('assets/images/logo/566323 (1).png')); ?>');"></div>
    </div>
     /.preloader -->
    <div class="page-wrapper">

<!-- /.main-header -->
<?php echo $__env->make('layouts.web.header', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
<!-- /.main-header -->

<?php echo $__env->yieldContent('content'); ?>

<!-- /.main-footer -->
<?php echo $__env->make('layouts.web.footer', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
<!-- /.main-footer -->

    </div><!-- /.page-wrapper -->

    <?php echo $__env->make('layouts.web.mobilenav', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>


    
    <a href="#" data-target="html" class="scroll-to-target scroll-to-top">
        <span class="scroll-to-top__text">back top</span>
        <span class="scroll-to-top__wrapper"><span class="scroll-to-top__inner"></span></span>
    </a>


    <script src="<?php echo e(asset('assets/vendors/jquery/jquery-3.7.0.min.js')); ?>"></script>
    <script src="<?php echo e(asset('assets/vendors/bootstrap/js/bootstrap.bundle.min.js')); ?>"></script>
    <script src="<?php echo e(asset('assets/vendors/bootstrap-select/bootstrap-select.min.js')); ?>"></script>
    <script src="<?php echo e(asset('assets/vendors/jarallax/jarallax.min.js')); ?>"></script>
    <script src="<?php echo e(asset('assets/vendors/jquery-ui/jquery-ui.js')); ?>"></script>
    <script src="<?php echo e(asset('assets/vendors/jquery-ajaxchimp/jquery.ajaxchimp.min.js')); ?>"></script>
    <script src="<?php echo e(asset('assets/vendors/jquery-appear/jquery.appear.min.js')); ?>"></script>
    <script src="<?php echo e(asset('assets/vendors/jquery-circle-progress/jquery.circle-progress.min.js')); ?>"></script>
    <script src="<?php echo e(asset('assets/vendors/jquery-magnific-popup/jquery.magnific-popup.min.js')); ?>"></script>
    <script src="<?php echo e(asset('assets/vendors/jquery-validate/jquery.validate.min.js')); ?>"></script>
    <?php echo $__env->yieldContent('scripts'); ?>
    <script src="<?php echo e(asset('assets/vendors/nouislider/nouislider.min.js')); ?>"></script>
    <script src="<?php echo e(asset('assets/vendors/tiny-slider/tiny-slider.js')); ?>"></script>
    <script src="<?php echo e(asset('assets/vendors/wnumb/wNumb.min.js')); ?>"></script>
    <script src="<?php echo e(asset('assets/vendors/owl-carousel/js/owl.carousel.min.js')); ?>"></script>
    <script src="<?php echo e(asset('assets/vendors/wow/wow.js')); ?>"></script>
    <script src="<?php echo e(asset('assets/vendors/imagesloaded/imagesloaded.min.js')); ?>"></script>
    <script src="<?php echo e(asset('assets/vendors/isotope/isotope.js')); ?>"></script>
    <script src="<?php echo e(asset('assets/vendors/slick/slick.min.js')); ?>"></script>
    <script src="<?php echo e(asset('assets/vendors/countdown/countdown.min.js')); ?>"></script>
    <script src="<?php echo e(asset('assets/vendors/jquery-circleType/jquery.circleType.js')); ?>"></script>
    <script src="<?php echo e(asset('assets/vendors/jquery-lettering/jquery.lettering.min.js')); ?>"></script>

    <script>
        document.addEventListener('DOMContentLoaded', function() {
    const accountToggle = document.getElementById('accountToggle');
    const accountPopup = document.getElementById('accountPopup');
    const closePopup = document.querySelector('.close-popup');
    
    const overlay = document.createElement('div');
    overlay.className = 'popup-overlay';
    document.body.appendChild(overlay);
    
    accountToggle.addEventListener('click', function() {
        accountPopup.classList.add('active');
        overlay.classList.add('active');
        document.body.style.overflow = 'hidden';
    });
    
    function closeAccountPopup() {
        accountPopup.classList.remove('active');
        overlay.classList.remove('active');
        document.body.style.overflow = '';
    }
    
    closePopup.addEventListener('click', closeAccountPopup);
    overlay.addEventListener('click', closeAccountPopup);
    
    const switchButtons = document.querySelectorAll('.btn-switch');
    switchButtons.forEach(button => {
        button.addEventListener('click', function() {
            const accountItem = this.closest('.account-item');
            const accountName = accountItem.querySelector('h6').textContent;
            
            document.querySelector('.account-name').textContent = accountName;
            
            
        });
    });

    document.addEventListener('keydown', function(e) {
        if (e.key === 'Escape') {
            closeAccountPopup();
        }
    });
});
        </script>

    <script src="<?php echo e(asset('assets/js/main.js')); ?>"></script>
    



</body>
</html><?php /**PATH C:\xampp\htdocs\greetings_online\resources\views/layouts/web/master.blade.php ENDPATH**/ ?>