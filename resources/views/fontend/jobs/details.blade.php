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
<section class="page-header">
    <div class="page-header__bg"></div>
    <div class="page-header__layer"></div>
    <!-- /.page-header__bg -->
    <div class="container">
        <h2 class="page-header__title bw-split-in-left">Career</h2><!-- /.page-title -->
        <ul class="ienet-breadcrumb list-unstyled">
            <li><a href="{{ url('/') }}">Home</a></li>
            <li><span>{{ $data->title }}</span></li>
        </ul><!-- /.thm-breadcrumb list-unstyled -->
    </div><!-- /.container -->
</section><!-- /.page-header -->


<section class="blog-details">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-lg-8">
                <div class="blog-details__content">
                    <div class="blog-details__image">
                        <img src="{{ asset('assets/images/jobs/'.$data->image) }}" alt="{{ $data->title }}">
                        <div class="blog-details__image__date">{{ \Carbon\Carbon::parse($data->deadline)->format('d M Y')}}</div>
                    </div><!-- /.blog-card__image -->
                    <ul class="list-unstyled blog-details__top-meta">
                        <li><a href="{{ route('jobs.apply',$data->slug) }}"><i class="fas fa-user-alt"></i>{{ $data->job_type }}</a></li>
                        <li><i class="fas fa-comment-dots"></i>{{ $data->experience }}</li>
                    </ul><!-- /.list-unstyled blog-card__top-meta -->
                    <h3 class="blog-details__title">{{ $data->title }}</h3>
                    <p class="blog-details__text">
                        {!! $data->description !!}
                    </p><!-- /.blog-details__text -->
                </div><!-- /.blog-details -->

                <div class="col-lg-12 col-12 d-flex justify-content-center align-items-center">
                    <a href="{{ route('jobs.apply',$data->slug) }}" class="ienet-btn wow fadeInUp">
                        <span>Apply Now Online<i class="fas fa-chevron-right"></i></span>
                    </a>
                </div>
                
            </div><!-- /.col-lg-8 -->
        </div><!-- /.row -->
    </div><!-- /.container -->
</section><!-- /.blog-one blog-one--page -->
@endsection