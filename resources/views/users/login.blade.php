@extends('layouts.web.master')
@section('title' , 'Customer Login')
@section('content')

<section class="page-header">
    <div class="page-header__bg"></div>
    <div class="page-header__layer"></div>
    <!-- /.page-header__bg -->
    <div class="container">
        <h2 class="page-header__title bw-split-in-left">Log In</h2><!-- /.page-title -->
        <ul class="ienet-breadcrumb list-unstyled">
            <li><a href="{{ url('/') }}">Home</a></li>
            <li><span>Login</span></li>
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
                        <img src="{{ asset('assets/images/resources/about-2-1.jpg') }}" alt="Dhaka Fiber Net">
                    </div>
                    <!--<div class="login-page__image__two">-->
                    <!--    <img src="{{ asset('assets/images/resources/about-2-2.jpg') }}" alt="ienet">-->
                    <!--</div>-->
                </div><!-- login-form -->
            </div>
            <div class="col-lg-6 wow fadeInUp animated" data-wow-delay="300ms">
                <div class="login-page__wrap">
                    <h3 class="login-page__wrap__title">Nice to see you!</h3>
                    <form class="login-page__form" action="{{ route('user.sendotp') }}" id="phone-login" method="POST" autocomplete="off" >@csrf
                        <div class="login-page__form-input-box">
                            <label style="margin:0 0 7px 5px" for="phone">Your Mobile Number</label>
                            <input type="text" name="phone" id="phone" placeholder="Enter your mobile number *">
                        </div>
                        <!--<div class="login-page__form-check-wrapper">-->
                        <!--    <div class="login-page__checked-box">-->
                        <!--        <input type="checkbox" name="save-data" id="save-data">-->
                        <!--        <label for="save-data"><span></span>Remember Me?</label>-->
                        <!--    </div>-->
                        <!--</div>-->
                        <div class="login-page__form-btn-box">
                            <button type="submit" class="ienet-btn" id="sendOtpBtn"> 
                                <span>Send OTP</span>
                            </button>
                            <div class="login-page__form-btn-box__border"></div>
                            <p class="login-page__form-btn-box__register-text">Want to login at selfcare panel? <a href="{{ route('user.selfcare') }}">Selfcare Login</a></p>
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
    $(document).ready(function() {
        $('#phone-login').on('submit', function () {
            $('#sendOtpBtn').prop('disabled', true).find('span').text('Processing...');
        });
    });
@endsection