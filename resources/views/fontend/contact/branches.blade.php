@extends('layouts.web.master')
@php
    $meta = App\Models\SiteSeo::where('page','branch')->first();
@endphp 
@section('title',$meta->title)
@section('metatag')

<meta name="title" content="{{ $meta->title }} | Dhaka Fiber Net Ltd.">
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
<section class="mail-one">
    <div class="mail-one__bg" style="background-image: url(assets/images/backgrounds/mail-bg-2.webp);"></div>
    <!-- /.movie-one__bg -->
    
    <div class="container">
        <div class="mail-one__content" style="max-width:90%;">

            <div class="sec-title text-left">
<!--
                <h6 class="sec-title__tagline bw-split-in-right"><span class="sec-title__tagline__left-border"></span>check your area<span class="sec-title__tagline__right-border"></span></h6> /.sec-title__tagline -->

                <h3 class="sec-title__title bw-split-in-left">Check Availability In <span>Your Area</span></h3><!-- /.sec-title__title -->
            </div><!-- /.sec-title -->
            <form method="GET" action="https://dfninternet.com/branch-search" class="mail-one__newsletter ">
                <input type="text" name="search" placeholder="Search Branch by your area..." required="">
                <span class="mail-one__newsletter__icon"><i class="icon-location"></i></span>
                <button type="submit" class="ienet-btn"><span>Check Availability</span></button>
            </form><!-- /.footer-widget__newsletter mc-form -->
        </div>
    </div>
</section>
<section class="branches mt_95 xs_mt_75">
    <div class="container">
        <div class="row">
            @foreach ($branches as $branche)
            <div class="col-xl-4 col-sm-6 col-lg-4 wow fadeInUp">
                <div class="single_branch">
                    {{-- <div class="single_branch_img">
                        <img loading="lazy" src="{{ asset('assets/images/branches/89895.webp') }}" alt="{{ $branche->company_name }}" class="img-fluid w-100">
                    </div> --}}

                    <div class="single_branch_text">
                        <a class="title" href="#" >{{ str_replace('Dhaka Fiber Net Ltd.', '', str_replace('(', '', str_replace(')', '', \Illuminate\Support\Str::limit($branche->company_name, 44, $end='') )))  }}</a>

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

                <div class="modal fade" id="branch{{ $branche->id }}" tabindex="-1" aria-hidden="true">
                    <div class="modal-dialog modal-dialog-centered">
                        <div class="modal-content">
                            <div class="modal-body">
                                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"><i class="fas fa-close"></i></button>
                                <div class="branch_popup_img">
                                    <img loading="lazy" src="{{ asset('assets/images/branches/56566.webp') }}" alt="{{ $branche->company_name }}" class="img-fluid w-100">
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
                                    <iframe loading="lazy"
                                        src="{{ $branche->google_map }}"
                                        width="600" height="450" style="border:0;" allowfullscreen="" loading="lazy"
                                        referrerpolicy="no-referrer-when-downgrade"></iframe>
                                </div>
                                @endif
                            </div>
                        </div>
                    </div>
                </div>

            @endforeach
            
        </div>
    </div>
</section>





@endsection
@section('scripts')
<script src="https://ajax.googleapis.com/ajax/libs/jquery/3.6.4/jquery.min.js"></script>
<script>
  $.ajaxSetup({
    headers: {
        'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
    }
});

$(document).on("click","#cust_btn",function(){
  
  $("#myModal").modal("toggle");
  
});



</script> 


{{-- <script>
    $('#search').on('keyup', function() {
        var query = $(this).val();
        $.ajax({
            url: "{{ route('search.branch') }}",
            method: 'GET',
            data: { query: query },
            success: function(data) {
                $('#branch-list').empty();
                data.forEach(function(branch) {
                    $('#branch-list').append('<li>' + branch.name + ' - ' + branch.address + '</li>');
                });
            }
        });
    });
</script> --}}

@endsection