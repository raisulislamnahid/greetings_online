<div class="mobile-nav__wrapper">
    <div class="mobile-nav__overlay mobile-nav__toggler"></div>
    <!-- /.mobile-nav__overlay -->
    <div class="mobile-nav__content">
        <span class="mobile-nav__close mobile-nav__toggler"><i class="fa fa-times"></i></span>

        <div class="logo-box">
            <a href="<?php echo e(url('/')); ?>" aria-label="logo image"><img src="https://dfninternet.com/assets/images/logo/566323%20(1).png" width="90" alt="Dhaka fiber net" /></a>
        </div>
        <!-- /.logo-box -->
        <div class="mobile-nav__container"></div>
        <!-- /.mobile-nav__container -->

        <ul class="mobile-nav__contact list-unstyled">
            <?php if(Auth::check()): ?>
            <?php if(!empty(Auth::user()->picture)): ?>
            <li>
                <a href="<?php echo e(route('user.dashboard')); ?>" ><img src="<?php echo e(asset('assets/images/user/' . Auth::user()->picture)); ?>" alt="Profile Picture" style="height:30px; width:30px; border-radius:50%;"> &nbsp; <?php echo e(Auth::user()->name); ?> </a>  
            </li>    


            <?php elseif(!empty(Auth::user()->name)): ?>
            <li>
                <a href="<?php echo e(route('user.dashboard')); ?>" ><?php echo Avatar::create(Auth::user()->name)->setDimension(30, 30)->setFontSize(16)->toSvg(); ?> &nbsp; <?php echo e(Auth::user()->name); ?></a>
            </li>
                
            <?php elseif(!empty(Auth::user()->phone)): ?>  
            <li>
                <a href="<?php echo e(route('user.dashboard')); ?>" ><?php echo Avatar::create(Auth::user()->phone)->setDimension(30, 30)->setFontSize(16)->toSvg(); ?> &nbsp; <?php echo e(Auth::user()->name); ?></a>
            </li>
                
            <?php endif; ?>
            <?php else: ?>
            <li>
                <i class="fas fa-user"></i>
                <a href="<?php echo e(route('user.selfcare')); ?>">Self Care</a>
            </li> 
            

            <?php endif; ?>


            <li>
                <i class="fa fa-envelope"></i>
                <a href="mailto:support@dfnbd.net">support@dfnbd.net</a>
            </li>
            <li>
                <i class="fa fa-phone-alt"></i>
                <a href="tel:09611688988">09611688988</a>
            </li>
        </ul><!-- /.mobile-nav__contact -->
        <div class="mobile-nav__social">

            <a href="https://facebook.com/dfnbdltd">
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
        </div><!-- /.mobile-nav__social -->
    </div>
    <!-- /.mobile-nav__content -->
</div>
<!-- /.mobile-nav__wrapper --><?php /**PATH C:\xampp\htdocs\greetings_online\resources\views/layouts/web/mobilenav.blade.php ENDPATH**/ ?>