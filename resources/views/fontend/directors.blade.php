@extends('layouts.web.master')
@section('content')
        <!--<< Breadcrumb Section Start >>-->
        {{-- <div class="breadcrumb-wrapper section-padding bg-cover" style="background-image: url('assets/img/breadcrumb.jpg');">
            <div class="container">
                <div class="page-heading">
                    <h1 class="wow fadeInUp" data-wow-delay=".3s">team page</h1>
                    <ul class="breadcrumb-items wow fadeInUp" data-wow-delay=".5s">
                        <li>
                            <a href="#">
                            Home Page
                            </a>
                        </li>
                        <li>
                            <i class="fal fa-minus"></i>
                        </li>
                        <li>
                            team
                        </li>
                    </ul>
                </div>
            </div>
        </div> --}}

        <!--<< Team Section Start >>-->
        <section class="team-section section-padding">
            <div class="container">
                <div class="section-title text-center">
                    <h2 class="wow fadeInUp" data-wow-delay=".3s">
                        Board of Director
                    </h2>
                    <span class="wow fadeInUp">
                        Dhaka Fiber Net Ltd. management philosophy is based on responsibility and mutual respect. DFN have five
                        partners who are highly experienced and qualified. Key members of its management team are listed below.
                        </span>
                    
                </div>
                <div class="team-wrapper">
                    <div class="row align-items-center">
                        @foreach ($directors as $director)
                        <div class="col-xl-3 col-lg-4 col-md-6 wow fadeInUp" data-wow-delay=".3s">
                            <div class="single-team-items">
                                <div class="team-image">
                                    <img src="{{ asset('assets/images/director/'.$director->image) }}" alt="team-img">
                                    <div class="social-profile">
                                        <span class="plus-btn"><i class="fas fa-share-alt"></i></span>
                                        <ul>
                                            <li><a href="{{ $director->facebook }}"><i class="fab fa-facebook-f"></i></a></li>
                                            <li><a href="{{ $director->instagram }}"><i class="fab fa-instagram"></i></a></li>
                                            <li><a href="{{ $director->twitter }}"><i class="fab fa-twitter"></i></a></li>
                                            <li><a href="{{ $director->linkedin }}"><i class="fab fa-linkedin"></i></a></li>
                                            
                                        </ul>
                                    </div>
                                </div>
                                <div class="team-content text-center">
                                    <h4>
                                        <a href="team-detaills.html">{{ $director->name }}</a>
                                    </h4>
                                    <p>{{ $director->designation }}</p>
                                </div>
                            </div>
                        </div>
                        @endforeach




                        {{-- <div class="col-xl-5 col-lg-7 col-md-6 wow fadeInUp" data-wow-delay=".3s">
                            <div class="single-team-items">
                                <div class="team-join-content text-center">
                                    <div class="circle-shape">
                                        <img src="assets/img/team/circle-shape.png" alt="shape-img">
                                    </div>
                                    <div class="dot-shape">
                                        <img src="assets/img/team/dot-shape.png" alt="shape-img">
                                    </div>
                                    <h2>JOIN OUR <span>TEAM</span></h2>
                                    <h3>98+ Member</h3>
                                </div>
                            </div>
                        </div>
                        <div class="col-xl-1"></div>
                        <div class="col-xl-3 col-lg-4 col-md-6 wow fadeInUp" data-wow-delay=".5s">
                            <div class="single-team-items">
                                <div class="team-image">
                                    <img src="assets/img/team/04.jpg" alt="team-img">
                                    <div class="social-profile">
                                        <span class="plus-btn"><i class="fas fa-share-alt"></i></span>
                                        <ul>
                                            <li><a href="#"><i class="fab fa-facebook-f"></i></a></li>
                                            <li><a href="#"><i class="fab fa-twitter"></i></a></li>
                                            <li><a href="#"><i class="fab fa-youtube"></i></a></li>
                                            <li><a href="#"><i class="fab fa-instagram"></i></a></li>
                                        </ul>
                                    </div>
                                </div>
                                <div class="team-content text-center">
                                    <h4>
                                        <a href="team-detaills.html">Sutton Tanner</a>
                                    </h4>
                                    <p>GRAPHIC DESIGNER</p>
                                </div>
                            </div>
                        </div>
                        <div class="col-xl-3 col-lg-4 col-md-6 wow fadeInUp" data-wow-delay=".7s">
                            <div class="single-team-items">
                                <div class="team-image">
                                    <img src="assets/img/team/05.jpg" alt="team-img">
                                    <div class="social-profile">
                                        <span class="plus-btn"><i class="fas fa-share-alt"></i></span>
                                        <ul>
                                            <li><a href="#"><i class="fab fa-facebook-f"></i></a></li>
                                            <li><a href="#"><i class="fab fa-twitter"></i></a></li>
                                            <li><a href="#"><i class="fab fa-youtube"></i></a></li>
                                            <li><a href="#"><i class="fab fa-instagram"></i></a></li>
                                        </ul>
                                    </div>
                                </div>
                                <div class="team-content text-center">
                                    <h4>
                                        <a href="team-detaills.html">Leslie Braxton</a>
                                    </h4>
                                    <p>Designer</p>
                                </div>
                            </div>
                        </div> --}}
                    </div>
                </div>
            </div>
        </section>
@endsection