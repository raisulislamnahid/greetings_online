@extends('layouts.web.master')

@section('title','Know More About Us')
@section('metatag')
<meta name="title" content="About Us | Dhaka Fiber Net Ltd.">
<meta name="description" content="Dhaka Fiber Net Ltd. – The best ISP in Dhaka offering high-speed fiber broadband, home Wi-Fi, and corporate internet solutions across Bangladesh.">
<meta name="keywords" content="Dhaka Fiber Net Ltd, bd internet, isp near me, internet service provider, broadband internet near me, best isp in Dhaka, wifi providers near me, broadband Bangladesh, ftp bd net, internet providers near me, isp in Bangladesh, reliable internet Dhaka, fiber optic internet Bangladesh" />

<!-- Open Graph -->
<meta property="og:title" content="About Us | Dhaka Fiber Net Ltd.">
<meta property="og:description" content="Learn more about Dhaka Fiber Net Ltd – your trusted ISP in Bangladesh providing reliable high-speed internet and customer-focused broadband solutions.">
<meta property="og:image" content="{{ asset('assets/images/seo/homeimage.png') }}">
<meta property="og:url" content="{{ url()->current() }}">
<meta property="og:site_name" content="Dhaka Fiber Net Ltd">
<meta property="og:locale" content="en_BD"> 
<meta property="og:type" content="website">

<!-- Schema.org -->
<meta itemprop="title" content="About Us | Dhaka Fiber Net Ltd.">
<meta itemprop="description" content="Dhaka Fiber Net Ltd. – Reliable, high-speed fiber broadband and Wi-Fi services for home and business users in Dhaka and across Bangladesh.">
<meta itemprop="image" content="{{ asset('assets/images/seo/homeimage.png') }}">

<!-- Twitter -->
<meta name="twitter:card" content="summary_large_image">
<meta name="twitter:title" content="About Us | Dhaka Fiber Net Ltd.">
<meta name="twitter:description" content="Connecting Bangladesh through high-speed fiber internet and broadband. Discover why we are the best ISP in Dhaka.">
<meta name="twitter:image:src" content="{{ asset('assets/images/seo/homeimage.png') }}">
@endsection

@section('content')
<section class="page-header">
    <div class="page-header__bg"></div>
    <div class="page-header__layer"></div>
    <div class="container">
        <h2 class="page-header__title bw-split-in-left">About Us</h2>
        <ul class="ienet-breadcrumb list-unstyled">
            <li><a href="{{ url('/') }}">Home</a></li>
            <li><span>About Us</span></li>
        </ul>
    </div>
</section>

<section class="about-two about-two--about-page">
    <div class="container">
        <div class="row">
            <div class="col-xl-6">
                <div class="about-two__image wow fadeInLeft" data-wow-delay="200ms">
                    <div class="about-two__image__one">
                        <img src="{{ asset('assets/images/resources/about-2-1.jpg') }}" alt="Dhaka Fiber Net Ltd.">
                    </div>
                    <div class="about-two__image__border" style="background-image: url(assets/images/shapes/about-2-border.png);"></div>
                    <div class="about-two__image__two">
                        <img src="{{ asset('assets/images/resources/about-2-2.jpg') }}" alt="Dhaka Fiber Net Ltd.">
                    </div>
                    <div class="about-two__image__experiance">
                        <div class="about-two__image__experiance__icon"><i class="icon-medal"></i></div>
                        <h5 class="about-two__image__experiance__number count-box"><span class="count-text" data-stop="17" data-speed="1500"></span>Years</h5>
                        <p class="about-two__image__experiance__text">Working Experience</p>
                    </div>
                </div>
            </div>

            <div class="col-xl-6 wow fadeInRight" data-wow-delay="100ms">
                <div class="about-two__content">
                    <div class="sec-title text-left">
                        <h6 class="sec-title__tagline bw-split-in-right">
                            <span class="sec-title__tagline__left-border"></span>About Our Company<span class="sec-title__tagline__right-border"></span>
                        </h6>
                        <h3 class="sec-title__title bw-split-in-left">Your Trusted <span>Internet Service Provider</span> in Bangladesh</h3>
                    </div>
                    <p class="about-two__content__text">
                        <strong>Dhaka Fiber Net Ltd.</strong> is a leading name in the <strong>Bangladesh internet industry</strong>, 
                        delivering ultra-fast, reliable, and secure <strong>fiber broadband</strong> connections for homes and businesses. 
                        We are dedicated to building a digitally connected Bangladesh with our modern <strong>fiber-optic network</strong>, 
                        exceptional customer service, and innovative technology solutions.  
                        <br><br>
                        With over a decade of experience, we continue to grow as one of the <strong>best ISPs in Dhaka</strong>, 
                        known for our commitment to performance, reliability, and customer satisfaction.
                    </p>

                    <div class="about-two__content__box">
                        <div class="about-two__content__box__icon"><i class="icon-world"></i></div>
                        <h5 class="about-two__content__box__title">Fast & Stable Connectivity</h5>
                        <p class="about-two__content__box__text">
                            Experience lightning-fast and uninterrupted <strong>bd internet</strong> with our state-of-the-art 
                            fiber network built for speed, reliability, and performance.
                        </p>
                    </div>

                    <div class="about-two__content__box">
                        <div class="about-two__content__box__icon"><i class="icon-wifi-router"></i></div>
                        <h5 class="about-two__content__box__title">Free Installation & Support</h5>
                        <p class="about-two__content__box__text">
                            Get hassle-free setup, free installation, and 24/7 customer support from our expert technical team.
                        </p>
                    </div>

                    <div class="about-two__content__user">
                        <div class="about-two__content__user__text">Over <strong>2.5 Lac +</strong> Happy Users</div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Company Overview -->
<section class="company-overview py-5" style="background-color:#f9fafc;">
    <div class="container">
        <div class="sec-title text-center mb-5">
            <h3 class="sec-title__title bw-split-in-left">Our <span>Company Overview</span></h3>
            <p class="text-muted">We are proud to connect thousands of homes and businesses with world-class internet in Bangladesh.</p>
        </div>
        <div class="row text-center">
            <div class="col-md-3 mb-4">
                <div class="p-4 bg-white rounded-3 shadow-sm">
                    <h3 class="fw-bold text-success">99.9%</h3>
                    <p class="text-muted">Network Uptime</p>
                </div>
            </div>
            <div class="col-md-3 mb-4">
                <div class="p-4 bg-white rounded-3 shadow-sm">
                    <h3 class="fw-bold text-success">500+</h3>
                    <p class="text-muted">Corporate Clients</p>
                </div>
            </div>
            <div class="col-md-3 mb-4">
                <div class="p-4 bg-white rounded-3 shadow-sm">
                    <h3 class="fw-bold text-success">24/7</h3>
                    <p class="text-muted">Customer Support</p>
                </div>
            </div>
            <div class="col-md-3 mb-4">
                <div class="p-4 bg-white rounded-3 shadow-sm">
                    <h3 class="fw-bold text-success">64</h3>
                    <p class="text-muted">Service Areas in Bangladesh</p>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Mission & Vision -->
<section class="mission-vision py-5">
    <div class="container">
        <div class="sec-title text-center mb-5">
            <h3 class="sec-title__title bw-split-in-left">Our <span>Mission</span> & <span>Vision</span></h3>
            <p class="text-muted">Empowering Bangladesh through reliable and high-speed internet connectivity.</p>
        </div>
        <div class="row">
            <div class="col-md-6">
                <div class="mission-box p-4 bg-white rounded-3 shadow-sm mb-4">
                    <h4 class="fw-bold text-success mb-3"><i class="fas fa-bullseye"></i> Our Mission</h4>
                    <p>
                        Our mission is to deliver the most dependable and fastest <strong>broadband internet</strong> service in Bangladesh. 
                        We aim to ensure customer happiness through <strong>quality service, 24/7 support</strong>, and constant technological improvement.  
                        We believe that reliable connectivity drives innovation, education, and growth for all.
                    </p>
                    <ul class="list-unstyled mt-3">
                        <li>✔ Provide high-speed internet for all</li>
                        <li>✔ Support Bangladesh’s digital transformation</li>
                        <li>✔ Offer affordable and transparent packages</li>
                        <li>✔ Ensure stable and secure connectivity</li>
                    </ul>
                </div>
            </div>
            <div class="col-md-6">
                <div class="vision-box p-4 bg-white rounded-3 shadow-sm mb-4">
                    <h4 class="fw-bold text-success mb-3"><i class="fas fa-eye"></i> Our Vision</h4>
                    <p>
                        Our vision is to become the <strong>leading ISP in Bangladesh</strong> and a key player in building a 
                        smarter, faster, and digitally empowered nation.  
                        We aim to make <strong>Dhaka Fiber Net Ltd.</strong> a symbol of trust, innovation, and technological excellence.
                    </p>
                    <ul class="list-unstyled mt-3">
                        <li>✔ Expand connectivity to every corner of Bangladesh</li>
                        <li>✔ Build strong digital infrastructure for businesses</li>
                        <li>✔ Empower users with next-generation internet solutions</li>
                        <li>✔ Lead the way in innovation and customer care</li>
                    </ul>
                </div>
            </div>
        </div>
    </div>
</section>

{{-- <section class="faq-one">
    <div class="container">
        <div class="row">
            <div class="col-lg-6">
                <div class="faq-one__accordion ienet-accrodion" data-grp-name="ienet-accrodion">
                    <div class="accrodion">
                        <div class="accrodion-title">
                            <h4>
                                <span class="accrodion-title__icon"></span><!-- /.accrodion-title__icon -->
                                What is broadband internet?
                            </h4>
                        </div><!-- /.accordian-title -->
                        <div class="accrodion-content">
                            <div class="inner">
                                <p>
                                    Bring to the table win-win survival strategies to ensure proactive domination. At the end of the day, going forward,
                                    a new normal that has evolved from generation X is on the
                                </p>
                            </div><!-- /.accordian-content -->
                        </div>
                    </div><!-- /.accordian-item -->
                    <div class="accrodion active">
                        <div class="accrodion-title">
                            <h4>
                                <span class="accrodion-title__icon"></span><!-- /.accrodion-title__icon -->
                                How does broadband internet work?
                            </h4>
                        </div><!-- /.accordian-title -->
                        <div class="accrodion-content">
                            <div class="inner">
                                <p>
                                    Bring to the table win-win survival strategies to ensure proactive domination. At the end of the day, going forward,
                                    a new normal that has evolved from generation X is on the
                                </p>
                            </div><!-- /.accordian-content -->
                        </div>
                    </div><!-- /.accordian-item -->
                    <div class="accrodion">
                        <div class="accrodion-title">
                            <h4>
                                <span class="accrodion-title__icon"></span><!-- /.accrodion-title__icon -->
                                What is the difference between upload and download speeds?
                            </h4>
                        </div><!-- /.accordian-title -->
                        <div class="accrodion-content">
                            <div class="inner">
                                <p>
                                    Bring to the table win-win survival strategies to ensure proactive domination. At the end of the day, going forward,
                                    a new normal that has evolved from generation X is on the
                                </p>
                            </div><!-- /.accordian-content -->
                        </div>
                    </div><!-- /.accordian-item -->
                    <div class="accrodion">
                        <div class="accrodion-title">
                            <h4>
                                <span class="accrodion-title__icon"></span><!-- /.accrodion-title__icon -->
                                What factors can affect broadband speed?
                            </h4>
                        </div><!-- /.accordian-title -->
                        <div class="accrodion-content">
                            <div class="inner">
                                <p>
                                    Bring to the table win-win survival strategies to ensure proactive domination. At the end of the day, going forward,
                                    a new normal that has evolved from generation X is on the
                                </p>
                            </div><!-- /.accordian-content -->
                        </div>
                    </div><!-- /.accordian-item -->
                </div>
            </div><!-- /.col-lg-6 -->
            <div class="col-lg-6">
                <div class="faq-one__content">
                    <div class="sec-title text-left">

                        <h6 class="sec-title__tagline bw-split-in-right"><span class="sec-title__tagline__left-border"></span>frequently asked questions<span class="sec-title__tagline__right-border"></span></h6><!-- /.sec-title__tagline -->

                        <h3 class="sec-title__title bw-split-in-left">Why Should <span>Work</span> With Us</h3><!-- /.sec-title__title -->
                    </div><!-- /.sec-title -->
                    <!-- section-title -->
                    <div class="faq-one__content__box">
                        <div class="faq-one__content__box__icon"><i class="icon-wifi-router"></i></div>
                        <h5 class="faq-one__content__box__title">100% free installation</h5>
                        <p class="faq-one__content__box__text">
                            Nulla facilisi. Pellentesque imperdiet,<br> sem et commodo interdum, justo velit.
                        </p>
                    </div>
                    <div class="faq-one__video" style="background-image: url(assets/images/resources/faq-1-video.jpg);">
                        <a href="https://www.youtube.com/watch?v=h9MbznbxlLc" class="video-popup">
                            <i class="fa fa-play"></i>
                            <i class="ripple"></i>
                        </a>
                    </div>
                </div><!-- /.faq-one__contact -->
            </div><!-- /.col-lg-6 -->
        </div><!-- /.row -->
    </div><!-- /.container -->
</section><!-- /.faq-one-accordion --> --}}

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
            <!-- /.owl-slide-item-->
            <!-- /.owl-slide-item-->
            <!-- /.owl-slide-item-->
            <!-- /.owl-slide-item-->
            <!-- /.owl-slide-item-->
            <h3 class="sec-title__title" style="text-align: center;">Our <span>Partners</span></h3> 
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
