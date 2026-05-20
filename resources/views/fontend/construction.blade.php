@extends('layouts.web.master')
@php
    $meta = App\Models\SiteSeo::where('page','home')->first();
@endphp 
@section('title', 'This page is under construction' )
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

<div class="error-section fix section-padding">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-lg-8">
                <div class="error-items text-center">
                    <a href="{{ url('/') }}" class="theme-btn wow fadeInUp" data-wow-delay=".5s" style="visibility: visible; animation-delay: 0.5s; animation-name: fadeInUp;">
                        <span>Back To Home<i class="fas fa-chevron-right"></i></span>
                    </a>
                    <div class="error-image wow fadeInUp" data-wow-delay=".3s" style="visibility: visible; animation-delay: 0.3s; animation-name: fadeInUp;">
                        <img src="{{ asset('assets/img/54656562.png') }} " alt="img">
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

@endsection