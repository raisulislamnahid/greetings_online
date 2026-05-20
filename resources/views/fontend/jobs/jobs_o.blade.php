@extends('layouts.web.master')
@section('title','Join with us')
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
<section class="page-header ">
    <div class="page-header__bg"></div>
    <div class="page-header__layer"></div>
    <!-- /.page-header__bg -->
    <div class="container ">
        <h2 class="page-header__title bw-split-in-left">Career</h2><!-- /.page-title -->
        <ul class="ienet-breadcrumb list-unstyled">
            <li><a href="{{ url('/') }}">Home</a></li>
            <li><span>Recent Jobs</span></li>
        </ul><!-- /.thm-breadcrumb list-unstyled -->
    </div><!-- /.container -->
</section><!-- /.page-header -->
<section class="pricing-section-2 fix section-padding pt-5">
    <div class="container">
        <div class="section-title text-center mb-0">
            <h2 class="wow fadeInUp" data-wow-delay=".3s" style="visibility: visible; animation-delay: 0.3s; animation-name: fadeInUp;">Our Recent Job Circulars</h2>
            <p class="wow fadeInDown" data-wow-delay=".3s" style="visibility: visible; animation-delay: 0.3s; animation-name: fadeInUp;">As an Team member, you are a vital part of the company. We are committed to providing our team members an opportunity to build their careers while working in an environment that encourages innovation, learning and personal growth.

            </p>
        </div>
        <div class="row pt-5">

            @foreach ($jobs as $job)
            <div class="pricing-wrapper wow fadeInUp mt-2 mb-2" data-wow-delay=".3s" style="visibility: visible; animation-delay: 0.3s; animation-name: fadeInUp;padding: 25px!important;border: 1mm ridge rgba(121, 168, 50, .6);" >
                <div class="row justify-content-between align-items-center">
                    <div class="col-xxl-10 col-xl-10 col-lg-12">
                        <div class="row">
                            <div class="col-xxl-12 col-xl-12 col-lg-12">
                                <div class="pricing-content-box d-flex align-items-center justify-content-between">
                                    <div class="price-content">
                                        <h3>{{ $job->title }}</h3>

                                            <span style="color: var(--theme);display:inline-block;"><i class="fa fa-circle"></i> Job type : {{ $job->job_type }}</span> 

                                            <span style=" color: var(--theme);display:inline-block;"><i class="fa fa-star"></i> Experience : {{ $job->experience }} </span>
    
                                            <span style="color: var(--theme);display:inline-block;"><i class="fa fa-circle"></i> Deadline : {{ \Carbon\Carbon::parse($job->deadline)->format('d M Y')}}</span> 

                                    </div>
                                </div>
                            </div>
                            <div class="col-xxl-12 col-xl-12 col-lg-12">
                                <div class="pricing-list-items d-flex align-items-center">
                                    <p>
                                        {!! $job->short_desc !!}
                                    </p>
                                

                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-xxl-2 col-xl-2 col-lg-2">
                        <div class="price-button">
                            <a href="{{ route('jobs.details',$job->slug) }}" class="theme-btn"><span>View Details</span></a>
                        </div>
                    </div>
                </div>
            </div>
            @endforeach
        </div>
    </div>
</section>

@endsection
