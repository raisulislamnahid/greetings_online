@extends('layouts.web.master')
@section('title' , $get_data->title)
@section('content')
<section class="page-header">
    <div class="page-header__bg"></div>
    <div class="page-header__layer"></div>
    <div class="container">
        <h2 class="page-header__title bw-split-in-left">{{ $get_data->title }}</h2>
        <ul class="ienet-breadcrumb list-unstyled">
            <li><a href="{{ url('/') }}">Home</a></li>
            <li><span>Corporate Services</span></li>
        </ul>
    </div>
</section>
        <section class="service-details" style="padding: 56px 0px!important;">
            <div class="container">
                <div class="row gutter-y-60">
                    <div class="col-md-12 col-lg-8">
                        <div class="service-details__content">
<!--
                            <h3 class="service-details__title">{{ $get_data->title }}</h3> /.service-details__title -->
                            <p class="service-details__text">
                                {!! $get_data->description !!}
                            </p>
<!--
                            <div class="service-details__thumbnail">
                                <img src="{{ asset('assets/images/services/'.$get_data->image) }}" alt="{{ $get_data->title }}">
                            </div> /.service-details__thumbnail -->

                            <div class="faq-one__accordion ienet-accrodion pt-5" data-grp-name="ienet-accrodion">
                                <div class="accrodion active">
                                    <div class="accrodion-title">
                                        <h4>
                                            <span class="accrodion-title__icon"></span><!-- /.accrodion-title__icon -->
                                            What is broadband internet?
                                        </h4>
                                    </div><!-- /.accordian-title -->
                                    <div class="accrodion-content" style="">
                                        <div class="inner">
                                            <p>
                                                Bring to the table win-win survival strategies to ensure proactive domination. At the end of the day, going forward,
                                                a new normal that has evolved from generation X is on the
                                            </p>
                                        </div><!-- /.accordian-content -->
                                    </div>
                                </div><!-- /.accordian-item -->
                                <div class="accrodion">
                                    <div class="accrodion-title">
                                        <h4>
                                            <span class="accrodion-title__icon"></span><!-- /.accrodion-title__icon -->
                                            How does broadband internet work?
                                        </h4>
                                    </div><!-- /.accordian-title -->
                                    <div class="accrodion-content" style="display: none;">
                                        <div class="inner">
                                            <p>
                                                Bring to the table win-win survival strategies to ensure proactive domination. At the end of the day, going forward,
                                                a new normal that has evolved from generation X is on the
                                            </p>
                                        </div><!-- /.accordian-content -->
                                    </div>
                                </div><!-- /.accordian-item -->
                                <div class="accrodion">
                                    <div class="accrodion-title">
                                        <h4>
                                            <span class="accrodion-title__icon"></span><!-- /.accrodion-title__icon -->
                                            What is the difference between upload and download speeds?
                                        </h4>
                                    </div><!-- /.accordian-title -->
                                    <div class="accrodion-content" style="display: none;">
                                        <div class="inner">
                                            <p>
                                                Bring to the table win-win survival strategies to ensure proactive domination. At the end of the day, going forward,
                                                a new normal that has evolved from generation X is on the
                                            </p>
                                        </div><!-- /.accordian-content -->
                                    </div>
                                </div><!-- /.accordian-item -->
                                <div class="accrodion">
                                    <div class="accrodion-title">
                                        <h4>
                                            <span class="accrodion-title__icon"></span><!-- /.accrodion-title__icon -->
                                            What factors can affect broadband speed?
                                        </h4>
                                    </div><!-- /.accordian-title -->
                                    <div class="accrodion-content" style="display: none;">
                                        <div class="inner">
                                            <p>
                                                Bring to the table win-win survival strategies to ensure proactive domination. At the end of the day, going forward,
                                                a new normal that has evolved from generation X is on the
                                            </p>
                                        </div><!-- /.accordian-content -->
                                    </div>
                                </div><!-- /.accordian-item -->
                            </div>
                        </div><!-- /.service-details__content -->
                    </div><!-- /.col-md-12 col-lg-8 -->
                    <div class="col-md-12 col-lg-4">
                        <div class="service-sidebar">
                            <div class="service-sidebar__single">
                                <ul class="list-unstyled service-sidebar__nav">
                                    @foreach ($services as $service)
                                        <li><a href="{{ route('service.details', $service->slug) }}">{{ $service->title }}</a></li>
                                    @endforeach

                                </ul><!-- /.list-unstyled service-sidebar__nav -->
                            </div><!-- /.service-sidebar__single -->
                            <div class="service-sidebar__single ">
                                <div class="service-sidebar__contact text-center" style="background-image: url({{ asset('assets/images/backgrounds/service-contact-bg-1.jpg') }});">
                                    <div class="service-sidebar__contact__icon">
                                        <i class="icon-telephone"></i>
                                    </div><!-- /.service-sidebar__contact__icon -->
                                    <p class="service-sidebar__contact__number">
                                        <span>Call Emergency</span>
                                        <a href="tel:09611688988">09611688988</a>
                                    </p><!-- /.service-sidebar__contact__number -->
                                </div><!-- /.service-sidebar__contact -->
                            </div>
                        </div><!-- /.sidebar -->
                    </div><!-- /.col-md-12 col-lg-4 -->
                </div><!-- /.row -->
            </div><!-- /.container -->
        </section>
@endsection