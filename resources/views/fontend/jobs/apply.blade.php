@extends('layouts.web.master')
@section('title','Apply this job' )
@section('metatag')
<meta name="title" content="Corporate Internet Packages | Dhaka Fiber Net Ltd.">
<meta name="description" content="Dhaka Fiber Net Ltd: Reliable, high-speed fiber-optic internet in Dhaka. Affordable plans, seamless connectivity, and 24/7 support for homes and businesses">
<meta name="keywords" content="Dhaka Fiber Net Ltd,Best ISP in Dhaka, High-speed internet provider Dhaka, Unlimited fiber internet plans, Affordable home internet Dhaka, Reliable business internet service, Fast broadband in Dhaka, Dhaka internet deals 2024, Fiber-optic internet provider, 24/7 internet support Dhaka, Wi-Fi solutions for home and office" />


<!-- Open Graph general (Facebook, Pinterest & Google+) -->
<meta property="og:title" content="Corporate Internet Packages | Dhaka Fiber Net Ltd.">
<meta property="og:description" content="Dhaka Fiber Net Ltd: Reliable, high-speed fiber-optic internet in Dhaka. Affordable plans, seamless connectivity, and 24/7 support for homes and businesses">
<meta property="og:image" content="{{ asset('assets/images/seo/homeimage.png') }}">

<meta property="og:url" content="{{ url()->current() }}">
<meta property="og:site_name" content="Dhaka Fiber Net Ltd">
<meta property="og:locale" content="bd"> 
<meta property="og:type" content="internet service provider">
<!-- Schema.org for Google -->
<meta itemprop="title" content="Corporate Internet Packages | Dhaka Fiber Net Ltd.">
<meta itemprop="description" content="Dhaka Fiber Net Ltd: Reliable, high-speed fiber-optic internet in Dhaka. Affordable plans, seamless connectivity, and 24/7 support for homes and businesses">
<meta itemprop="image" content="{{ asset('assets/images/seo/homeimage.png') }}">

<!-- Twitter -->
<meta name="twitter:card" content="Corporate Internet Packages | Dhaka Fiber Net Ltd.">
<meta name="twitter:title" content="Corporate Internet Packages | Dhaka Fiber Net Ltd.">
<meta name="twitter:description" content="Dhaka Fiber Net Ltd: Reliable, high-speed fiber-optic internet in Dhaka. Affordable plans, seamless connectivity, and 24/7 support for homes and businesses">
<meta name="twitter:site" content="{{ url()->current() }}">
<meta name="twitter:creator" content="@dfnbd.net">
<meta name="twitter:image:src" content="{{ asset('assets/images/seo/homeimage.png') }}">
<!-- Twitter - Product (e-commerce) -->

@endsection
@section('content')
<section class="page-header">
    <div class="page-header__bg"></div>
    <div class="page-header__layer"></div>
    <!-- /.page-header__bg -->
    <div class="container">
        <h2 class="page-header__title bw-split-in-left">Career</h2><!-- /.page-title -->
        <ul class="ienet-breadcrumb list-unstyled">
            <li><a href="{{ url('/') }}">Home</a></li>
            <li><span>Recent Jobs</span></li>
        </ul><!-- /.thm-breadcrumb list-unstyled -->
    </div><!-- /.container -->
</section><!-- /.page-header -->
<!-- Feature Start -->

    <div class="container mt-5">
        <div class="sec-title text-center">
            <h3 class="sec-title__title bw-split-in-left">Send us your <span>CV</span></h3><!-- /.sec-title__title -->
        </div><!-- /.sec-title -->
        <div class="row justify-content-center">

            <div class="col-xl-8 col-lg-7 wow fadeInUp" data-wow-delay="100ms">
                <form class="contact-one__form contact-form-validated form-one wow fadeInUp animated" action="{{ route('jobs.applyjob') }}"  method="POST" id="apply-form" enctype="multipart/form-data" >@csrf
                    <div class="contact-one__form__bg" style="background-image: url(assets/images/shapes/contact-bg-1.png);"></div> <!-- Form background -->
                    <div class="row">
                        <div class="col-md-12">
                            <div class="form-one__group"> <!-- Form group -->
                                <div class="col-12">
                                    <div class="form-one__control form-one__control--full">
                                        <input type="text" name="first_name" id="first_name" placeholder="First Name">
                                    </div>
                                </div>
                                <div class="col-12">
                                    <div class="form-one__control form-one__control--full">
                                        <input type="text" name="last_name" id="last_name" placeholder="Last Name">
                                    </div>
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
                                    <textarea name="requirement" id="requirement" placeholder="Cover Letter"></textarea>
                                </div>
                                
                                <div class="form-one__control form-one__control--full">
                                    <input type="file"  name="cv" id="cvUpload" accept="application/pdf" required="">
                                </div>
                                
                                <div class="form-one__control form-one__control--full">
                                    <button type="submit" class="ienet-btn"> <!-- Submit button -->
                                        <span>Apply Now<span class="ienet-btn__icon"><i class="fas fa-chevron-right"></i></span></span>
                                    </button>
                                </div>
                            </div>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>

@endsection

@section('scripts')
<script src="{{ asset('assets/admin/plugins/jquery-validation/jquery.validate.min.js') }}"></script>
<script src="{{ asset('assets/admin/plugins/jquery-validation/additional-methods.min.js') }}"></script>
<script src="{{ asset('assets/js/form-validation.js') }}"></script>

@endsection
