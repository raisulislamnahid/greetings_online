@extends('layouts.web.master')
@section('title', $category->name .' related articles')
@section('metatag')
<meta name="title" content="Blogs | Dhaka Fiber Net Ltd.">
<meta name="description" content="Dhaka Fiber Net Ltd: Reliable, high-speed fiber-optic internet in Dhaka. Affordable plans, seamless connectivity, and 24/7 support for homes and businesses">
<meta name="keywords" content="Dhaka Fiber Net Ltd,Best ISP in Dhaka, High-speed internet provider Dhaka, Unlimited fiber internet plans, Affordable home internet Dhaka, Reliable business internet service, Fast broadband in Dhaka, Dhaka internet deals 2024, Fiber-optic internet provider, 24/7 internet support Dhaka, Wi-Fi solutions for home and office" />


<!-- Open Graph general (Facebook, Pinterest & Google+) -->
<meta property="og:title" content="Blogs | Dhaka Fiber Net Ltd.">
<meta property="og:description" content="Dhaka Fiber Net Ltd: Reliable, high-speed fiber-optic internet in Dhaka. Affordable plans, seamless connectivity, and 24/7 support for homes and businesses">
<meta property="og:image" content="{{ asset('assets/images/seo/homeimage.png') }}">

<meta property="og:url" content="{{ url()->current() }}">
<meta property="og:site_name" content="Dhaka Fiber Net Ltd">
<meta property="og:locale" content="bd"> 
<meta property="og:type" content="internet service provider">
<!-- Schema.org for Google -->
<meta itemprop="title" content="Blogs | Dhaka Fiber Net Ltd.">
<meta itemprop="description" content="Dhaka Fiber Net Ltd: Reliable, high-speed fiber-optic internet in Dhaka. Affordable plans, seamless connectivity, and 24/7 support for homes and businesses">
<meta itemprop="image" content="{{ asset('assets/images/seo/homeimage.png') }}">

<!-- Twitter -->
<meta name="twitter:card" content="Blogs | Dhaka Fiber Net Ltd.">
<meta name="twitter:title" content="Blogs | Dhaka Fiber Net Ltd.">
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
        <h2 class="page-header__title bw-split-in-left">{{ $category->name }}'s Blog</h2><!-- /.page-title -->
        <ul class="ienet-breadcrumb list-unstyled">
            <li><a href="{{ url('/') }}">Home</a></li>
            <li><span>Blog</span></li>
        </ul><!-- /.thm-breadcrumb list-unstyled -->
    </div><!-- /.container -->
</section><!-- /.page-header -->

<section class="blog-one blog-one--page">
    <div class="container">
        <div class="row gutter-y-60">
            <div class="col-lg-8">
                <div class="row gutter-y-30">
                    @foreach ($blogs as $blog)
                    <div class="col-md-6">
                        <div class="blog-card wow fadeInUp" data-wow-duration='1500ms' data-wow-delay='00ms'>
                            <div class="blog-card__image">
                                <img src="{{ asset('assets/images/blogs/'.$blog->image) }}" alt="{{ $blog->translation->title ?? 'No Translation Available' }}">
                                <img src="{{ asset('assets/images/blogs/'.$blog->image) }}" alt="{{ $blog->translation->title ?? 'No Translation Available' }}">
                                <a href="{{ route('blogs.details',$blog->slug) }}" class="blog-card__image__link"><span class="sr-only">{{ $blog->translation->title ?? 'No Translation Available' }}</span>
                                    <!-- /.sr-only --></a>
                                <div class="blog-card__date">{{ Carbon\Carbon::parse($blog->published_at)->format('d M Y') }}</div><!-- /.blog-card__date -->
                                <ul class="list-unstyled blog-card__meta">
                                    <li><a href="{{ route('blogs.details',$blog->slug) }}"><i class="fas fa-user-alt"></i>by Admin</a></li>
                                    <li><a href="{{ route('blogs.details',$blog->slug) }}"><i class="fas fa-eye"></i>{{ $blog->views }} views</a></li>
                                </ul><!-- /.list-unstyled blog-card__meta -->
                            </div><!-- /.blog-card__image -->
                            <div class="blog-card__content">
                                <h3 class="blog-card__title"><a href="{{ route('blogs.details',$blog->slug) }}">{{ $blog->translation->title ?? 'No Translation Available' }}</a></h3><!-- /.blog-card__title -->
                                <a href="{{ route('blogs.details',$blog->slug) }}" class="blog-card__link">
                                    <span class="blog-card__link__front"><span class="fas fa-angle-double-right"></span></span>
                                    <span class="blog-card__link__back"><span class="fas fa-angle-double-right"></span>Read More</span>
                                </a><!-- /.blog-card__link -->
                            </div><!-- /.blog-card__content -->
                        </div><!-- /.blog-card -->
                    </div><!-- /.col-md-6 -->
                    @endforeach
                    
                    <div class="col-md-12">
                        @if(isset($blogs) && $blogs->lastPage()>1)
                        <ul class="post-pagination text-center blog-one__pagination">
   
                                <?php
                                $interval=isset($interval)?abs(intval($interval)):3;$from=$blogs->currentPage()-$interval;if($from<1){$from=1;}
                                $to=$blogs->currentPage()+$interval;if($to>$blogs->lastPage()){$to=$blogs->lastPage();}?>
                                <!--first/previous-->@if($blogs->currentPage()>1)

                                <li><a href="{{ $blogs->url(1) }}"><i class="icon-arrow-point-to-left"></i></a></li>
                                @endif
                                
                                @for($i=$from;$i<=$to;$i++)
                                <?php
                                $isCurrentPage=$blogs->currentPage()==$i;?>
                                    <li><a class="current {{ $isCurrentPage ? 'active' : '' }}" href="{{ !$isCurrentPage ? $blogs->url($i) : '#' }}">{{$i}}</a></li>
                                </li>@endfor
                                
                                @if($blogs->currentPage()<$blogs->lastPage())

                                <li><a class="icon-arrow-point-to-right" href="{{ $blogs->url($blogs->currentPage() + 1) }}"><i class="fal fa-long-arrow-right"></i></a></li>
                                {{-- <li class="page-item">
                                </li> --}}
                                @endif
                            
                        </ul>
                        @endif
                        {{-- <ul class="post-pagination text-center blog-one__pagination">
                            <li><a href="blog-list-right.html"><i class="icon-arrow-point-to-left"></i></a></li>
                            <li><a class="current" href="blog-list.html">01</a></li>
                            <li><a href="blog-list-right.html">02</a></li>
                            <li><a href="blog-list-right.html">03</a></li>
                            <li><a href="blog-list-right.html"><i class="icon-arrow-point-to-right"></i></a></li>
                        </ul> --}}
                    </div><!-- /.col-md-12 -->
                </div><!-- /.row -->
            </div><!-- /.col-lg-8 -->
            <div class="col-lg-4">
                <div class="sidebar">
                    <aside class="widget-area">
                        <div class="sidebar__single">
                            <h4 class="sidebar__title">Search Here</h4><!-- /.sidebar__title -->
                            <form action="#" class="sidebar__search">
                                <input type="text" placeholder="Search Here" />
                                <button type="submit" aria-label="search submit">
                                    <span><i class="icon-search"></i></span>
                                </button>
                            </form><!-- /.sidebar__search -->
                        </div><!-- /.sidebar__single -->
                        <div class="sidebar__single">
                            <h4 class="sidebar__title">Categories</h4><!-- /.sidebar__title -->
                            <ul class="sidebar__categories list-unstyled">
                                @foreach ($categories as $catrgory)
                                @php
                                    $blog_count = App\Models\Blog::where('category',$catrgory->id)->count();
                                @endphp
                                    <li><a href="{{ route('blogs.catblog',$catrgory->slug) }}">{{ $catrgory->name }}</a>({{ $blog_count }})</li>
                                @endforeach
                            </ul><!-- /.sidebar__categories list-unstyled -->
                        </div><!-- /.sidebar__single -->
                        
                        <div class="sidebar__single">
                            <h4 class="sidebar__title">Latest posts</h4><!-- /.sidebar__title -->
                            <ul class="sidebar__posts list-unstyled">
                                @foreach ($blogs as $blog)
                                <li class="sidebar__posts__item">
                                    <div class="sidebar__posts__image">
                                        <img src="{{ asset('assets/images/blogs/'.$blog->image) }}" alt="{{ $blog->translation->title ?? 'No Translation Available' }}" height="50" width="50">
                                    </div><!-- /.sidebar__posts__image -->
                                    <div class="sidebar__posts__content">
                                        <p class="sidebar__posts__meta"><i class="fas fa-user-alt"></i>by <a href="{{ route('blogs.details',$blog->slug) }}">Admin</a></p><!-- /.sidebar__posts__meta -->
                                        <h4 class="sidebar__posts__title"><a href="{{ route('blogs.details',$blog->slug) }}">{{ $blog->translation->title ?? 'No Translation Available' }}</a></h4><!-- /.sidebar__posts__title -->
                                    </div><!-- /.sidebar__posts__content -->
                                </li>
                                @endforeach

                            </ul><!-- /.sidebar__posts list-unstyled -->
                        </div><!-- /.sidebar__single -->
                        
                        
                    </aside><!-- /.widget-area -->
                </div><!-- /.sidebar -->
            </div><!-- /.col-lg-4 -->
        </div><!-- /.row -->
    </div><!-- /.container -->
</section><!-- /.blog-one blog-one--page -->

@endsection