@extends('layouts.web.master')

@section('title', $data->title)
@section('metatag')
<meta name="title" content="Home Internet Packages | Dhaka Fiber Net Ltd.">
<meta name="description" content="{{ $data->meta_description }}">
<meta name="keywords" content="{{ $data->meta_keywords }}" />


<!-- Open Graph general (Facebook, Pinterest & Google+) -->
<meta property="og:title" content="{{ $data->title }} | Dhaka Fiber Net Ltd.">
<meta property="og:description" content="{{ $data->meta_description }}">
<meta property="og:image" content="{{ asset('assets/images/pages/'.$data->image) }}">

<meta property="og:url" content="{{ url()->current() }}">
<meta property="og:site_name" content="Dhaka Fiber Net Ltd">
<meta property="og:locale" content="bd"> 
<meta property="og:type" content="internet service provider">
<!-- Schema.org for Google -->
<meta itemprop="title" content="{{ $data->title }} | Dhaka Fiber Net Ltd.">
<meta itemprop="description" content="{{ $data->meta_description }}">
<meta itemprop="image" content="{{ asset('assets/images/pages/'.$data->image) }}">

<!-- Twitter -->
<meta name="twitter:card" content="{{ $data->title }} | Dhaka Fiber Net Ltd.">
<meta name="twitter:title" content="{{ $data->title }} | Dhaka Fiber Net Ltd.">
<meta name="twitter:description" content="{{ $data->meta_description }}">
<meta name="twitter:site" content="{{ url()->current() }}">
<meta name="twitter:creator" content="@dfnbd.net">
<meta name="twitter:image:src" content="{{ asset('assets/images/pages/'.$data->image) }}">
<!-- Twitter - Product (e-commerce) -->

@endsection

@section('content')


<section class="page-header">
    <div class="page-header__bg"></div>
    <div class="page-header__layer"></div>
    <!-- /.page-header__bg -->
    <div class="container">
        <h2 class="page-header__title bw-split-in-left">{{ $data->title }}</h2><!-- /.page-title -->
        <ul class="ienet-breadcrumb list-unstyled">
            <li><a href="{{ url('/') }}">Home</a></li>
            <li><span>{{ $data->title }}</span></li>
        </ul><!-- /.thm-breadcrumb list-unstyled -->
    </div><!-- /.container -->
</section><!-- /.page-header -->

<section class="blog-details">
    <div class="container">
        <div class="row gutter-y-60 ">
            <div class="col-lg-8 mx-auto">
                <div class="blog-details__content">
                    <div class="blog-details__image">
                        <img src="{{ asset('assets/images/pages/'.$data->image) }}" alt="{{ $data->title }}">
                    </div>
                    <h3 class="blog-details__title">{{ $data->title }}</h3>
                    <p class="blog-details__text">
                        {!! $data->description !!} 
                    </p><!-- /.blog-details__text -->


                </div><!-- /.blog-details -->

            </div><!-- /.col-lg-8 -->

        </div><!-- /.row -->
    </div><!-- /.container -->
</section><!-- /.blog-one blog-one--page -->

@endsection