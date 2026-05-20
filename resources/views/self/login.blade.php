@extends('layouts.web.master')
@section('content')
<section class="contact-main-area fix section-padding">
    <div class="container">
        <div class="contact-main-wrapper">
            <div class="row g-4">
                <div class="col-lg-6" style="background-image: url('assets/images/563232.avif');  background-repeat: no-repeat;
  background-size: contain;">

                </div>
                <div class="col-lg-6 mt-5 mt-lg-0">
                    <div class="contact-form-items" style="background-color= var(--bg3)" >
                        <div class="contact-title">
                            <h3 class="wow fadeInUp" data-wow-delay=".3s">Sign in your DFN Panel</h3>
                            
                        </div>
                        <form action="{{ route('contact.sendmessage') }}" id="contact-form" method="POST" novalidate="novalidate">@csrf
                            <div class="row g-4">
                                <div class="col-lg-12 wow fadeInUp" data-wow-delay=".5s">
                                    <div class="form-clt">
                                        <input type="text" name="email" id="email" placeholder="Customer ID *">
                                        <div class="icon">
                                            <i class="fal fa-user"></i>
                                        </div>
                                    </div>
                                </div>                                        
                                <div class="col-lg-12 wow fadeInUp" data-wow-delay=".5s">
                                    <div class="form-clt">
                                        <input type="text" name="phone" id="phone" placeholder="Phone Number *">
                                        <div class="icon">
                                            <i class="fal fa-lock"></i>
                                        </div>
                                    </div>
                                </div>

                                <div class="col-lg-6 wow fadeInUp" data-wow-delay=".8s">
                                    <button type="submit" class="theme-btn">
                                        <span><i class="fal fa-paper-plane"></i>Login</span>
                                    </button>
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