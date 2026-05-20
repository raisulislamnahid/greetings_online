@extends('layouts.web.master')

@php
    // Cache SEO data
    $metaCacheKey = 'site_seo_home';
    $meta = Cache::remember($metaCacheKey, 1440, function () {
        return App\Models\SiteSeo::where('page', 'home')
            ->select('title', 'description', 'keywords', 'image')
            ->first();
    });
    
    // Pre-calculate URLs to avoid repeated function calls
    $currentUrl = url()->current();
    $seoImageUrl = $meta ? asset('assets/images/seo/'.$meta->image) : '';
@endphp 

@section('title', $meta->title ?? 'Dhaka Fiber Net Limited')

@section('metatag')
@if($meta)
<meta name="title" content="{{ $meta->title }} | Dhaka Fiber Net Limited.">
<meta name="description" content="{{ $meta->description }}">
<meta name="keywords" content="{{ $meta->keywords }}" />

<!-- Open Graph -->
<meta property="og:title" content="{{ $meta->title }} | Dhaka Fiber Net Limited.">
<meta property="og:description" content="{{ $meta->description }}">
<meta property="og:image" content="{{ $seoImageUrl }}">
<meta property="og:url" content="{{ $currentUrl }}">
<meta property="og:site_name" content="Dhaka Fiber Net Limited">
<meta property="og:locale" content="bd"> 
<meta property="og:type" content="internet service provider">

<!-- Schema.org -->
<meta itemprop="title" content="{{ $meta->title }} | Dhaka Fiber Net Limited">
<meta itemprop="description" content="{{ $meta->description }}">
<meta itemprop="image" content="{{ $seoImageUrl }}">

<!-- Twitter -->
<meta name="twitter:card" content="{{ $meta->title }} | Dhaka Fiber Net Limited.">
<meta name="twitter:title" content="{{ $meta->title }} | Dhaka Fiber Net Limited">
<meta name="twitter:description" content="{{ $meta->description }}">
<meta name="twitter:site" content="{{ $currentUrl }}">
<meta name="twitter:creator" content="@dfnbd.net">
<meta name="twitter:image:src" content="{{ $seoImageUrl }}">
@endif
@endsection

@section('content')
<!-- main-slider-start -->
@include('fontend.components.home.banner', compact('banners'))


<!-- About Section with optimized images -->
<section class="about-three" style="margin-top: 20px;">
    <div class="about-three__bg-wrapper pt-5">
        <div class="about-three__bg" style="background-image: url(assets/images/shapes/about-3-bg.png);"></div>
    </div>
    <div class="container">
        <div class="row">
            <div class="col-lg-6">
                <div class="about-three__image wow fadeInLeft" data-wow-delay="100ms">
                    <div class="about-three__image__one">
                        <img loading="lazy" src="{{ asset('assets/images/resources/about-3-1.jpg') }}" alt="Dhaka Fiber Net Limited - Company Image">
                    </div>
                    <div class="about-three__image__two wow fadeInUp" data-wow-delay="200ms">
                        <img loading="lazy" src="assets/images/resources/about-3-2.png" alt="Dhaka Fiber Net Limited - Service Image">
                    </div>
                    <!-- Experience counter - Consider removing if not critical -->
                </div>
            </div>
            <div class="col-lg-6 wow fadeInRight" data-wow-delay="00ms">
                <div class="about-three__content">
                    <div class="sec-title text-left">
                        <h6 class="sec-title__tagline bw-split-in-right"><span class="sec-title__tagline__left-border"></span>About Our Internet<span class="sec-title__tagline__right-border"></span></h6>
                        <h3 style="font-size:46px;" class="sec-title__title bw-split-in-left">The Best <span>Internet</span> Service Provider in Your area</h3>
                    </div>
                    <p class="about-three__content__text">
                        At Dhaka Fiber Net Limited, we take pride in delivering high-speed, reliable, and affordable internet to keep you connected seamlessly. 
                        Whether you're streaming, gaming, or working from home, our cutting-edge fiber-optic network ensures lightning-fast speeds and uninterrupted browsing.
                    </p>
                    <!-- Rest of the about section... -->
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Optimize the availability check form -->
<section class="mail-one mt-5 mb-5 ">
    <div class="mail-one__bg" style="background-image: url(assets/images/backgrounds/mail-bg-1.webp);"></div>
    <div class="container">
        <div class="mail-one__content">
            <div class="sec-title text-left">
                <h6 class="sec-title__tagline bw-split-in-right"><span class="sec-title__tagline__left-border"></span>wifi providers near me <span class="sec-title__tagline__right-border"></span></h6>
                <h3 class="sec-title__title bw-split-in-left">Check Availability In <span>Your Area</span></h3>
            </div>
            <form method="GET" action="{{ route('search.branch') }}" class="mail-one__newsletter" id="availabilityForm">
                @csrf
                <input type="text" name="search" placeholder="Search Branch by your area..." required aria-label="Search area for branch availability">
                <span class="mail-one__newsletter__icon"><i class="icon-location"></i></span>
                <button type="submit" class="ienet-btn"><span>Check Availability</span></button>
            </form>
        </div>
    </div>
</section>



        <section class="packages-two mb-5">
            <div class="packages-two__bg jarallax" data-jarallax data-speed="0.3" data-imgPosition="50% -100%" style="background-image: url(assets/images/backgrounds/price-bg-1.jpg);"></div>
            <!-- /.packages-two__bg -->
            <div class="packages-two__shape" style="background-image: url(assets/images/shapes/price-bg-shape-2.png);"></div>
            <div class="container">
                <div class="row">
                    <div class="col-md-8 wow fadeInUp" data-wow-delay="00ms">
                        <div class="sec-title text-left">

                            <h6 class="sec-title__tagline bw-split-in-right"><span class="sec-title__tagline__left-border"></span>Our Best Plan<span class="sec-title__tagline__right-border"></span></h6><!-- /.sec-title__tagline -->

                            <h3 class="sec-title__title bw-split-in-left">Select Your <span>Best Plan</span></h3><!-- /.sec-title__title -->
                        </div><!-- /.sec-title -->
                    </div>
                    <div class="col-md-4 wow fadeInUp" data-wow-delay="00ms">
                        <a href="{{ url('package/home-internet') }}" class="ienet-btn packages-two__btn"><span>View All Service<span class="ienet-btn__icon"><i class="fas fa-chevron-right"></i></span></span></a>
                    </div>
                </div>
                <div class="row gutter-y-30">
                    @forelse($get_data as $package)
                        <div class="col-lg-4 col-md-6 wow fadeInUp" data-wow-delay="100ms">
                            <div class="packages-two__card">
                                <div class="packages-two__card__inner">
                                    <div class="packages-two__card__bg"></div>
                                    <div class="packages-two__card__hover" style="background-image: url(assets/images/resources/package-2-2.jpg);"></div>
                                    <div class="packages-two__card__price">{{ $package->speed }}<span>Mbps</span></div>
                                    <h3 class="packages-two__card__title">৳{{ number_format($package->price) }}<span>Month</span></h3>
                                    <ul class="packages-two__card__list">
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
                                    <a class="packages-two__card__rm" href="{{ route('rconnect','package='.$package->id) }}"><i class="icon-right-chevron"></i></a>
                                </div>
                            </div>
                        </div><!-- item -->
                        @empty
        <div class="text-center py-5">
            <p>No packages available at the moment.</p>
        </div>
        @endforelse
                </div>
                <div class="packages-two__newsletter wow fadeInUp" style="background-image: url(assets/images/backgrounds/mail-bg-2.jpg);">
                    <div class="packages-two__newsletter__shape-left" style="background-image: url(assets/images/resources/mail-2-shape-1.png);"></div>
                    <div class="packages-two__newsletter__shape-right" style="background-image: url(assets/images/resources/mail-2-shape-2.png);"></div>
                    <h3 class="packages-two__newsletter__title">Check Our Best packages</h3>
                    
                </div>
            </div>
        </section>

<!-- Packages Section - Optimize loop -->
{{-- <section class="packages-three">
    <div class="container">
        <div class="row">
            <div class="col-md-8 wow fadeInUp" data-wow-delay="00ms">
                <div class="sec-title text-left">
                    <h6 class="sec-title__tagline bw-split-in-right"><span class="sec-title__tagline__left-border"></span>Our Best Plan<span class="sec-title__tagline__right-border"></span></h6>
                    <h3 class="sec-title__title bw-split-in-left">Select Your <span>Best Plan</span></h3>
                </div>
            </div>
            <div class="col-md-4 wow fadeInUp" data-wow-delay="00ms">
                <a href="{{ url('/package/home-internet') }}" class="ienet-btn packages-three__btn"><span>View All Service<span class="ienet-btn__icon"><i class="fas fa-chevron-right"></i></span></span></a>
            </div>
        </div>
        
        @forelse($get_data as $package)
        <div class="packages-three__card wow fadeInUp" data-wow-delay="00ms">
            <div class="packages-three__card__image">
                <img loading="lazy" src="{{ asset('assets/images/resources/package-3-1.jpg') }}" alt="Dhaka Fiber Net Limited - {{ $package->name }}">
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
            <div class="packages-three__card__price" style="padding: 50px 19px 30px;font-size: 42px;">৳{{ number_format($package->price) }} <span style="float: right">/ Month</span></div>
            <div class="packages-three__card__rm">
                <a href="{{ route('rconnect','package='.$package->id) }}" class="ienet-btn"><span>Choose Plan<span class="ienet-btn__icon"><i class="fas fa-chevron-right"></i></span></span></a>
            </div>
        </div>
        @empty
        <div class="text-center py-5">
            <p>No packages available at the moment.</p>
        </div>
        @endforelse
    </div>
</section> --}}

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

        </div>
    </div><!-- /.container -->
</section><!-- /.blog-one -->

<!-- Client carousel - Consider lazy loading or removing if not critical -->
<div class="client-carousel" style="padding: 36px 0px!important;">
    <div class="container">
        <h3 class="sec-title__title" style="text-align: center;">Our <span>Partners</span></h3>
        <!-- Consider static display for partners instead of carousel -->
        <div class="d-flex justify-content-center flex-wrap">
            @php
                $partners = [
                    ['src' => 'microsoft.png', 'alt' => 'microsoft'],
                    ['src' => 'google.png', 'alt' => 'google'],
                    ['src' => 'facebook.png', 'alt' => 'facebook'],
                    ['src' => 'akamai.png', 'alt' => 'akamai'],
                    ['src' => 'cloudflare.png', 'alt' => 'cloudflare']
                ];
            @endphp
            
            @foreach($partners as $partner)
            <div class="mx-4 my-2">
                <img loading="lazy" src="{{ asset('assets/images/patners/'.$partner['src']) }}" 
                     alt="{{ $partner['alt'] }}" 
                     style="height: 150px; width: auto;">
            </div>
            @endforeach
        </div>
    </div>
</div>

@endsection