@extends('layouts.web.master')
@section('content')
        <!-- Search Area Start -->
        <div class="search-wrap">
            <div class="search-inner">
                <i class="fas fa-times search-close" id="search-close"></i>
                <div class="search-cell">
                    <form method="get">
                        <div class="search-field-holder">
                            <input type="search" class="main-search-input" placeholder="Search...">
                        </div>
                    </form>
                </div>
            </div>
        </div>

        <!--<< Breadcrumb Section Start >>-->
        <div class="breadcrumb-wrapper  bg-cover" style="background-image: url('assets/img/breadcrumb.jpg');">
            <div class="container">
                <div class="page-heading">
                    <h1 class="wow fadeInUp" data-wow-delay=".3s">{{ $service->title }}</h1>
                    <ul class="breadcrumb-items wow fadeInUp" data-wow-delay=".5s">
                        <li>
                            <a href="{{ url('/') }}">
                            Home 
                            </a>
                        </li>
                        <li>
                            <i class="fal fa-minus"></i>
                        </li>
                        <li>
                            {{ $service->title }}
                        </li>
                    </ul>
                </div>
            </div>
        </div>

        <!--<< Service Details Section Start >>--> 
        <section class="service-details fix section-padding">
            <div class="container">
                <div class="service-details-wrapper">
                    <div class="row g-5">
                        <div class="col-12 col-lg-8">
                            <div class="service-details-items">
                                <div class="row ">
                                    <div class="col-2 col-lg-8">
                                        <img src="{{ asset('assets/images/services/icon/'.$service->icon) }}" alt="{{ $service->title }}">
                                        <h4>{{ $service->title }}</h4>
                                    </div>
                                </div>
                                
                                <hr>
                                <div class="details-content">
                                    
                                    {!! $service->description !!}

                                </div>
                                
                            </div>
                        </div>
                        <div class="col-12 col-lg-4">
                            <div class="main-sidebar">
                                <div class="single-sidebar-widget">
                                    <div class="wid-title">
                                       <h3>Services</h3>
                                    </div>
                                    <div class="service-category">
                                        @foreach ($cats as $cat)
                                        <a href="{{ route('service',$cat->slug) }}">
                                            {{ $cat->title }}
                                            <i class="fal fa-long-arrow-right"></i>
                                        </a>
                                        @endforeach
                                        
                                        
                                    </div>
                                </div>
                                <div class="single-sidebar-widget">
                                    <div class="wid-title">
                                       <h3>Any Question For Us</h3>
                                    </div>
                                    <form action="#" id="contact-form" class="message-form">
                                        <div class="row g-3">
                                            {{-- <div class="col-lg-12">
                                                <div class="single-form-input">
                                                    <input type="text" placeholder="your name">
                                                </div>
                                            </div>
                                            <div class="col-lg-12">
                                                <div class="single-form-input">
                                                    <input type="email" placeholder="email address">
                                                </div>
                                            </div>
                                            <div class="col-lg-12">
                                                <div class="single-form-input">
                                                    <textarea placeholder="Enter Message"></textarea>
                                                </div>
                                            </div> --}}
                                            <div class="col-lg-12">
                                                <a class="theme-btn" href="{{ route('corporate') }}">
                                                    <span>
                                                        Contact With Us
                                                       <i class="fas fa-chevron-right"></i>
                                                    </span>
                                                </a>
                                            </div>
                                        </div>
                                    </form>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <!--<< Brand Section Start >>-->
        <div class="brand-section-2 fix section-bg-2 mt-0">
            <div class="container">
                <div class="brand-wrapper style-2">
                    <div class="brand-carousel-active-2">
                        <div class="brand-image">
                            <img src="assets/img/brand/01.png" alt="brand-img">
                        </div>
                        <div class="brand-image">
                            <img src="assets/img/brand/01.png" alt="brand-img">
                        </div>
                        <div class="brand-image">
                            <img src="assets/img/brand/01.png" alt="brand-img">
                        </div>
                        <div class="brand-image">
                            <img src="assets/img/brand/01.png" alt="brand-img">
                        </div>
                        <div class="brand-image">
                            <img src="assets/img/brand/01.png" alt="brand-img">
                        </div>
                        <div class="brand-image">
                            <img src="assets/img/brand/01.png" alt="brand-img">
                        </div>
                        <div class="brand-image">
                            <img src="assets/img/brand/01.png" alt="brand-img">
                        </div>
                    </div>
                </div>
            </div>
        </div>

@endsection        