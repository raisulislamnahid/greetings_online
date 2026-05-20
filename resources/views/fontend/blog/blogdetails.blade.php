
@extends('layouts.web.master')
@section('title' , $data->title)
@section('metatag')
<meta name="title" content="{{ $data->meta_title }} | Dhaka Fiber Net Ltd.">
<meta name="description" content="{{ $data->meta_description }}">
<meta name="keywords" content="{{ $data->meta_keywords }}" />


<!-- Open Graph general (Facebook, Pinterest & Google+) -->
<meta property="og:title" content="{{ $data->title }} | Dhaka Fiber Net Ltd.">
<meta property="og:description" content="{{ $data->meta_description }}">
<meta property="og:image" content="{{ asset('assets/images/blogs/'.$data->image) }}">

<meta property="og:url" content="{{ url()->current() }}">
<meta property="og:site_name" content="Dhaka Fiber Net Ltd">
<meta property="og:locale" content="bd"> 
<meta property="og:type" content="internet service provider">
<!-- Schema.org for Google -->
<meta itemprop="title" content="{{ $data->title }} | Dhaka Fiber Net Ltd.">
<meta itemprop="description" content="{{ $data->meta_description }}">
<meta itemprop="image" content="{{ asset('assets/images/blogs/'.$data->image) }}">

<!-- Twitter -->
<meta name="twitter:card" content="{{ $data->title }} | Dhaka Fiber Net Ltd.">
<meta name="twitter:title" content="{{ $data->title }} | Dhaka Fiber Net Ltd.">
<meta name="twitter:description" content="{{ $data->meta_description }}">
<meta name="twitter:site" content="https://www.dfnbd.net">
<meta name="twitter:creator" content="@dfnbd.net">
<meta name="twitter:image:src" content="{{ asset('assets/images/blogs/'.$data->image) }}">
<!-- Twitter - Product (e-commerce) -->

@endsection
@section('content')
<section class="page-header">
    <div class="page-header__bg"></div>
    <div class="page-header__layer"></div>
    <!-- /.page-header__bg -->
    <div class="container">
        <h2 class="page-header__title bw-split-in-left">Blogs</h2><!-- /.page-title -->
        <ul class="ienet-breadcrumb list-unstyled">
            <li><a href="{{ url('/') }}">Home</a></li>
            <li>Blog Details</li>
            <li><span>{{ $translation->title }}</span></li>
        </ul><!-- /.thm-breadcrumb list-unstyled -->
    </div><!-- /.container -->
</section><!-- /.page-header -->

<section class="blog-details">
    <div class="container">
        <div class="row gutter-y-60">
            <div class="col-lg-8">
                <div class="blog-details__content">
                    <div class="blog-details__image">
                        <img src="{{ asset('assets/images/blogs/'.$data->image) }}" alt="{{ $translation->title }}">
                        <div class="blog-details__image__date">{{ Carbon\Carbon::parse($data->published_at)->format('d M Y') }}</div>
                    </div><!-- /.blog-card__image -->
                    <ul class="list-unstyled blog-details__top-meta">
                        <li><a href="#"><i class="fas fa-user-alt"></i>by Admin</a></li>
                        <li><i class="fas fa-eye"></i>{{ $data->views }} views</li>
                    </ul><!-- /.list-unstyled blog-card__top-meta -->
                    <h3 class="blog-details__title">{{ $translation->title }}</h3>
                    <p class="blog-details__text">
                        {!! $translation->description !!} 
                    </p><!-- /.blog-details__text -->


                </div><!-- /.blog-details -->


                <div class="comments-form">
                    <h3 class="comments-form__title">Leave a Comment</h3><!-- /.comments-form__title -->
                    <form class="comments-form__form contact-form-validated form-one">
                        <div class="form-one__group">
                            <div class="form-one__control">
                                <input type="text" name="name" placeholder="Your name">
                            </div><!-- /.form-one__control -->
                            <div class="form-one__control">
                                <input type="email" name="email" placeholder="Email address">
                            </div><!-- /.form-one__control -->
                            <div class="form-one__control form-one__control--full">
                                <textarea name="message" placeholder="Write  a message"></textarea><!-- /# -->
                            </div><!-- /.form-one__control -->
                            <div class="form-one__control form-one__control--full">
                                <button type="submit" class="ienet-btn ienet-btn--base"><span>Submit comment</span></button>
                            </div><!-- /.form-one__control -->
                        </div><!-- /.form-one__group -->
                    </form>
                    <div class="result"></div>
                </div><!-- /.comments-form -->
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
                            <h4 class="sidebar__title">Latest posts</h4><!-- /.sidebar__title -->
                            <ul class="sidebar__posts list-unstyled">
                                @foreach ($selected_blogs as $selected_blog)
                                <li class="sidebar__posts__item">
                                    <div class="sidebar__posts__image">
                                        <img src="{{ asset('assets/images/blogs/'.$selected_blog->image) }}" alt="{{ $selected_blog->title ?? 'No Translation Available' }}" style="height:60px;width:60px;" >
                                    </div><!-- /.sidebar__posts__image -->
                                    <div class="sidebar__posts__content">
                                        <p class="sidebar__posts__meta"><i class="fas fa-user-alt"></i>by <a href="{{ route('blogs.details',$selected_blog->slug) }}">Admin</a></p><!-- /.sidebar__posts__meta -->
                                        <h4 class="sidebar__posts__title"><a href="{{ route('blogs.details',$selected_blog->slug) }}">{{ $selected_blog->title ?? 'No Translation Available' }}</a></h4><!-- /.sidebar__posts__title -->
                                    </div><!-- /.sidebar__posts__content -->
                                </li>
                                @endforeach
                            </ul><!-- /.sidebar__posts list-unstyled -->
                        </div><!-- /.sidebar__single -->
                        <div class="sidebar__single">
                            <h4 class="sidebar__title">Categories</h4><!-- /.sidebar__title -->
                            <ul class="sidebar__categories list-unstyled">
                                @foreach ($catrgories as $catrgory)
                                <li><a href="{{ route('blogs.catblog',$catrgory->slug) }}">{{ $catrgory->name }}</a>(8)</li>
                                @endforeach
                            </ul><!-- /.sidebar__categories list-unstyled -->
                        </div><!-- /.sidebar__single -->

                        {{-- <div class="sidebar__single">
                            <h4 class="sidebar__title">Comments</h4><!-- /.sidebar__title -->
                            <ul class="sidebar__comments list-unstyled">
                                <li class="sidebar__comments__item">
                                    <div class="sidebar__comments__icon">
                                        <i class="fas fa-comment-dots"></i>
                                    </div><!-- /.sidebar__comments__icon -->
                                    <h6 class="sidebar__comments__title"><a href="blog-details-right.html">Neque porro est qui dolorem ipsum quia quaed inventor</a></h6><!-- /.sidebar__comments__title -->
                                </li>
                                <li class="sidebar__comments__item">
                                    <div class="sidebar__comments__icon">
                                        <i class="fas fa-comment-dots"></i>
                                    </div><!-- /.sidebar__comments__icon -->
                                    <h6 class="sidebar__comments__title"><a href="blog-details-right.html">A wordpress commenter on launch new mobile app</a></h6><!-- /.sidebar__comments__title -->
                                </li>
                                <li class="sidebar__comments__item">
                                    <div class="sidebar__comments__icon">
                                        <i class="fas fa-comment-dots"></i>
                                    </div><!-- /.sidebar__comments__icon -->
                                    <h6 class="sidebar__comments__title"><a href="blog-details-right.html">Neque porro est qui dolorem ipsum quia quaed inventor</a></h6><!-- /.sidebar__comments__title -->
                                </li>
                            </ul><!-- /.sidebar__comments list-unstyled -->
                        </div><!-- /.sidebar__single --> --}}
                    </aside><!-- /.widget-area -->
                </div><!-- /.sidebar -->
            </div><!-- /.col-lg-4 -->
        </div><!-- /.row -->
    </div><!-- /.container -->
</section><!-- /.blog-one blog-one--page -->
{{-- <script async src="https://pagead2.googlesyndication.com/pagead/js/adsbygoogle.js?client=ca-pub-7409118953983875"
     crossorigin="anonymous"></script> --}}
<!-- articlepage -->
{{-- <ins class="adsbygoogle"
     style="display:block"
     data-ad-client="ca-pub-7409118953983875"
     data-ad-slot="8971305096"
     data-ad-format="auto"
     data-full-width-responsive="true"></ins>
<script>
     (adsbygoogle = window.adsbygoogle || []).push({});
</script> --}}
@endsection