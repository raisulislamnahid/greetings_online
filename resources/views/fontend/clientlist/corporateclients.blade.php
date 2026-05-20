@extends('layouts.web.master')

@section('content')
<section class="page-header">
    <div class="page-header__bg"></div>
    <div class="page-header__layer"></div>
    <!-- /.page-header__bg -->
    <div class="container">
        <h2 class="page-header__title bw-split-in-left">Contact Us</h2><!-- /.page-title -->
        <ul class="ienet-breadcrumb list-unstyled">
            <li><a href="{{ url('/') }}">Home</a></li>
            <li><span>Contact</span></li>
        </ul><!-- /.thm-breadcrumb list-unstyled -->
    </div><!-- /.container -->
</section><!-- /.page-header -->
        <section class="service-page">
            <div class="container">
                <div class="row gutter-y-30">
                    <div class="col-xl-4 col-md-6 wow fadeInUp" data-wow-delay="00ms">
                        <div class="service-page__item">
                            <div class="service-page__item__image">
                                <img src="assets/images/resources/service-2-1.jpg" alt="ienet">
                            </div>
                            <div class="service-page__item__content">
                                <h3 class="service-page__item__title"><a href="service-d-broadband.html">Fiber Line & Broadband Line</a></h3>
                                <div class="service-page__item__icon"><span class="icon-optical-fiber"></span></div>
                            </div>
                        </div>
                    </div><!-- item -->
                    <div class="col-xl-4 col-md-6 wow fadeInUp" data-wow-delay="50ms">
                        <div class="service-page__item">
                            <div class="service-page__item__image">
                                <img src="assets/images/resources/service-2-2.jpg" alt="ienet">
                            </div>
                            <div class="service-page__item__content">
                                <h3 class="service-page__item__title"><a href="service-d-iptv.html">Fiber Line With Smart IPTV</a></h3>
                                <div class="service-page__item__icon"><span class="icon-tv"></span></div>
                            </div>
                        </div>
                    </div><!-- item -->
                    <div class="col-xl-4 col-md-6 wow fadeInUp" data-wow-delay="100ms">
                        <div class="service-page__item">
                            <div class="service-page__item__image">
                                <img src="assets/images/resources/service-2-3.jpg" alt="ienet">
                            </div>
                            <div class="service-page__item__content">
                                <h3 class="service-page__item__title"><a href="service-d-cyber-security.html">Fast Internet & Cyber Security</a></h3>
                                <div class="service-page__item__icon"><span class="icon-cyber-security"></span></div>
                            </div>
                        </div>
                    </div><!-- item -->
                    <div class="col-xl-4 col-md-6 wow fadeInUp" data-wow-delay="150ms">
                        <div class="service-page__item">
                            <div class="service-page__item__image">
                                <img src="assets/images/resources/service-2-4.jpg" alt="ienet">
                            </div>
                            <div class="service-page__item__content">
                                <h3 class="service-page__item__title"><a href="service-d-landline.html">Optical Fiber & Landline</a></h3>
                                <div class="service-page__item__icon"><span class="icon-telephone-1"></span></div>
                            </div>
                        </div>
                    </div><!-- item -->
                    <div class="col-xl-4 col-md-6 wow fadeInUp" data-wow-delay="200ms">
                        <div class="service-page__item">
                            <div class="service-page__item__image">
                                <img src="assets/images/resources/service-2-5.jpg" alt="ienet">
                            </div>
                            <div class="service-page__item__content">
                                <h3 class="service-page__item__title"><a href="service-d-tv.html">Amazon Fire Stick Box TV</a></h3>
                                <div class="service-page__item__icon"><span class="icon-tv-box"></span></div>
                            </div>
                        </div>
                    </div><!-- item -->
                    <div class="col-xl-4 col-md-6 wow fadeInUp" data-wow-delay="250ms">
                        <div class="service-page__item">
                            <div class="service-page__item__image">
                                <img src="assets/images/resources/service-2-6.jpg" alt="ienet">
                            </div>
                            <div class="service-page__item__content">
                                <h3 class="service-page__item__title"><a href="service-d-connectivity.html">Smart Data Connectivity Line</a></h3>
                                <div class="service-page__item__icon"><span class="icon-optical-fiber"></span></div>
                            </div>
                        </div>
                    </div><!-- item -->
                </div>
            </div><!-- /.container -->
        </section><!-- /.service-page -->


@endsection