@extends('layouts.web.master')
@section('title', $director->name)

@section('metatag')
<meta name="title" content="{{ $director->name }} | Dhaka Fiber Net Ltd.">
<meta name="description" content="Dhaka Fiber Net Ltd: Reliable, high-speed fiber-optic internet in Dhaka. Affordable plans, seamless connectivity, and 24/7 support for homes and businesses">
<meta name="keywords" content="Dhaka Fiber Net Ltd,Best ISP in Dhaka, High-speed internet provider Dhaka, Unlimited fiber internet plans, Affordable home internet Dhaka, Reliable business internet service, Fast broadband in Dhaka, Dhaka internet deals 2024, Fiber-optic internet provider, 24/7 internet support Dhaka, Wi-Fi solutions for home and office" />


<!-- Open Graph general (Facebook, Pinterest & Google+) -->
<meta property="og:title" content="{{ $director->name }} | Dhaka Fiber Net Ltd.">
<meta property="og:description" content="Dhaka Fiber Net Ltd: Reliable, high-speed fiber-optic internet in Dhaka. Affordable plans, seamless connectivity, and 24/7 support for homes and businesses">
<meta property="og:image" content="{{ asset('assets/images/seo/homeimage.png') }}">

<meta property="og:url" content="{{ url()->current() }}">
<meta property="og:site_name" content="Dhaka Fiber Net Ltd">
<meta property="og:locale" content="bd"> 
<meta property="og:type" content="internet service provider">
<!-- Schema.org for Google -->
<meta itemprop="title" content="{{ $director->name }} | Dhaka Fiber Net Ltd.">
<meta itemprop="description" content="Dhaka Fiber Net Ltd: Reliable, high-speed fiber-optic internet in Dhaka. Affordable plans, seamless connectivity, and 24/7 support for homes and businesses">
<meta itemprop="image" content="{{ asset('assets/images/seo/homeimage.png') }}">

<!-- Twitter -->
<meta name="twitter:card" content="{{ $director->name }} | Dhaka Fiber Net Ltd.">
<meta name="twitter:title" content="{{ $director->name }} | Dhaka Fiber Net Ltd.">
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
        <h2 class="page-header__title bw-split-in-left">{{ $director->name }}</h2><!-- /.page-title -->
        <ul class="ienet-breadcrumb list-unstyled">
            <li><a href="{{ url('/board-of-director') }}">Board Directors</a></li>
            <li><span>{{ $director->name }}</span></li>
        </ul><!-- /.thm-breadcrumb list-unstyled -->
    </div><!-- /.container -->
</section><!-- /.page-header -->

<section class="team-details">
    <div class="container">
        <div class="team-details__inner">
            <div class="team-details__inner__bg" style="background-image: url(assets/images/shapes/team-details-inner-bg.png);"></div>
            <div class="row gutter-y-30">
                <div class="col-lg-4">
                    <div class="team-details__image">
                        <img src="{{ asset('assets/images/directors/'.$director->image) }}" alt="{{ $director->name }}">
                        <div class="team-details__social">
                            @if (!empty($director->facebook))
                            <a href="{{ $director->facebook }}">
                                <i class="fab fa-facebook-f" aria-hidden="true"></i>
                                <span class="sr-only">Facebook</span>
                            </a>
                            @endif
                            @if (!empty($director->Twitter))
                            <a href="{{ $director->Twitter }}">
                                <i class="fab fa-twitter" aria-hidden="true"></i>
                                <span class="sr-only">Twitter</span>
                            </a>
                            @endif
                            @if (!empty($director->linkedin))
                            <a href="{{ $director->linkedin }}">
                                <i class="fab fa-linkedin" aria-hidden="true"></i>
                                <span class="sr-only">Linkedin</span>
                            </a>
                            @endif
                        </div><!-- /.team-details__social -->
                    </div><!-- /.team-details__image -->
                </div><!-- /.col-lg-6 -->
                <div class="col-lg-8">
                    <div class="team-details__content">
                        <h3 class="team-details__title">
                            {{ $director->name }} <br>
                            {{ $director->designation }}
                        </h3><!-- /.team-details__title -->
                        <!-- /.team-details__designation -->
                        <p class="team-details__text">
                            {!! $director->description !!}
                        </p>
                        <!-- /.team-details__text -->
                        <ul class="list-unstyled team-details__list">
                            <li>
                                <div class="team-details__list__icon"><span class="icon-telephone"></span></div>
                                <a href="tel:09611688988">09611688988</a>
                            </li>
                            <li>
                                <div class="team-details__list__icon"><span class="icon-mail"></span></div>
                                <a href="mailto:{{ $director->email }}">{{ $director->email }}</a>
                            </li>
                            {{-- <li>
                                <div class="team-details__list__icon"><span class="icon-maps-and-flags"></span></div>
                                89/2, West Panthapath, Haque Chamber,Suit # 10-B & C, Dhaka-1215
                            </li> --}}
                        </ul><!-- /.list-unstyled team-details__list -->
                    </div><!-- /.team-details__content -->
                </div><!-- /.col-lg-6 -->
            </div><!-- /.row -->
        </div><!-- /.team-details__inner -->
    </div><!-- /.container -->
</section><!-- /.team-details -->

{{-- <section class="team-details-info">
    <div class="container">
        <h3 class="team-details-info__title">Personal Information</h3><!-- /.team-details-info__title -->
        <p class="team-details-info__text">
            onsectetur dui vitae convallis. Aliquam posuere vitae enim vitae pulvinar. Pellentesque sit amet luctus ante, ut elementum nisl.
            Ut at ornare dui. In cursus hendrerit pulvinar. Sed consectetur elit leo. Curabitur pellentesque ultrices odio eu pellentesque.
            Phasellus eget ligula leo. Donec ex eros, tristique ac sollicitudin eu, congue id sem. Sed sit amet elementum velit, lacinia
            sollicitudin dolor.
        </p><!-- /.team-details-info__text -->
        <p class="team-details-info__text">
            There are many variations of passages of Lorem Ipsum available, but the majority have suffered alteration in some form, by injected
            humour, or randomised words which don't look even slightly believable. If you are going to use a passage of Lorem Ipsum, you need to
            be sure there isn't anything embarrassing hidden in the middle of text. All the Lorem Ipsum generators on the Internet tend to repeat
            predefined chunks as necessary,
        </p><!-- /.team-details-info__text -->
        <div class="team-details-info__area">
            <h3 class="team-details-info__title">Personal skills</h3><!-- /.team-details-info__title -->
            <div class="row">
                <div class="col-md-6 col-lg-6">
                    <div class="team-details-info__progress">
                        <h4 class="team-details-info__progress__title">wifi setup</h4>
                        <div class="team-details-info__progress__bar">
                            <div class="team-details-info__progress__inner count-bar" data-percent="80%">
                                <div class="team-details-info__progress__number count-text">80%</div>
                            </div>
                        </div>
                    </div><!-- /.skills-item -->
                </div>
                <div class="col-md-6 col-lg-6">
                    <div class="team-details-info__progress">
                        <h4 class="team-details-info__progress__title">fiber cable line</h4>
                        <div class="team-details-info__progress__bar">
                            <div class="team-details-info__progress__inner count-bar" data-percent="60%">
                                <div class="team-details-info__progress__number count-text">60%</div>
                            </div>
                        </div>
                    </div><!-- /.skills-item -->
                </div>
                <div class="col-md-6 col-lg-6">
                    <div class="team-details-info__progress">
                        <h4 class="team-details-info__progress__title">cyber security</h4>
                        <div class="team-details-info__progress__bar">
                            <div class="team-details-info__progress__inner count-bar" data-percent="70%">
                                <div class="team-details-info__progress__number count-text">70%</div>
                            </div>
                        </div>
                    </div><!-- /.skills-item -->
                </div>
                <div class="col-md-6 col-lg-6">
                    <div class="team-details-info__progress">
                        <h4 class="team-details-info__progress__title">smart data connectivity</h4>
                        <div class="team-details-info__progress__bar">
                            <div class="team-details-info__progress__inner count-bar" data-percent="90%">
                                <div class="team-details-info__progress__number count-text">90%</div>
                            </div>
                        </div>
                    </div><!-- /.skills-item -->
                </div>
            </div>
            <p class="team-details-info__text">
                onsectetur dui vitae convallis. Aliquam posuere vitae enim vitae pulvinar. Pellentesque sit amet luctus ante, ut elementum nisl.
                Ut at ornare dui. In cursus hendrerit pulvinar. Sed consectetur elit leo. Curabitur pellentesque ultrices odio eu pellentesque.
                Phasellus eget ligula leo. Donec ex eros, tristique ac sollicitudin eu, congue id sem. Sed sit amet elementum velit, lacinia
                sollicitudin dolor.
            </p><!-- /.team-details-info__text -->
        </div>
    </div><!-- /.container -->
</section><!-- /.team-details-info --> --}}



@endsection