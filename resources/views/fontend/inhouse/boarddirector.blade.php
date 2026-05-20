@extends('layouts.web.master')
@section('title','Board of Directors')
@section('metatag')
<meta name="title" content="Board of Directors | Dhaka Fiber Net Ltd.">
<meta name="description" content="Dhaka Fiber Net Ltd: Reliable, high-speed fiber-optic internet in Dhaka. Affordable plans, seamless connectivity, and 24/7 support for homes and businesses">
<meta name="keywords" content="Dhaka Fiber Net Ltd,Best ISP in Dhaka, High-speed internet provider Dhaka, Unlimited fiber internet plans, Affordable home internet Dhaka, Reliable business internet service, Fast broadband in Dhaka, Dhaka internet deals 2024, Fiber-optic internet provider, 24/7 internet support Dhaka, Wi-Fi solutions for home and office" />


<!-- Open Graph general (Facebook, Pinterest & Google+) -->
<meta property="og:title" content="Board of Directors | Dhaka Fiber Net Ltd.">
<meta property="og:description" content="Dhaka Fiber Net Ltd: Reliable, high-speed fiber-optic internet in Dhaka. Affordable plans, seamless connectivity, and 24/7 support for homes and businesses">
<meta property="og:image" content="{{ asset('assets/images/seo/homeimage.png') }}">

<meta property="og:url" content="{{ url()->current() }}">
<meta property="og:site_name" content="Dhaka Fiber Net Ltd">
<meta property="og:locale" content="bd"> 
<meta property="og:type" content="internet service provider">
<!-- Schema.org for Google -->
<meta itemprop="title" content="Board of Directors | Dhaka Fiber Net Ltd.">
<meta itemprop="description" content="Dhaka Fiber Net Ltd: Reliable, high-speed fiber-optic internet in Dhaka. Affordable plans, seamless connectivity, and 24/7 support for homes and businesses">
<meta itemprop="image" content="{{ asset('assets/images/seo/homeimage.png') }}">

<!-- Twitter -->
<meta name="twitter:card" content="Board of Directors | Dhaka Fiber Net Ltd.">
<meta name="twitter:title" content="Board Directors | Dhaka Fiber Net Ltd.">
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
        <h2 class="page-header__title bw-split-in-left">Board of Directors</h2><!-- /.page-title -->
        <ul class="ienet-breadcrumb list-unstyled">
            <li><a href="{{ url('/') }}">Home</a></li>
            <li><span>Board of Directors</span></li>
        </ul><!-- /.thm-breadcrumb list-unstyled -->
    </div><!-- /.container -->
</section><!-- /.page-header -->

<section class="team-one">
    <div class="container">
        <div class="row gutter-y-30">
            @foreach ($directors as $director)
            <div class="col-md-6 col-lg-4">
                <div class="team-one__item wow fadeInUp" data-wow-delay="00ms" style="--accent-color: #79A832;">
                    {{-- <div class="team-one__item__shape" style="background-image: url(assets/images/shapes/team-1-shape-1.png);"></div> --}}
                    <div class="team-one__item__images">
                        <img id="product-preview" src="{{ asset('assets/images/directors/'.$director->image) }}" alt="{{ $director->name }}">
                    </div><!-- /.team-one__item__image -->
                    <div class="team-one__item__content">
                        
                        <h3 class="team-one__item__title">
                            <a href="{{ route('aboutpage.directorDetails',$director->slug) }}">{{ $director->name }}</a>
                        </h3><!-- /.team-one__item__title -->
                        <p class="team-one__item__designation">{{ $director->designation }}</p><!-- /.team-one__item__designation -->
                    </div><!-- /.team-card__content -->
                </div><!-- /.team-one__item -->
            </div><!-- /.col-md-6 col-lg-4 -->
            @endforeach
        </div><!-- /.row -->
    </div><!-- /.container -->
</section><!-- /.team-one -->




@endsection

@section('script')
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>

<script>
$(document).ready(function () {
    const colorThief = new ColorThief();

    $('#product-upload').on('change', function (event) {
        const file = event.target.files[0];
        const reader = new FileReader();

        reader.onload = function (e) {
            const img = $('#product-preview');
            img.attr('src', e.target.result);
            img.show();

            img.on('load', function () {
                try {
                    const color = colorThief.getColor(img[0]); // [r, g, b]
                    const rgbColor = 'rgb(' + color[0] + ',' + color[1] + ',' + color[2] + ')';

                    img.css('border', '5px solid ' + rgbColor);
                } catch (err) {
                    console.error('Error extracting color:', err);
                    img.css('border', '5px solid gray'); // fallback
                }
            });

            if (img[0].complete) {
                img.trigger('load');
            }
        };

        if (file) {
            reader.readAsDataURL(file);
        }
    });
});
</script>
@endsection