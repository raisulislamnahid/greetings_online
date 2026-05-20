
@extends('layouts.web.master')
@php
    $meta = App\Models\SiteSeo::where('page','home')->first();
@endphp 
@section('title', $meta->title )
@section('metatag')
<meta name="title" content="{{ $meta->title }} | Dhaka Fiber Net Limited.">
<meta name="description" content="{{ $meta->description }}">
<meta name="keywords" content="{{ $meta->keywords }}" />


<!-- Open Graph general (Facebook, Pinterest & Google+) -->
<meta property="og:title" content="{{ $meta->title }} | Dhaka Fiber Net Limited.">
<meta property="og:description" content="{{ $meta->description }}">
<meta property="og:image" content="{{ asset('assets/images/seo/'.$meta->image ) }}">

<meta property="og:url" content="{{ url()->current() }}">
<meta property="og:site_name" content="Dhaka Fiber Net Limited">
<meta property="og:locale" content="bd"> 
<meta property="og:type" content="internet service provider">
<!-- Schema.org for Google -->
<meta itemprop="title" content="{{ $meta->title }} | Dhaka Fiber Net Limited">
<meta itemprop="description" content="{{ $meta->description }}">
<meta itemprop="image" content="{{ asset('assets/images/seo/'.$meta->image) }}">

<!-- Twitter -->
<meta name="twitter:card" content="{{ $meta->title }} | Dhaka Fiber Net Limited.">
<meta name="twitter:title" content="{{ $meta->title }} | Dhaka Fiber Net Limited">
<meta name="twitter:description" content="{{ $meta->description }}">
<meta name="twitter:site" content="{{ url()->current() }}">
<meta name="twitter:creator" content="@dfnbd.net">
<meta name="twitter:image:src" content="{{ asset('assets/images/seo/'.$meta->image) }}">
<!-- Twitter - Product (e-commerce) -->

@endsection
@section('content')
<!-- main-slider-start -->
@include('fontend.components.home.banner')
<!-- Service Start -->
<section class="service-one" >
    <div class="container">
        <div class="row gutter-y-30">
            <div class="col-xl-3 col-md-6 wow fadeInUp" data-wow-delay="00ms">
                <div class="service-one__item text-center">
                    <div class="service-one__item__image">
                        <img style="height: 232px;width: 251px;" src="{{ asset('assets/images/resources/home.webp') }}" alt="Dhaka Fiber Net Limited">
                    </div>
                    <div class="service-one__item__shape">
                        <img src="{{ asset('assets/images/shapes/service-1-border.webp') }}" alt="Dhaka Fiber Net Limited">
                    </div>
                    <h3 class="service-one__item__title">
                        <a href="{{ url('/package/home-internet') }}">Home Internet</a>
                    </h3><!-- /.service-title -->
                </div><!-- /.service-card-one -->
            </div>
            <div class="col-xl-3 col-md-6 wow fadeInUp" data-wow-delay="50ms">
                <div class="service-one__item service-one__item--reverse text-center">
                    <div class="service-one__item__image">
                        <img style="height: 228px;width: 249px;" src="{{ asset('assets/images/resources/corporate.webp') }}" alt="Dhaka Fiber Net Limited">
                    </div>
                    <div class="service-one__item__shape">
                        <img src="{{ asset('assets/images/shapes/service-1-border.webp') }}" alt="Dhaka Fiber Net Limited">
                    </div>
                    <h3 class="service-one__item__title">
                        <a href="{{ url('/package/corporate-services') }}">Corporate Services</a>
                    </h3><!-- /.service-title -->
                </div><!-- /.service-card-one -->
            </div>
            <div class="col-xl-3 col-md-6 wow fadeInUp" data-wow-delay="100ms">
                <div class="service-one__item text-center">
                    <div class="service-one__item__image">
                        <img style="height: 239px;width: 264px;" src="{{ asset('assets/images/resources/dedecated.webp') }}" alt="Dhaka Fiber Net Limited">
                    </div>
                    <div class="service-one__item__shape">
                        <img src="{{ asset('assets/images/shapes/service-1-border.webp') }}" alt="Dhaka Fiber Net Limited">
                    </div>
                    <h3 class="service-one__item__title">
                        <a href="{{ url('/request-connection') }}">Connection Request</a>
                    </h3><!-- /.service-title -->
                </div><!-- /.service-card-one -->
            </div>
            <div class="col-xl-3 col-md-6 wow fadeInUp" data-wow-delay="150ms">
                <div class="service-one__item service-one__item--reverse text-center">
                    <div class="service-one__item__image">
                        <img style="height: 224px;width: 245px;" src="{{ asset('assets/images/resources/shop.webp') }}" alt="Dhaka Fiber Net Limited">
                    </div>
                    <div class="service-one__item__shape">
                        <img src="{{ asset('assets/images/shapes/service-1-border.webp') }}" alt="Dhaka Fiber Net Limited">
                    </div>
                    <h3 class="service-one__item__title">
                        <a href="{{ url('/products') }}">Shop</a>
                    </h3><!-- /.service-title -->
                </div><!-- /.service-card-one -->
            </div>
        </div>
    </div>
</section>
<!-- Service End -->
<!-- main-slider-end -->
<section class="mail-one">
    <div class="mail-one__bg" style="background-image: url(assets/images/backgrounds/mail-bg-1.webp);"></div>
    <!-- /.movie-one__bg -->
    {{-- <div class="mail-one__shape-left" style="background-image: url(assets/images/resources/mail-shape-1.png);"></div>
    <div class="mail-one__shape-right" style="background-image: url(assets/images/resources/mail-shape-2.png);"></div> --}}
    <div class="container">
        <div class="mail-one__content">
            <div class="sec-title text-left">

                <h6 class="sec-title__tagline bw-split-in-right"><span class="sec-title__tagline__left-border"></span>wifi providers near me <span class="sec-title__tagline__right-border"></span></h6><!-- /.sec-title__tagline -->

                <h3 class="sec-title__title bw-split-in-left">Check Availability In <span>Your Area</span></h3><!-- /.sec-title__title -->
            </div><!-- /.sec-title -->
            <form method="GET" action="{{ route('search.branch') }}"  class="mail-one__newsletter ">
                <input type="text" name="search" placeholder="Search Branch by your area..." required>
                <span class="mail-one__newsletter__icon"><i class="icon-location"></i></span>
                <button type="submit" class="ienet-btn"><span>Check Availability</span></button>
            </form><!-- /.footer-widget__newsletter mc-form -->
        </div>
    </div>
</section>
<section class="about-three " style="margin-top: 20px;">
    <div class="about-three__bg-wrapper pt-5">
        <div class="about-three__bg" style="background-image: url(assets/images/shapes/about-3-bg.png);"></div>
    </div>
    <div class="container">
        <div class="row">
            <div class="col-lg-6">
                <div class="about-three__image wow fadeInLeft" data-wow-delay="100ms">
                    <div class="about-three__image__one">
                        <img src="{{ asset('assets/images/resources/about-3-1.jpg') }}" alt="Dhaka Fiber Net Limited">
                    </div>
                    <div class="about-three__image__two wow fadeInUp" data-wow-delay="200ms">
                        <img src="assets/images/resources/about-3-2.png" alt="Dhaka Fiber Net Limited">
                    </div>
                    <div class="about-three__image__experiance wow fadeInUp" data-wow-delay="300ms">
                        <div class="about-three__image__experiance__shape" style="background-image: url(assets/images/shapes/about-3-experiance.png);"></div>
                        <div class="about-three__image__experiance__icon"><i class=" icon-medal"></i></div>
                        <h5 class="about-three__image__experiance__number count-box"><span class="count-text" data-stop="17" data-speed="1500"></span>Years</h5>
                        <p class="about-three__image__experiance__text">Working Experience</p>
                    </div>
                </div><!-- /.about-three__image -->
            </div><!-- /.col-lg-6 -->
            <div class="col-lg-6 wow fadeInRight" data-wow-delay="00ms">
                <div class="about-three__content">
                    <div class="sec-title text-left">

                        <h6 class="sec-title__tagline bw-split-in-right"><span class="sec-title__tagline__left-border"></span>About Our Internet<span class="sec-title__tagline__right-border"></span></h6><!-- /.sec-title__tagline -->

                        <h3 style="font-size:46px;" class="sec-title__title bw-split-in-left">The Best <span>Internet</span> Service Provider in Your area  </h3><!-- /.sec-title__title -->
                    </div><!-- /.sec-title -->
                    <p class="about-three__content__text">
                        At Dhaka Fiber Net Limited, we take pride in delivering high-speed, reliable, and affordable internet to keep you connected seamlessly. 
                        Whether you're streaming, gaming, or working from home, our cutting-edge fiber-optic network ensures lightning-fast speeds and uninterrupted browsing.
                    </p>
                    <div class="row gutter-y-30">
                        <div class="col-md-5">
                            <div class="about-three__box">
                                <div class="about-three__box__icon"><i class="icon-world"></i></div>
                                <h5 class="about-three__box__title">Fast Connected</h5>
                                <p class="about-three__box__text">
                                    With 24/7 customer support and competitive pricing, <b>Dhaka Fiber Net Limited</b>  is your trusted partner for a superior online experience.
                                </p>
                            </div>
                        </div>
                        <div class="col-md-7">
                            <div class="about-three__video" style="background-image: url(assets/images/resources/about-3-video.jpg);">
                                <a href="javascript:void(0)" class="video-popup">
                                    <i class="fa fa-play"></i>
                                    <i class="ripple"></i>
                                </a>
                            </div>
                        </div>
                    </div>
                    <div class="about-three__info">
                        <a href="{{ url('/about') }}" class="ienet-btn"><span>More About Us<span class="ienet-btn__icon"><i class="fas fa-chevron-right"></i></span></span></a>
                        <div class="about-three__info__call">
                            <div class="about-three__info__call__icon"><span class="icon-telephone"></span></div>
                            <div class="about-three__info__call__title">24/7 Support</div>
                            <a class="about-three__info__call__text" href="tel:09611688988">09611688988</a>
                        </div>
                    </div>
                </div><!-- /.about-three__content -->
            </div><!-- /.col-lg-6 -->
        </div><!-- /.row -->
    </div><!-- /.container -->
</section><!-- /.about-three -->

<section class="packages-three">
    {{-- <div class="packages-three__shape-left" style="background-image: url(assets/images/shapes/packages-3-shape-left.png);"></div>
    <div class="packages-three__shape-right" style="background-image: url(assets/images/shapes/packages-3-shape-right.png);"></div> --}}
    <div class="container">
        <div class="row">
            <div class="col-md-8 wow fadeInUp" data-wow-delay="00ms">
                <div class="sec-title text-left">

                    <h6 class="sec-title__tagline bw-split-in-right"><span class="sec-title__tagline__left-border"></span>Our Best Plan<span class="sec-title__tagline__right-border"></span></h6><!-- /.sec-title__tagline -->

                    <h3 class="sec-title__title bw-split-in-left">Select Your <span>Best Plan</span></h3><!-- /.sec-title__title -->
                </div><!-- /.sec-title -->
            </div>
            <div class="col-md-4 wow fadeInUp" data-wow-delay="00ms">
                <a href="{{ url('/package/home-internet') }}" class="ienet-btn packages-three__btn"><span>View All Service<span class="ienet-btn__icon"><i class="fas fa-chevron-right"></i></span></span></a>
            </div>
        </div>
        @foreach ($get_data as $package)
            
        <div class="packages-three__card wow fadeInUp" data-wow-delay="00ms">
            <div class="packages-three__card__image">
                <img src="{{ asset('assets/images/resources/package-3-1.jpg') }} " alt="Dhaka Fiber Net Limited">
                <h3 class="packages-three__card__title">{{ $package->name }}</h3>
            </div>
            <ul class="packages-three__card__list">
                <li><span class="fas fa-check"></span>
                    @if ($package->speed_mode == 1)
                        Bandwidth Shared (1:8 Ratio)
                    @else
                        Bandwidth Dedicated 
                    @endif
                </li>
                <li><span class="fas fa-check"></span>{{ $package->connection_media }}</li>
                <li><span class="fas fa-check"></span>
                    @if ($package->connection_charge == 0)
                        Connection Charge Free 
                    @else
                        Connection Charge ৳{{ $package->connection_charge }}
                    @endif
                </li>
                <li><span class="fas fa-check"></span>24/7 Customer Support</li>
            </ul>
            <div class="packages-three__card__price" style="padding: 50px 19px 30px;font-size: 42px;">৳{{ $package->price }} <span style="float: right" >/ Month</span></div>
            <div class="packages-three__card__rm">
                <a href="{{ route('rconnect','package='.$package->id) }}" class="ienet-btn"><span>Choose Plan<span class="ienet-btn__icon"><i class="fas fa-chevron-right"></i></span></span></a>
            </div>
        </div><!-- item -->
        @endforeach
        
    </div>
</section>

<!-- Feature Start -->
<section class="feature-three">
    <div class="feature-three__bg jarallax" data-jarallax data-speed="0.3" data-imgPosition="50% -100%" style="background-image: url(assets/images/backgrounds/feature-bg-3.jpg);"></div>
    <div class="container">
        <div class="sec-title text-center">

            <h6 class="sec-title__tagline bw-split-in-right"><span class="sec-title__tagline__left-border"></span>Our facility<span class="sec-title__tagline__right-border"></span></h6><!-- /.sec-title__tagline -->

            <h3 class="sec-title__title bw-split-in-left">Our Special <span>Features</span></h3><!-- /.sec-title__title -->
        </div><!-- /.sec-title -->
        <div class="row">
            <div class="col-xl-6 col-lg-6 wow fadeInLeft" data-wow-delay="00ms">
                <div class="feature-three__box">
                    <div class="feature-three__box__icon"><i class="icon-dashboard"></i></div>
                    <h5 class="feature-three__box__title">Ultra-Fast Fiber Optic Internet</h5>
                    <p class="feature-three__box__text">
                        Experience lightning-speed connectivity with our advanced fiber-optic network. 
                    </p>
                </div>
                <div class="feature-three__box">
                    <div class="feature-three__box__icon"><i class="icon-tv"></i></div>
                    <h5 class="feature-three__box__title">Ultra fast FTP</h5>
                    <p class="feature-three__box__text">
                        With enterprise-grade FTP infrastructure, we deliver 99.9% uptime, ensuring your internet never slows down—whether for work, education, or entertainment.
                    </p>
                </div>
                <div class="feature-three__box">
                    <div class="feature-three__box__icon"><i class="icon-planning"></i></div>
                    <h5 class="feature-three__box__title">Flexible & Affordable Plans</h5>
                    <p class="feature-three__box__text">
                       Choose from customized, budget-friendly packages designed for homes and businesses. No hidden fees—just high-speed internet at the best price!
                    </p>
                </div>
            </div>
            <div class="col-xl-6 col-lg-6 wow fadeInUp" data-wow-delay="100ms">
                <div class="feature-three__image">
                    <div class="feature-three__image__one">
                        <img src="assets/images/resources/feature-3-1.jpg" alt="Dhaka Fiber Net Limited">
                    </div>
                    <div class="feature-three__image__border">
                        <img src="assets/images/shapes/feature-3-border.png" alt="Dhaka Fiber Net Limited">
                    </div>
                    <div class="feature-three__image__two">
                        <img src="assets/images/resources/feature-3-2.jpg" alt="Dhaka Fiber Net Limited">
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
<!-- Feature End -->

<section class="faq-one faq-one--home-three">
    <div class="faq-one__bg" style="background-image: url(assets/images/shapes/faq-bg-3.webp);"></div>
    <div class="container">
        <div class="row">
            <div class="col-lg-6">
                <div class="faq-one__content">
                    <div class="sec-title text-left">

                        <h6 class="sec-title__tagline bw-split-in-right"><span class="sec-title__tagline__left-border"></span>frequently asked questions<span class="sec-title__tagline__right-border"></span></h6><!-- /.sec-title__tagline -->

                        <h3 class="sec-title__title bw-split-in-left">Why Should <span>Work</span> With Us</h3><!-- /.sec-title__title -->
                    </div><!-- /.sec-title -->
                    <!-- section-title -->
                    <div class="about-two__content__box">
                        <div class="about-two__content__box__icon"><i class="icon-world"></i></div>
                        <h5 class="about-two__content__box__title">Super Fast Internet</h5>
                        <p class="about-two__content__box__text">
                            Experience lightning-fast browsing and streaming with Dhaka Fiber Net Limited's super-fast internet, delivering unmatched speed and reliability!
                        </p>
                    </div>
                    <div class="about-two__content__box">
                        <div class="about-two__content__box__icon"><i class="icon-wifi-router"></i></div>
                        <h5 class="about-two__content__box__title">Free Installations</h5>
                        <p class="about-two__content__box__text">
                            Enjoy seamless connectivity with Dhaka Fiber Net Limited's free installations—get your high-speed internet set up at no extra cost!
                        </p>
                    </div>
                </div><!-- /.faq-one__contact -->
            </div><!-- /.col-lg-6 -->
            <div class="col-lg-6">
                <div class="faq-one__accordion ienet-accrodion" data-grp-name="ienet-accrodion">
                    @foreach($faqs as $data)
                    <div class="accrodion">
                        <div class="accrodion-title">
                            <h4>
                                <span class="accrodion-title__icon"></span><!-- /.accrodion-title__icon -->
                                {{ $data->question }}
                            </h4>
                        </div><!-- /.accordian-title -->
                        <div class="accrodion-content">
                            <div class="inner">
                                <p>
                                    {!! $data->answer !!}
                                </p>
                            </div><!-- /.accordian-content -->
                        </div>
                    </div><!-- /.accordian-item -->
                    @endforeach


                </div>
            </div><!-- /.col-lg-6 -->
        </div><!-- /.row -->
    </div><!-- /.container -->
</section><!-- /.faq-one -->

<section class="blog-three">
    <div class="blog-three__bg" style="background-image: url(assets/images/shapes/blog-bg-3.webp);"></div>
    <div class="container">
        <div class="sec-title text-center">

            <h6 class="sec-title__tagline bw-split-in-right"><span class="sec-title__tagline__left-border"></span>latest blog<span class="sec-title__tagline__right-border"></span></h6><!-- /.sec-title__tagline -->

            <h3 class="sec-title__title bw-split-in-left">Our Latest <span>Blog</span> News</h3><!-- /.sec-title__title -->
        </div><!-- /.sec-title -->
        <div class="row">
            <div class="col-lg-9">
                <div class="blog-three__item">
                    <div class="blog-three__item__image">
                        <img src="{{ asset('assets/images/blogs/'.$latestBlog->image) }}" alt="{{ $latestBlog->title }}">
                        <img src="{{ asset('assets/images/blogs/'.$latestBlog->image) }}" alt="{{ $latestBlog->title }}">
                        <a href="{{ route('blogs.details',$latestBlog->slug) }}" class="blog-three__item__image__link"><span class="sr-only">Dhaka Fiber Net Limited</span><!-- /.sr-only --></a>
                    </div>
                    <!--blog-image-->
                    <div class="blog-three__item__content">
                        
                        @foreach($nextTwoBlogs as $blog)
                        <div class="blog-three__item__content__item">
                            <div class="blog-three__item__date">{{ Carbon\Carbon::parse($blog->published_at)->format('d M Y') }}</div><!-- /.blog-card__date -->
                            <ul class="list-unstyled blog-three__item__meta">
                                <li><a href="{{ route('blogs.details',$blog->slug) }}"><i class="fas fa-user-alt"></i>by Admin</a></li>
                                <li><a href="{{ route('blogs.details',$blog->slug) }}"><i class="fas fa-eye"></i>{{ $blog->views }} views</a>
                                </li>
                            </ul><!-- /.list-unstyled blog-card__meta -->
                            <h3 class="blog-three__item__title"><a href="{{ route('blogs.details',$blog->slug) }}">{{ $blog->title ?? 'No Translation Available' }}</a></h3><!-- /.blog-card__title -->
                            <p class="blog-three__item__text">
                                {{ $blog->title ?? 'No Translation Available' }}
                            </p><!-- /.blog-card__text -->
                        </div>
                        @endforeach
                    </div>
                </div>
            </div>
            @if(!empty($anotherBlog))
            <div class="col-lg-3">
                <div class="blog-card wow fadeInUp" data-wow-duration='1500ms' data-wow-delay='00ms'>
                    <div class="blog-card__image">
                        <img src="{{ asset('assets/images/blogs/'.$anotherBlog->image) }}" alt="{{ $anotherBlog->title }}">
                        <img src="{{ asset('assets/images/blogs/'.$anotherBlog->image) }}" alt="{{ $anotherBlog->title }}">
                        <a href="{{ route('blogs.details',$anotherBlog->slug) }}" class="blog-card__image__link"><span class="sr-only">{{ $anotherBlog->title }}</span>
                            <!-- /.sr-only --></a>
                        <div class="blog-card__date">{{ Carbon\Carbon::parse($anotherBlog->published_at)->format('d M Y') }}</div><!-- /.blog-card__date -->
                        <ul class="list-unstyled blog-card__meta">
                            <li><a href="{{ route('blogs.details',$anotherBlog->slug) }}"><i class="fas fa-user-alt"></i>by Admin</a></li>
                            <li><a href="{{ route('blogs.details',$anotherBlog->slug) }}"><i class="fas fa-eye"></i>{{ $blog->views }} views</a>
                        </ul><!-- /.list-unstyled blog-card__meta -->
                    </div><!-- /.blog-card__image -->
                    <div class="blog-card__content">
                        <h3 class="blog-card__title"><a href="{{ route('blogs.details',$anotherBlog->slug) }}">{{ $anotherBlog->title }}</a></h3><!-- /.blog-card__title -->
                        <a href="{{ route('blogs.details',$anotherBlog->slug) }}" class="blog-card__link">
                            <span class="blog-card__link__front"><span class="fas fa-angle-double-right"></span></span>
                            <span class="blog-card__link__back"><span class="fas fa-angle-double-right"></span>Read More</span>
                        </a><!-- /.blog-card__link -->
                    </div><!-- /.blog-card__content -->
                </div><!-- /.blog-card -->
            </div>
            @endif
        </div>
    </div><!-- /.container -->
</section><!-- /.blog-one -->
<div class="client-carousel " style="padding: 36px 0px!important;">
            <div class="container">
                <div class="client-carousel__one ienet-owl__carousel owl-theme owl-carousel owl-loaded owl-drag" data-owl-options="{
            &quot;items&quot;: 5,
            &quot;margin&quot;: 65,
            &quot;smartSpeed&quot;: 500,
            &quot;loop&quot;:true,
            &quot;autoplay&quot;: 5000,
            &quot;nav&quot;:false,
            &quot;dots&quot;:false,
            &quot;navText&quot;: [&quot;<span class=\&quot;fa fa-angle-left\&quot;></span>&quot;,&quot;<span class=\&quot;fa fa-angle-right\&quot;></span>&quot;],
            &quot;responsive&quot;:{
                &quot;0&quot;:{
                    &quot;items&quot;:1,
                    &quot;margin&quot;: 0
                },
                &quot;360&quot;:{
                    &quot;items&quot;:2,
                    &quot;margin&quot;: 30
                },
                &quot;575&quot;:{
                    &quot;items&quot;:3,
                    &quot;margin&quot;: 30
                },
                &quot;768&quot;:{
                    &quot;items&quot;:3,
                    &quot;margin&quot;: 40
                },
                &quot;992&quot;:{
                    &quot;items&quot;: 4,
                    &quot;margin&quot;: 40
                },
                &quot;1200&quot;:{
                    &quot;items&quot;: 5,
                    &quot;margin&quot;: 140
                }
            }
            }">

            <h3 class="sec-title__title" style="text-align: center;">Our <span>Partners</span></h3>
                    <!-- /.owl-slide-item-->
                    <!-- /.owl-slide-item-->
                    <!-- /.owl-slide-item-->
                    <!-- /.owl-slide-item-->
                    <!-- /.owl-slide-item-->
                <div class="owl-stage-outer"><div class="owl-stage" style="transform: translate3d(-2096px, 0px, 0px); transition: 0.7s; width: 3930px;">
                    <div class="owl-item cloned" style="width: 92px; margin-right: 100px;">
                        <div class="client-carousel__one__item">
                            <img class="client-carousel__one__item__normal" src="{{ asset('assets/images/patners/microsoft.png') }}" alt="mircosoft">
                            <img class="client-carousel__one__item__hover" src="{{ asset('assets/images/patners/microsoft.png') }}" alt="mircosoft">
                        </div>
                    </div>
                    <div class="owl-item cloned" style="width: 92px; margin-right: 100px;"><div class="client-carousel__one__item">
                        <img class="client-carousel__one__item__normal" src="{{ asset('assets/images/patners/google.png') }}" alt="google">
                        <img class="client-carousel__one__item__hover" src="{{ asset('assets/images/patners/google.png') }}" alt="google">
                    </div></div><div class="owl-item cloned" style="width: 92px; margin-right: 100px;"><div class="client-carousel__one__item">
                        <img class="client-carousel__one__item__normal" src="{{ asset('assets/images/patners/facebook.png') }}" alt="facebook">
                        <img class="client-carousel__one__item__hover" src="{{ asset('assets/images/patners/facebook.png') }}" alt="facebook">
                    </div></div><div class="owl-item cloned" style="width: 92px; margin-right: 100px;"><div class="client-carousel__one__item">
                        <img class="client-carousel__one__item__normal" src="{{ asset('assets/images/patners/akamai.png') }}" alt="akamai">
                        <img class="client-carousel__one__item__hover" src="{{ asset('assets/images/patners/akamai.png') }}" alt="akamai">
                    </div></div>
                    <div class="owl-item cloned" style="width: 92px; margin-right: 100px;"><div class="client-carousel__one__item">
                        <img class="client-carousel__one__item__normal" src="{{ asset('assets/images/patners/cloudflare.png') }}" alt="cloudflare">
                        <img class="client-carousel__one__item__hover" src="{{ asset('assets/images/patners/cloudflare.png') }}" alt="cloudflare">

                    </div></div>

                    
                    
                </div>
                </div>
                    <div class="owl-nav disabled"><button type="button" role="presentation" class="owl-prev" aria-label="carousel button"><span class="fa fa-angle-left"></span></button><button type="button" role="presentation" class="owl-next" aria-label="carousel button">
                        <span class="fa fa-angle-right"></span></button></div>
                        
                        <div class="owl-dots disabled"></div>
                    </div><!-- /.thm-owl__slider -->
            </div><!-- /.container -->
        </div>


@endsection
 