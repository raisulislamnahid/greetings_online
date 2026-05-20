@extends('layouts.web.master')
@section('style')
<style>
.notification-container {
    position: relative;
    top: 5px;
    right: 5px;
    z-index: 1000;
}

.notification {
    padding: 5px 10px;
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


.close-btn {
    background: transparent;
    border: none;
    font-size: 20px;
    cursor: pointer;
    margin-left: 15px;
    color: inherit;
}


</style>
@endsection
@section('title' , 'DFN Care Login')
@section('content')

<section class="page-header">
    <div class="page-header__bg"></div>
    <div class="page-header__layer"></div>
    <!-- /.page-header__bg -->
    <div class="container">
        <h2 class="page-header__title bw-split-in-left">DFN ERP Login</h2><!-- /.page-title -->
        <ul class="ienet-breadcrumb list-unstyled">
            <li><a href="{{ url('/') }}">Home</a></li>
            <li><span>DFN Care Login</span></li>
        </ul><!-- /.thm-breadcrumb list-unstyled -->
    </div><!-- /.container -->
</section><!-- /.page-header -->
<!-- Login Start -->
<section class="login-page">
    <div class="container">
        <div class="row">
            <div class="col-lg-6 wow wow fadeInLeft" data-wow-delay="100ms">
                <div class="login-page__image">
                    <div class="login-page__image__one">
                        <img src="{{ asset('assets/images/resources/about-2-1.jpg') }}" alt="Dhaka Fiber net ltd">
                    </div>
                    <!-- <div class="login-page__image__two">
                        <img src="{{ asset('assets/images/resources/about-2-2.jpg') }}" alt="Dhaka Fiber net ltd">
                    </div> -->
                </div><!-- login-form -->
            </div>
            <div class="col-lg-6 wow fadeInUp animated" data-wow-delay="300ms">
                <div class="login-page__wrap">
                    <h3 class="login-page__wrap__title">Login here with your Dhaka Fiber Net's Ltd login ID.</h3>
                    @if(session('error') || session('success'))
                        <div class="notification-container">
                            @if(session('error'))
                                <div class="notification error">
                                    <span>{{ session('error') }}</span>
                                    <button class="close-btn">&times;</button>
                                </div>
                            @endif
                            
                        </div>
                    @endif

                    <form class="login-page__form" action="{{ route('user.erpLogin') }}" id="selfcate-login" method="POST" autocomplete="off" >
                        @csrf
                        <div class="login-page__form-input-box">
                            <label for="user_name">Username <span style="color: red">*</span> </label>
                            <input type="text" id="user_name" name="user_name" placeholder="Username *">
                        </div>
                        <div class="login-page__form-input-box">
                            <label for="password">Password <span style="color: red">*</span></label>
                            <input type="password" id="password" name="password" placeholder="Enter password">
                            <span class="login-page__form-input-box__icon"><i class="fas fa-eye toggle-password"></i></span>
                        </div>
                        <div class="login-page__form-check-wrapper">
                            <div class="login-page__checked-box">
                                <input type="checkbox" >
                                <label for="save-data"><span></span>Remember Me?</label>
                            </div>
                            <!--<div class="login-page__form-forgot-password">-->
                            <!--    <a href="login.html">Forgot your Passowrd?</a>-->
                            <!--</div>-->
                        </div>
                        <div class="login-page__form-btn-box">
                            <button type="submit" class="ienet-btn" id="signInBtn1">
                                <span>Sign In</span>
                            </button>
                            {{-- <input type="submit" value="Sign In" class="ienet-btn"> --}}
                            <div class="login-page__form-btn-box__border"></div>
                            <p class="login-page__form-btn-box__register-text">Login using phone number? <a href="{{ route('user.login') }}">Login</a></p>
                        </div>
                    </form>
                </div><!-- register-form -->
            </div>
        </div>
    </div>
</section>
<!-- Login End -->

@endsection
@section('scripts')
<script src="{{ asset('assets/admin/plugins/jquery-validation/jquery.validate.min.js') }}"></script>
<script src="{{ asset('assets/admin/plugins/jquery-validation/additional-methods.min.js') }}"></script>
<script src="{{ asset('assets/js/form-validation.js') }}"></script>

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
@endsection