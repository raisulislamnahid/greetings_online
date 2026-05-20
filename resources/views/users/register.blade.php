@extends('layouts.web.master')
@section('title' , 'Customer Register')
@section('content')
<section class="contact-main-area fix section-padding">
    <div class="container">
        <div class="contact-main-wrapper">
            <div class="row g-4 d-flex justify-content-center">

                <div class="col-lg-6 mt-5 mt-lg-0 ">
                    <div class="contact-form-items" style="background-color= var(--bg3)" >
                        <div class="contact-title">
                            <h3 class="wow fadeInUp" data-wow-delay=".3s">Create an Account</h3>
                            
                        </div>
                        <form action="{{ route('user.registation') }}" id="contact-form" method="POST" autocomplete="off"  novalidate="novalidate">@csrf
                            <div class="row g-4">

                                <div class="col-lg-12 wow fadeInUp" data-wow-delay=".5s">
                                    <div class="form-clt">
                                        <input type="text" name="name" id="name" placeholder="Your Full Name *">
                                        <div class="icon">
                                            <i class="fal fa-user"></i>
                                        </div>
                                    </div>
                                </div>                                 
                                <div class="col-lg-12 wow fadeInUp" data-wow-delay=".5s">
                                    <div class="form-clt">
                                        <input type="text" name="phone" id="phone" placeholder="Phone Number *">
                                        <div class="icon">
                                            <i class="fal fa-phone"></i>
                                        </div>
                                    </div>
                                </div>                                        
                                <div class="col-lg-12 wow fadeInUp" data-wow-delay=".5s">
                                    <div class="form-clt">
                                        <input type="password" name="password" id="password" placeholder="Password  *">
                                        <div class="icon">
                                            <i class="fal fa-lock"></i>
                                        </div>
                                    </div>
                                </div>


                                <div class="col-lg-6 wow fadeInUp" data-wow-delay=".8s" >
                                    <button type="submit" class="theme-btn" >
                                        <span><i class="fal fa-lock"></i>Register</span>
                                    </button>
                                </div>
                                
                                <div class="col-lg-12 wow fadeInUp" data-wow-delay=".8s">
                                    <span>If you have account <a href="{{ route('user.login') }}">Login Here</a> </span>
                                </div>
                                
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
@endsection

