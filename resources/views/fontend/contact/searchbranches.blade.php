@extends('layouts.web.master')
@section('title','Search regults for brunches')
@section('metatag')
<meta name="title" content="Home Internet Packages | Dhaka Fiber Net Ltd.">
<meta name="description" content="Dhaka Fiber Net Ltd: Reliable, high-speed fiber-optic internet in Dhaka. Affordable plans, seamless connectivity, and 24/7 support for homes and businesses">
<meta name="keywords" content="Dhaka Fiber Net Ltd,Best ISP in Dhaka, High-speed internet provider Dhaka, Unlimited fiber internet plans, Affordable home internet Dhaka, Reliable business internet service, Fast broadband in Dhaka, Dhaka internet deals 2024, Fiber-optic internet provider, 24/7 internet support Dhaka, Wi-Fi solutions for home and office" />


<!-- Open Graph general (Facebook, Pinterest & Google+) -->
<meta property="og:title" content="Search regults for brunches | Dhaka Fiber Net Ltd.">
<meta property="og:description" content="Dhaka Fiber Net Ltd: Reliable, high-speed fiber-optic internet in Dhaka. Affordable plans, seamless connectivity, and 24/7 support for homes and businesses">
<meta property="og:image" content="{{ asset('assets/images/seo/homeimage.png') }}">

<meta property="og:url" content="{{ url()->current() }}">
<meta property="og:site_name" content="Dhaka Fiber Net Ltd">
<meta property="og:locale" content="bd"> 
<meta property="og:type" content="internet service provider">
<!-- Schema.org for Google -->
<meta itemprop="title" content="Search regults for brunches | Dhaka Fiber Net Ltd.">
<meta itemprop="description" content="Dhaka Fiber Net Ltd: Reliable, high-speed fiber-optic internet in Dhaka. Affordable plans, seamless connectivity, and 24/7 support for homes and businesses">
<meta itemprop="image" content="{{ asset('assets/images/seo/homeimage.png') }}">

<!-- Twitter -->
<meta name="twitter:card" content="Search regults for brunches | Dhaka Fiber Net Ltd.">
<meta name="twitter:title" content="Search regults for brunches | Dhaka Fiber Net Ltd.">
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
        <h2 class="page-header__title bw-split-in-left">Branches</h2>
        <ul class="ienet-breadcrumb list-unstyled">
            <li><a href="{{ url('/') }}">Home</a></li>
            <li><span>Our Branches</span></li>
        </ul>
    </div><!-- /.container -->
</section><!-- /.page-header -->

<section class="branches mt_95 xs_mt_75">
    <div class="container">
        <div class="row">
            @if ($branches->isEmpty())

            <div class="col-xl-12 col-lg-6 col-md-6 wow fadeInUp justify-content-center pt-5 mt-5" data-wow-delay=".3s" style="visibility: visible; animation-delay: 0.3s; animation-name: fadeInUp;    " >

                <h3 style="text-align: center" >

                    Sorry! Branch not found . View our branches <br> 

                    <a href="{{ url('/branches') }}" class="theme-btn  wow fadeInUp" style="visibility: visible; animation-name: fadeInUp;"><span>Our Branches<i class="fas fa-chevron-right"></i></span></a>

                </h3>


            </div>        


            @else
            @foreach ($branches as $branche)
            <div class="col-xl-4 col-sm-6 col-lg-4 wow fadeInUp justify-content-center">
                <div class="single_branch">
                    <div class="single_branch_img">
                        <img src="{{ asset('assets/images/branches/89566.png') }}" alt="{{ $branche->company_name }}" class="img-fluid w-100">
                    </div>
                    <div class="single_branch_text">
                        <a class="title" href="#">{{ str_replace('Dhaka Fiber Net Ltd.', '', str_replace('(', '', str_replace(')', '', \Illuminate\Support\Str::limit($branche->company_name, 44, $end='') )))  }}</a>

                        @foreach(explode(',', $branche->phone) as $mobile) 
                                <a class="call_mail call" href="callto:{{$mobile}}"> {{$mobile}}</a>  @break
                        @endforeach

                        <a class="call_mail mail" href="mailto:{{ $branche->email }}">  {{ $branche->email }}</a>
                        <a class="common_btn" href="#" data-bs-toggle="modal" data-bs-target="#branch{{ $branche->id }}">See More
                            <i class="fa fa-angle-right" aria-hidden="true"></i></a>
                    </div>
                </div>
            </div>

            <!-- BRANCH POPUT START -->
            {{-- <div class="branch_popup cart_popup"> --}}
                <div class="modal fade" id="branch{{ $branche->id }}" tabindex="-1" aria-hidden="true">
                    <div class="modal-dialog modal-dialog-centered">
                        <div class="modal-content">
                            <div class="modal-body">
                                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"><i class="fas fa-close"></i></button>
                                <div class="branch_popup_img">
                                    <img src="{{ asset('assets/images/branches/5656.jpeg') }}" alt="menu" class="img-fluid w-100">
                                </div>
                                <div class="branch_popup_text">
                                    <a href="#" class="title">{{ str_replace('Dhaka Fiber Net Ltd.', '', str_replace('(', '', str_replace(')', '', \Illuminate\Support\Str::limit($branche->company_name, 44, $end='') )))  }}</a>
                                    {{-- <p class="description">There are many variations of passages of Lorem Ipsum available, but
                                        the majority have suffered alteration in some form by injected humour.or randomised
                                        words.</p> --}}


                                    @foreach(explode(',', $branche->phone) as $mobile) 
                                    <a class="branch_call_mail" href="callto:{{$mobile}}"><i class="fas fa-phone-alt"></i>  {{$mobile}}</a> 
                                    @endforeach    
                                    <a class="branch_call_mail" href="mailto:{{ $branche->email }}"><i
                                            class="fas fa-envelope"></i>{{ $branche->email }}</a>
                                    <p class="branch_call_mail"><i class="fas fa-map-marker-alt"></i>
                                        {{ $branche->address }}
                                    </p>

                                </div>
                                @if (!empty($branche->google_map))
                                <div class="branch_popup_map">
                                    <iframe
                                        src="{{ $branche->google_map }}"
                                        width="600" height="450" style="border:0;" allowfullscreen="" loading="lazy"
                                        referrerpolicy="no-referrer-when-downgrade"></iframe>
                                </div>
                                @endif
                            </div>
                        </div>
                    </div>
                </div>
            {{-- </div> --}}


            @endforeach
            @endif
        </div>
        <div class="row">
            <div class="col-xl-12 col-lg-6 col-md-6 wow fadeInUp justify-content-center pt-5 mt-5" data-wow-delay=".3s" style="visibility: visible; animation-delay: 0.3s; animation-name: fadeInUp;    " >

                <h3 style="text-align: center" >

                    View our branches <br> 

                    <a href="{{ url('/branches') }}" class="theme-btn  wow fadeInUp" style="visibility: visible; animation-name: fadeInUp;"><span>Our Branches<i class="fas fa-chevron-right"></i></span></a>

                </h3>

            </div>
        </div>
    </div>
</section>


@endsection
