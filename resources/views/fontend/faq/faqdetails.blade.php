@extends('layouts.web.master')
@php
    $meta = App\Models\SiteSeo::where('page','faq')->first();
@endphp 
@section('title', $question->question)
@section('metatag')
<meta name="title" content="Home Internet Packages | Dhaka Fiber Net Ltd.">
<meta name="description" content="{{ $meta->description }}">
<meta name="keywords" content="{{ $meta->keywords }}" />


<!-- Open Graph general (Facebook, Pinterest & Google+) -->
<meta property="og:title" content="{{ $question->question }} | Dhaka Fiber Net Ltd.">
<meta property="og:description" content="{{ $meta->description }}">
<meta property="og:image" content="{{ asset('assets/images/seo/homeimage.png') }}">

<meta property="og:url" content="{{ url()->current() }}">
<meta property="og:site_name" content="Dhaka Fiber Net Ltd">
<meta property="og:locale" content="bd"> 
<meta property="og:type" content="internet service provider">
<!-- Schema.org for Google -->
<meta itemprop="title" content="{{ $question->question }} | Dhaka Fiber Net Ltd.">
<meta itemprop="description" content="{{ $meta->description }}">
<meta itemprop="image" content="{{ asset('assets/images/seo/homeimage.png') }}">

<!-- Twitter -->
<meta name="twitter:card" content="{{ $question->question }} | Dhaka Fiber Net Ltd.">
<meta name="twitter:title" content="{{ $question->question }} | Dhaka Fiber Net Ltd.">
<meta name="twitter:description" content="{{ $meta->description }}">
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
        <h2 class="page-header__title bw-split-in-left">FAQ</h2><!-- /.page-title -->
        <ul class="ienet-breadcrumb list-unstyled">
            <li><a href="{{ url('/') }}">Home</a></li>
            <li><span>{{ $question->question }}</span></li>
        </ul><!-- /.thm-breadcrumb list-unstyled -->
    </div><!-- /.container -->
</section><!-- /.page-header -->
<section class="faq-one faq-one--page">
    <div class="faq-one__bg" style="background-image: url('{{ asset('assets/images/shapes/faq-bg-3.png') }}');"></div>
    <div class="container">
        <div class="row align-items-center justify-content-center">

            <div class="col-lg-8">
                <div class="faq-one__accordion ienet-accrodion" data-grp-name="ienet-accrodion">

                    <div class="accrodion active">
                        <div class="accrodion-title">
                            <h4>
                                <span class="accrodion-title__icon"></span><!-- /.accrodion-title__icon -->
                                {{ $question->question }}
                            </h4>
                        </div><!-- /.accordian-title -->
                        <div class="accrodion-content">
                            <div class="inner">
                                <p>
                                    {!! $question->answer !!}
                                </p>
                            </div><!-- /.accordian-content -->
                        </div>
                    </div><!-- /.accordian-item -->
                </div>
            </div><!-- /.col-lg-6 -->
        </div><!-- /.row -->
    </div><!-- /.container -->
</section><!-- /.faq-one -->
<section class="faq-page-search">
    <div class="container">
        <h3 class="faq-page-search__title">Search Your <span>Questions</span><br> Queries here</h3><!-- /.faq-page-search__title -->
        <form action="#" class="faq-page-search__form">
            <input type="text" id="error-search" placeholder="Search Here" />
            <button type="submit" class="faq-page-search__form__btn" aria-label="search submit">
                <i class="icon-search"></i>
            </button>
        </form><!-- /.faq-page-search__form -->
        <div id="search-results" class="search-results"></div> <!-- Add this line -->
    </div><!-- /.container -->
</section><!-- /.faq-page-search -->

        <section class="faq-one faq-one--page">
            <div class="faq-one__bg" style="background-image: url(assets/images/shapes/faq-bg-3.png);"></div>
            <div class="container">
                <div class="row justify-content-center">
                   
                    <div class="col-lg-8">
                        <div class="faq-one__accordion ienet-accrodion" data-grp-name="ienet-accrodion">
                            @foreach ($related_ques as $question)
                                
                            @endforeach
                            <div class="accrodion">
                                <div class="accrodion-title">
                                    <h4>
                                        <span class="accrodion-title__icon"></span><!-- /.accrodion-title__icon -->
                                        {{ $question->question }}
                                    </h4>
                                </div><!-- /.accordian-title -->
                                <div class="accrodion-content" style="display: none;">
                                    <div class="inner">
                                        <p>
                                            {!! $question->answer !!}
                                        </p>
                                    </div><!-- /.accordian-content -->
                                </div>
                            </div><!-- /.accordian-item -->
                           
                        </div>
                    </div><!-- /.col-lg-6 -->
                </div><!-- /.row -->
            </div><!-- /.container -->
        </section>

@endsection
@section('scripts')
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script>
    $(document).ready(function() {
        $('#error-search').on('input', function() {
            var query = $(this).val();
            if (query.length >= 3) { // Only search if the input has 3 or more characters
                $.ajax({
                    url: '{{ route("search.faq") }}',
                    type: 'GET',
                    data: { query: query },
                    success: function(response) {
                        $('#search-results').html(response);
                    },
                    error: function(xhr) {
                        console.log(xhr.responseText);
                    }
                });
            } else {
                $('#search-results').html(''); // Clear results if the input is less than 3 characters
            }
        });
    });
</script>
@endsection