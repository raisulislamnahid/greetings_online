@extends('layouts.web.master')
@php
    $meta = App\Models\SiteSeo::where('page','branch')->first();
@endphp 

@section('title' , $meta->name)
@section('metatag')

<meta name="title" content="{{ $meta->name }} | Dhaka Fiber Net Ltd.">
<meta name="description" content="{{ $meta->description }}">
<meta name="keywords" content="{{ $meta->keywords }}" />


<!-- Open Graph general (Facebook, Pinterest & Google+) -->
<meta property="og:title" content="{{ $meta->title }} | Dhaka Fiber Net Ltd.">
<meta property="og:description" content="{{ $meta->description }}">
<meta property="og:image" content="{{ asset('assets/images/seo/'. $meta->image ) }}">

<meta property="og:url" content="{{ url()->current() }}">
<meta property="og:site_name" content="Dhaka Fiber Net Ltd">
<meta property="og:locale" content="bd"> 
<meta property="og:type" content="internet service provider">
<!-- Schema.org for Google -->
<meta itemprop="title" content="{{ $meta->title }} | Dhaka Fiber Net Ltd.">
<meta itemprop="description" content="{{ $meta->description }}">
<meta itemprop="image" content="{{ asset('assets/images/seo/'. $meta->image) }}">

<!-- Twitter -->
<meta name="twitter:card" content="{{ $meta->title }} | Dhaka Fiber Net Ltd.">
<meta name="twitter:title" content="{{ $meta->title }} | Dhaka Fiber Net Ltd.">
<meta name="twitter:description" content="{{ $meta->description }}">
<meta name="twitter:site" content="{{ url()->current() }}">
<meta name="twitter:creator" content="@dfnbd.net">
<meta name="twitter:image:src" content="{{ asset('assets/images/seo/'. $meta->image) }}">
<!-- Twitter - Product (e-commerce) -->

@endsection
@section('content')

<section class="contact-main-area fix pt-5 pb-5">
    <div class="container ">
        <div class="contact-main-wrapper">
            <div class="row g-4 d-flex align-items-center justify-content-center">

                <div class="col-lg-8">

                    

                    <div class="contact-content">

                        <div class="news-card-items " >
                            <div class="news-image bg-cover" style="background-image: url('{{ asset('assets/img/contact.jpg') }}'); max-width:100%!important;"></div>
                            <div class="news-content">

                                <h2 class="wow fadeInUp" data-wow-delay=".3s" style="visibility: visible; animation-delay: 0.3s; animation-name: fadeInUp;">{{ str_replace('Dhaka Fiber Net Ltd.', '', str_replace('(', '', str_replace(')', '', \Illuminate\Support\Str::limit( $branch->name, 44, $end='') )))  }} </h2>
                            </div>
                        </div>

                        {{-- <div class="contact-image wow fadeInUp" data-wow-delay=".4s" style="visibility: visible; animation-delay: 0.4s; animation-name: fadeInUp;">
                            <img src="{{ asset('assets/img/contact.jpg') }} " alt="{{ $branch->name }}">
                            
                        </div> --}}
                        {{-- <div class="section-title mb-2">
                            <h2 class="wow fadeInUp" data-wow-delay=".3s" style="visibility: visible; animation-delay: 0.3s; animation-name: fadeInUp;">{{ str_replace('Dhaka Fiber Net Ltd.', '', str_replace('(', '', str_replace(')', '', \Illuminate\Support\Str::limit( $branch->name, 44, $end='') )))  }} </h2>
                        </div> --}}
                        <div class="row g-4 mt-3">
                            <div class="col-lg-12 wow fadeInUp " data-wow-delay=".3s" style="visibility: visible; animation-delay: 0.3s; animation-name: fadeInUp;">
                                <div class="info-items">
                                    <div class="icon">
                                        <i class="fas fa-map-marker-alt"></i>
                                    </div>
                                    <div class="content">
                                        <h5>Address</h5>
                                        <p>
                                            {{ $branch->address }} 
                                        </p>
                                    </div>
                                </div>
                            </div>
                            <div class="col-lg-6 wow fadeInUp" data-wow-delay=".5s" style="visibility: visible; animation-delay: 0.5s; animation-name: fadeInUp;">
                                <div class="info-items">
                                    <div class="icon">
                                        <i class="far fa-phone"></i>
                                    </div>
                                    <div class="content">
                                        <h5>Call 24/7 </h5>
                                       
                                        @foreach(explode(',', $branch->phone) as $mobile) 
                                            <a href="callto:{{ $mobile }}"> {{$mobile}}</a>  <br>
                                        @endforeach
                                    </div>
                                </div>
                            </div>
                            <div class="col-lg-6 wow fadeInUp" data-wow-delay=".7s" style="visibility: visible; animation-delay: 0.7s; animation-name: fadeInUp;">
                                <div class="info-items">
                                    <div class="icon">
                                        <i class="fal fa-envelope"></i>
                                    </div>
                                    <div class="content">
                                        <h5>Email</h5>
                                        <a href="mailto:{{ $branch->email }}" class="link">{{ $branch->email }}</a>
                                    </div>
                                </div>
                            </div>
                        </div>

                    </div>
                </div>
                <div class="col-lg-8 d-flex align-items-center justify-content-center">
                    <a href="{{ route('contact.branches') }}" class="theme-btn">See Other Branches</a>
                </div>
                <div class="col-lg-8 pt-5">
                    <div class="map-section">
                        <div class="google-map wow fadeInUp" data-wow-delay=".7s" style="visibility: visible; animation-delay: 0.7s; animation-name: fadeInUp;">
                            @if (!empty($branch->google_map))
                            <iframe src="{{ $branch->google_map }}" width="100%" height="300" style="border:0;" allowfullscreen="" loading="lazy" referrerpolicy="no-referrer-when-downgrade"></iframe>
                        @endif
                        </div>
                    </div>
                </div>


            </div>
        </div>
    </div>
</section>



@endsection