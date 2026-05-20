
<?php $__env->startSection('title', 'How to Pay | Dhaka Fiber Net Ltd.'); ?>

<?php $__env->startSection('style'); ?>
<style>
    :root {
        --bkash-color: #E21371;
        --nagad-color: #E05B1F;
        --rocket-color: #5D2D91;
        --online-color: #295CAB;
        --thm-black: #333;
        --primary-color: #8AB34E;
        --secondary-color: #3498db;
        --text-color: #34495e;
        --light-gray: #f8f9fa;
        --medium-gray: #e9ecef;
        --dark-gray: #495057;
    }

    /* Payment Methods Section */
    .payment-methods {
        padding: 2rem 0;
        background-color: #f9f9f9;
    }

    .section-title {
        margin-bottom: 3rem;
    }

    .section-title__title {
        font-size: 2.5rem;
        color: var(--thm-black);
        margin-bottom: 1rem;
        position: relative;
        display: inline-block;
    }

    .section-title__title::after {
        content: '';
        position: absolute;
        bottom: -10px;
        left: 50%;
        transform: translateX(-50%);
        width: 80px;
        height: 3px;
        background-color: var(--primary-color);
    }

    .section-title__text {
        font-size: 1.1rem;
        color: var(--dark-gray);
        max-width: 700px;
        margin: 0 auto;
    }

    /* Payment Cards */
    .payment-cards-wrapper {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
        gap: 2rem;
        margin: 3rem auto;
        max-width: 1200px;
    }

    .payment-card {
        background: #fff;
        border-radius: 16px;
        padding: 2rem;
        box-shadow: 0 8px 30px rgba(0, 0, 0, 0.08);
        transition: all 0.3s cubic-bezier(0.25, 0.8, 0.25, 1);
        text-align: center;
        border: none;
        position: relative;
        overflow: hidden;
        display: flex;
        flex-direction: column;
        align-items: center;
        height: 100%;
    }

    .payment-card::before {
        content: '';
        position: absolute;
        top: 0;
        left: 0;
        width: 100%;
        height: 4px;
        background: var(--primary-color);
        transform: scaleX(0);
        transform-origin: left;
        transition: transform 0.3s ease;
    }

    .payment-card:hover {
        transform: translateY(-8px);
        box-shadow: 0 15px 35px rgba(0, 0, 0, 0.12);
    }

    .payment-card:hover::before {
        transform: scaleX(1);
    }

    .payment-card img {
        height: 50px;
        width: auto;
        object-fit: contain;
        margin-bottom: 0.5rem;
        transition: transform 0.3s ease;
    }

    .payment-card:hover img {
        transform: scale(1.05);
    }

    .payment-card h5 {
        font-size: 1.5rem;
        color: var(--thm-black);
        margin-bottom: 1rem;
        font-weight: 600;
        position: relative;
        padding-bottom: 0.5rem;
    }

    .payment-card h5::after {
        content: '';
        position: absolute;
        bottom: 0;
        left: 50%;
        transform: translateX(-50%);
        width: 50px;
        height: 2px;
        background: var(--primary-color);
        opacity: 0.5;
    }

    .payment-card p {
        color: var(--dark-gray);
        font-size: 1.05rem;
        margin-bottom: 0.5rem;
        line-height: 1.2;
        flex-grow: 1;
    }

    .square-btn {
        align-items: center;
        justify-content: center;
        padding: 0.2rem 1rem;
        font-weight: 600;
        font-size: 1rem;
        text-transform: uppercase;
        border-radius: 8px;
        transition: all 0.3s ease;
        border: 2px solid transparent;
        cursor: pointer;
        min-width: 180px;
        position: relative;
        overflow: hidden;
    }

    .square-btn::after {
        content: '';
        position: absolute;
        top: 50%;
        left: 50%;
        width: 5px;
        height: 5px;
        background: rgba(255, 255, 255, 0.5);
        opacity: 0;
        border-radius: 100%;
        transform: scale(1, 1) translate(-50%);
        transform-origin: 50% 50%;
    }

    .square-btn:focus:not(:active)::after {
        animation: ripple 0.6s ease-out;
    }

    @keyframes ripple {
        0% {
            transform: scale(0, 0);
            opacity: 0.5;
        }
        100% {
            transform: scale(20, 20);
            opacity: 0;
        }
    }

    .bkash-btn {
        background-color: var(--bkash-color);
        color: #fff;
    }

    .care-btn {
        background-color: #08220E;
        color: #fff;
    }

    .bkash-btn:hover {
        background-color: transparent;
        color: var(--bkash-color);
        border-color: var(--bkash-color);
    }

    .care-btn:hover {
        background-color: transparent;
        color: #08220E;
        border-color: #08220E;
    }

    /* Login Form Styling */
    .login-form-container {
        width: 100%;
        display: none;
    }

    .login-form-container.active {
        display: block;
        animation: fadeIn 0.4s ease-out;
    }

    @keyframes fadeIn {
        from { opacity: 0; transform: translateY(10px); }
        to { opacity: 1; transform: translateY(0); }
    }

    .login-form-container h5 {
        font-size: 1.5rem;
        color: var(--thm-black);
        margin-bottom: 1.5rem;
        position: relative;
        padding-bottom: 0.5rem;
    }

    .login-form-container h5::after {
        content: '';
        position: absolute;
        bottom: 0;
        left: 50%;
        transform: translateX(-50%);
        width: 50px;
        height: 2px;
        background: var(--primary-color);
        opacity: 0.5;
    }

    .form-group {
        margin-bottom: 1.25rem;
        text-align: left;
    }

    .form-control {
        border-radius: 8px;
        padding: 0.75rem 1rem;
        border: 1px solid #ddd;
        transition: all 0.3s ease;
        width: 100%;
    }

    .form-control:focus {
        border-color: var(--primary-color);
        box-shadow: 0 0 0 0.2rem rgba(138, 179, 78, 0.25);
    }

    .btn-primary {
        background-color: var(--primary-color);
        border: none;
        padding: 0.75rem;
        font-weight: 600;
        transition: all 0.3s ease;
        color: white;
        width: 100%;
        border-radius: 8px;
    }

    .btn-primary:hover {
        background-color: #7aa347;
        transform: translateY(-2px);
    }

    .toggle-login-btn {
        background: none;
        border: none;
        color: var(--primary-color);
        text-decoration: underline;
        cursor: pointer;
        font-size: 0.9rem;
        margin-top: 1rem;
        transition: all 0.2s ease;
    }

    .toggle-login-btn:hover {
        color: #7aa347;
    }

    /* Payment Images Section */
    .payment-images-section {
        padding: 1rem 0;
        background-color: #fff;
    }
    
    .payment-image-container {
        text-align: center;
        margin-bottom: 2rem;
        display: none;
    }
    
    .payment-image-container.active {
        display: block;
        animation: fadeIn 0.5s ease-in-out;
    }
    
    .payment-image-title {
        font-size: 1.8rem;
        color: var(--thm-black);
        margin-bottom: 1.5rem;
        font-weight: 600;
    }
    
    .payment-image {
        max-width: 100%;
        border-radius: 8px;
        box-shadow: 0 5px 15px rgba(0,0,0,0.1);
        transition: transform 0.3s ease;
        margin-bottom: 1rem;
    }
    
    .payment-image:hover {
        transform: scale(1.02);
    }
    
    .payment-steps {
        text-align: left;
        max-width: 600px;
        margin: 2rem auto;
        padding: 0 1rem;
        background: var(--light-gray);
        padding: 1.5rem;
        border-radius: 8px;
    }
    
    .payment-steps ol {
        padding-left: 1.5rem;
    }
    
    .payment-steps li {
        margin-bottom: 0.8rem;
        line-height: 1.6;
    }

    /* Download App Section */
    .download-app {
        padding: 4rem 0;
        background-color: #f9f9f9;
    }

    .download-our-app {
        position: relative;
        overflow: hidden;
        background-color: var(--primary-color);
        border-radius: 12px;
        padding: 3rem 2rem;
        margin-top: 2rem;
        color: white;
        box-shadow: 0 10px 30px rgba(0,0,0,0.1);
    }

    .app-screenshot {
        max-height: 300px;
        width: auto;
        transition: transform 0.3s ease;
        filter: drop-shadow(0 10px 20px rgba(0,0,0,0.2));
    }

    @media (min-width: 992px) {
        .app-screenshot {
            position: relative;
            right: -50px;
        }
    }

    @media (max-width: 991.98px) {
        .app-screenshot {
            max-height: 250px;
            margin-top: 2rem;
        }
    }
    
    .download-our-app h3 {
        font-size: 1.8rem;
        font-weight: 600;
        margin-bottom: 1rem;
        line-height: 1.3;
    }

    .download-our-app p {
        font-size: 1.05rem;
        opacity: 0.9;
        margin-bottom: 1.5rem;
    }

    .download-btn {
        display: inline-flex;
        align-items: center;
        background: white;
        color: var(--primary-color);
        padding: 0.8rem 1.8rem;
        border-radius: 8px;
        font-weight: 600;
        text-decoration: none;
        transition: all 0.3s ease;
        box-shadow: 0 4px 10px rgba(0,0,0,0.1);
    }

    .download-btn:hover {
        transform: translateY(-3px);
        box-shadow: 0 8px 20px rgba(0,0,0,0.15);
    }

    .download-btn i {
        font-size: 1.2rem;
        margin-right: 0.75rem;
    }

    /* Responsive Adjustments */
    @media (max-width: 768px) {
        .page-header {
            padding: 80px 0;
        }
        
        .page-header__title {
            font-size: 2.2rem;
        }
        
        .section-title__title {
            font-size: 2rem;
        }
        
        .payment-cards-wrapper {
            grid-template-columns: 1fr;
            gap: 1.5rem;
        }
        
        .payment-card {
            padding: 1.5rem;
        }
        
        .payment-card img {
            height: 70px;
        }
    }
    .notification-container {
    position: relative;
    top: 5px;
    right: 5px;
    z-index: 1000;
}

.notification {
    padding: 0px 3px;
    margin-bottom: 10px;
    border-radius: 5px;
    display: flex;
    justify-content: space-between;
    align-items: center;
    min-width: 250px;
    box-shadow: 0 2px 10px rgba(0,0,0,0.1);
    animation: slideIn 0.3s ease-out;
}

.notification.error {
    background: #ffebee;
    color: #c62828;
    border-left: 4px solid #c62828;
}

</style>
<?php $__env->stopSection(); ?>

<?php $__env->startSection('content'); ?>
<!-- Page Header -->
<section class="page-header">
    <div class="page-header__bg" style="background-image: url(assets/images/backgrounds/page-header-bg-1.jpg);"></div>
    <div class="page-header__layer"></div>
    <div class="container">
        <h2 class="page-header__title">Payment Methods</h2>
        <ul class="ienet-breadcrumb list-unstyled">
            <li><a href="<?php echo e(url('/')); ?>">Home</a></li>
            <li><span>Payment Methods</span></li>
        </ul>
    </div>
</section>

<!-- Payment Methods -->
<section class="payment-methods">
    <div class="container">
        <div class="section-title text-center">
            <h2 class="section-title__title">Our Payment Methods</h2>
            
        </div>

        <div class="payment-cards-wrapper">
            <!-- WebCare Card -->
            <div class="payment-card">
                <div id="webcare-content">
                    <img src="https://dfninternet.com/assets/images/logo/DFN_Internet.png" alt="Webcare app">
                    <h5>DFNCare Portal</h5>
                    <p>Manage your account and make payments through our secure web portal</p>
                    
                    <?php if(Auth::check()): ?>
                        <a href="<?php echo e(url('/customer/view-internet-info')); ?>" class="square-btn care-btn">
                            Go to Portal <i class="fas fa-arrow-right ml-2"></i>
                        </a>
                    <?php else: ?>
                        <button class="square-btn care-btn toggle-login-btn" id="show-login-btn">
                            Login to Portal <i class="fas fa-sign-in-alt ml-2"></i>
                        </button>
                    <?php endif; ?>
                </div>
                
                <div class="login-form-container" id="login-form-container">
                                        <?php if(session('error') || session('success')): ?>
                        <div class="notification-container">
                            <?php if(session('error')): ?>
                                <div class="notification error">
                                    <span><?php echo e(session('error')); ?></span>
                                    <button class="close-btn">&times;</button>
                                </div>
                            <?php endif; ?>
                            
                        </div>
                    <?php endif; ?>
                    <form action="<?php echo e(route('user.erpLogin')); ?>" method="POST">
                        <?php echo csrf_field(); ?>
                        <div class="form-group">
                            <input type="text" class="form-control" id="username" name="user_name" placeholder="Username" required>
                        </div>
                        <div class="form-group">
                            <input type="password" class="form-control" id="password" name="password" placeholder="Password" required>
                        </div>
                        <button type="submit" class="btn btn-primary">
                            Login <i class="fas fa-sign-in-alt ml-2"></i>
                        </button>
                    </form>
                    <button class="toggle-login-btn" id="hide-login-btn">
                        <i class="fas fa-arrow-left"></i> Back to Portal Info
                    </button>
                </div>
            </div>
            
            <!-- SelfCare App Card -->
            <div class="payment-card">
                <img src="<?php echo e(asset('assets/images/DFN_Care.jpg')); ?>" alt="Selfcare app">
                <h5>DFNCare App</h5>
                <p>Pay your bill easily using our official mobile app </p>
                <a href="#payment-images" class="square-btn care-btn learn-more-btn" data-method="selfcare">
                    Learn More <i class="fas fa-info-circle ml-2"></i>
                </a>
            </div>
            
            <!-- bKash Card -->
            <div class="payment-card">
                <img src="https://dfninternet.com/assets/images/Bkash-Logo.png" alt="Bkash">
                <h5>bKash Payment</h5>
                <p>Fast and secure payments through bKash mobile app</p>
                <a href="#payment-images" class="square-btn bkash-btn learn-more-btn" data-method="bkash">
                    Learn More <i class="fas fa-info-circle ml-2"></i>
                </a>
            </div>
        </div>
    </div>
</section>

<!-- Payment Images Section -->
<section id="payment-images" class="payment-images-section">
    <div class="container">
        <!-- SelfCare Payment Image -->
        <div id="selfcare-payment" class="payment-image-container">
            <h2 class="payment-image-title">DFN SelfCare App Payment</h2>
            <img src="<?php echo e(asset('assets/images/billpay/selfcare_app_bkash/1.png')); ?>" alt="SelfCare Payment" class="payment-image">
            
        </div>
        
        <!-- bKash Payment Image -->
        <div id="bkash-payment" class="payment-image-container">
            <h2 class="payment-image-title">bKash Payment</h2>
            <img src="<?php echo e(asset('assets/images/billpay/bkash/bkash_1.png')); ?>" alt="bKash Payment" class="payment-image">

        </div>
    </div>
</section>

<!-- Download App -->
<section class="download-app">
    <div class="container">
        <div class="download-our-app">
            <div class="row align-items-center position-relative">
                <div class="col-lg-6 text-center text-lg-start">
                    <h3 class="text-white" >Our Mobile App</h3>
                    <p>Manage your account and payments more easily with our dedicated app. Get instant notifications and quick access to all services.</p>
                    <a href="https://play.google.com/store/apps/details?id=com.dfninternet.dfncare&hl=en" target="_blank" class="download-btn text-black">
                        <i class="fab fa-android"></i> Download Now
                    </a>
                </div>
                <div class="col-lg-6 text-center">
                    <img src="<?php echo e(asset('assets/images/selfcare_app.png')); ?>" alt="Mobile App" class="app-screenshot img-fluid">
                </div>
            </div>
        </div>
    </div>
</section>
<?php $__env->stopSection(); ?>

<?php $__env->startSection('scripts'); ?>
<script>
document.addEventListener('DOMContentLoaded', function() {
    // Payment method learn more buttons
    const learnMoreBtns = document.querySelectorAll('.learn-more-btn');
    const paymentImagesSection = document.getElementById('payment-images');
    const selfcarePayment = document.getElementById('selfcare-payment');
    const bkashPayment = document.getElementById('bkash-payment');
    
    // Login form toggle elements
    const showLoginBtn = document.getElementById('show-login-btn');
    const hideLoginBtn = document.getElementById('hide-login-btn');
    const loginFormContainer = document.getElementById('login-form-container');
    
    // Hide all payment images initially
    selfcarePayment.classList.remove('active');
    bkashPayment.classList.remove('active');
    
    // Smooth scroll to payment images section and show relevant image
    learnMoreBtns.forEach(btn => {
        btn.addEventListener('click', function(e) {
            e.preventDefault();
            const method = this.getAttribute('data-method');
            
            // Hide all payment images first
            selfcarePayment.classList.remove('active');
            bkashPayment.classList.remove('active');
            
            // Show the selected payment image
            if (method === 'selfcare') {
                selfcarePayment.classList.add('active');
            } else if (method === 'bkash') {
                bkashPayment.classList.add('active');
            }
            
            // Scroll to payment images section
            setTimeout(() => {
                paymentImagesSection.scrollIntoView({ behavior: 'smooth' });
            }, 100);
        });
    });
    
    // Toggle login form visibility
    if (showLoginBtn && hideLoginBtn && loginFormContainer) {
        showLoginBtn.addEventListener('click', function() {
            loginFormContainer.classList.add('active');
            showLoginBtn.style.display = 'none';
        });
        
        hideLoginBtn.addEventListener('click', function() {
            loginFormContainer.classList.remove('active');
            showLoginBtn.style.display = 'inline-flex';
        });
    }
});
document.addEventListener('DOMContentLoaded', function() {
    // Login form toggle elements
    const showLoginBtn = document.getElementById('show-login-btn');
    const hideLoginBtn = document.getElementById('hide-login-btn');
    const loginFormContainer = document.getElementById('login-form-container');
    const webcareContent = document.getElementById('webcare-content');
    
    // Toggle login form visibility
    if (showLoginBtn && hideLoginBtn && loginFormContainer && webcareContent) {
        showLoginBtn.addEventListener('click', function() {
            loginFormContainer.classList.add('active');
            webcareContent.style.display = 'none';
        });
        
        hideLoginBtn.addEventListener('click', function() {
            loginFormContainer.classList.remove('active');
            webcareContent.style.display = 'block';
        });
    }
    
    // Rest of your existing JavaScript...
});
</script>
<script>
    $(document).ready(function() {
        $('#selfcate-login').on('submit', function () {
            $('#signInBtn').prop('disabled', true).find('span').text('Processing...');
        });

        $('.login-page__form-input-box__icon .toggle-password').click(function() {
            var passwordInput = $('#password');
            var icon = $(this);

            if (passwordInput.attr('type') === 'password') {
                passwordInput.attr('type', 'text');
                icon.removeClass('fa-eye').addClass('fa-eye-slash');
            } else {
                passwordInput.attr('type', 'password');
                icon.removeClass('fa-eye-slash').addClass('fa-eye');
            }
        });
    });
</script>
<script>
    document.addEventListener('DOMContentLoaded', function() {
        const notifications = document.querySelectorAll('.notification');
        const closeButtons = document.querySelectorAll('.close-btn');
        
        // Auto-hide after 3 seconds
        notifications.forEach(notification => {
            setTimeout(() => {
                notification.style.animation = 'fadeOut 0.5s ease-out';
                setTimeout(() => notification.remove(), 300);
            }, 6000);
        });
        
        // Close button functionality
        closeButtons.forEach(button => {
            button.addEventListener('click', function() {
                const notification = this.parentElement;
                notification.style.animation = 'fadeOut 0.5s ease-out';
                setTimeout(() => notification.remove(), 300);
            });
        });
    });
</script>
<?php $__env->stopSection(); ?>
<?php echo $__env->make('layouts.web.master', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH C:\xampp\htdocs\greetings_online\resources\views/fontend/paybill.blade.php ENDPATH**/ ?>