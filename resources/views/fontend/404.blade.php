@extends('layouts.web.master')
@php
    $meta = App\Models\SiteSeo::where('page','home')->first();
@endphp 
@section('title', $meta->title )
@section('metatag')
<meta name="title" content="{{ $meta->title }} | Dhaka Fiber Net Ltd.">
<meta name="description" content="{{ $meta->description }}">
<meta name="keywords" content="{{ $meta->keywords }}" />


<!-- Open Graph general (Facebook, Pinterest & Google+) -->
<meta property="og:title" content="{{ $meta->title }} | Dhaka Fiber Net Ltd.">
<meta property="og:description" content="{{ $meta->description }}">
<meta property="og:image" content="{{ asset('assets/images/seo/'.$meta->image ) }}">

<meta property="og:url" content="{{ url()->current() }}">
<meta property="og:site_name" content="Dhaka Fiber Net Ltd">
<meta property="og:locale" content="bd"> 
<meta property="og:type" content="internet service provider">
<!-- Schema.org for Google -->
<meta itemprop="title" content="{{ $meta->title }} | Dhaka Fiber Net Ltd.">
<meta itemprop="description" content="{{ $meta->description }}">
<meta itemprop="image" content="{{ asset('assets/images/seo/'.$meta->image) }}">

<!-- Twitter -->
<meta name="twitter:card" content="{{ $meta->title }} | Dhaka Fiber Net Ltd.">
<meta name="twitter:title" content="{{ $meta->title }} | Dhaka Fiber Net Ltd.">
<meta name="twitter:description" content="{{ $meta->description }}">
<meta name="twitter:site" content="{{ url()->current() }}">
<meta name="twitter:creator" content="@dfnbd.net">
<meta name="twitter:image:src" content="{{ asset('assets/images/seo/'.$meta->image) }}">
<!-- Twitter - Product (e-commerce) -->

@endsection

@section('content')
<section class="page-header">
    <div class="page-header__bg"></div>
    <div class="page-header__layer"></div>
    <div class="container">
        <h2 class="page-header__title bw-split-in-left">Page Not Found</h2>
        <ul class="ienet-breadcrumb list-unstyled">
            <li><a href="{{ url('/') }}">Home</a></li>
            <li><span>404</span></li>
        </ul>
    </div>
</section>
{{-- <div class="error-section fix section-padding">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-lg-8">
                <div class="error-items text-center">
                    <a href="{{ url('/') }}" class="theme-btn wow fadeInUp" data-wow-delay=".5s" style="visibility: visible; animation-delay: 0.5s; animation-name: fadeInUp;">
                        <span>Back To Home<i class="fas fa-chevron-right"></i></span>
                    </a>
                    <div class="error-image wow fadeInUp" data-wow-delay=".3s" style="visibility: visible; animation-delay: 0.3s; animation-name: fadeInUp;">
                        <img src="{{ asset('assets/img/error.png') }} " alt="img">
                    </div>
                </div>
            </div>
        </div>
    </div>
</div> --}}

<section class="error-404">
    <div class="container">
        <div class="row">
            <div class="col-lg-7 wow fadeInLeft animated" data-wow-delay="100ms" style="visibility: visible; animation-delay: 100ms; animation-name: fadeInLeft;">
                <div class="error-404__image">
                    <img src="{{ asset('assets/images/shapes/404.png') }} " alt="404">
                </div>
            </div>
            <div class="col-lg-5 d-flex align-items-center wow fadeInUp animated" data-wow-delay="300ms" style="visibility: visible; animation-delay: 300ms; animation-name: fadeInUp;">
                <div class="error-404__content">
                    <h2 class="error-404__title">404</h2><!-- /.error-404__title -->
                    <h3 class="error-404__sub-title">Page Not Found</h3><!-- /.error-404__title -->
                    <p class="error-404__text">
                        Neque porro est qui dolorem ipsum quia quaed inventor veritatis et quasi architecto beatae vitae dicta sunt explicabo. Aelltes port lacus quis enim
                    </p><!-- /.error-404__text -->
                    <a href="{{ URL::previous() }}" class="ienet-btn"><span>Return Back</span></a>
                </div>
            </div>
        </div>
    </div><!-- /.container -->
</section>

@endsection