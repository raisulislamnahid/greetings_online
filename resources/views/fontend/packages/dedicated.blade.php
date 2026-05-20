
@extends('layouts.web.master')
@section('title','Dedicated Internet Packages')
@section('metatag')
<meta name="title" content="Dedicated Internet Packages | Dhaka Fiber Net Ltd.">
<meta name="description" content="Dhaka Fiber Net Ltd: Reliable, high-speed fiber-optic internet in Dhaka. Affordable plans, seamless connectivity, and 24/7 support for homes and businesses">
<meta name="keywords" content="Dhaka Fiber Net Ltd,Best ISP in Dhaka, High-speed internet provider Dhaka, Unlimited fiber internet plans, Affordable home internet Dhaka, Reliable business internet service, Fast broadband in Dhaka, Dhaka internet deals 2024, Fiber-optic internet provider, 24/7 internet support Dhaka, Wi-Fi solutions for home and office" />


<!-- Open Graph general (Facebook, Pinterest & Google+) -->
<meta property="og:title" content="Dedicated Internet Packages | Dhaka Fiber Net Ltd.">
<meta property="og:description" content="Dhaka Fiber Net Ltd: Reliable, high-speed fiber-optic internet in Dhaka. Affordable plans, seamless connectivity, and 24/7 support for homes and businesses">
<meta property="og:image" content="{{ asset('assets/images/seo/homeimage.png') }}">

<meta property="og:url" content="{{ url()->current() }}">
<meta property="og:site_name" content="Dhaka Fiber Net Ltd">
<meta property="og:locale" content="bd"> 
<meta property="og:type" content="internet service provider">
<!-- Schema.org for Google -->
<meta itemprop="title" content="Dedicated Internet Packages | Dhaka Fiber Net Ltd.">
<meta itemprop="description" content="Dhaka Fiber Net Ltd: Reliable, high-speed fiber-optic internet in Dhaka. Affordable plans, seamless connectivity, and 24/7 support for homes and businesses">
<meta itemprop="image" content="{{ asset('assets/images/seo/homeimage.png') }}">

<!-- Twitter -->
<meta name="twitter:card" content="Dedicated Internet Packages | Dhaka Fiber Net Ltd.">
<meta name="twitter:title" content="Dedicated Internet Packages | Dhaka Fiber Net Ltd.">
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
        <h2 class="page-header__title bw-split-in-left">Dedicated Internet</h2><!-- /.page-title -->
        <ul class="ienet-breadcrumb list-unstyled">
            <li><a href="{{ url('/') }}">Home</a></li>
            <li><span>Internet Service</span></li>
        </ul><!-- /.thm-breadcrumb list-unstyled -->
    </div><!-- /.container -->
</section><!-- /.page-header -->

<section class="cta-one" style="padding: 30px 0;">
    <div class="container">
        <div class="row">
            <div class="col-lg-12 wow fadeInUp" data-wow-delay="00ms">
                <div class="cta-one__content">
                    <div class="sec-title text-center">
                        <h3 class="sec-title__title bw-split-in-left">
                            DFN Internet: The Power of <span>Dedicated Internet Services</span>
                        </h3><!-- /.sec-title__title -->
                    </div><!-- /.sec-title -->
                    <p class="cta-one__content__text">
                        Uninterrupted Connectivity: The Power of Dedicated Internet Services
                        Experience Reliable, High-Speed, and Secure Internet Tailored Exclusively for Your Needs
                    </p>
                </div>
            </div>
        </div>
    </div><!-- /.container -->
</section><!-- /.cta-one -->


<!-- Feature Start -->
<section class="feature-three">
    <div class="feature-three__bg jarallax" data-jarallax data-speed="0.3" data-imgPosition="50% -100%" style="background-image: url('{{ asset('assets/images/backgrounds/feature-bg-3.jpg') }}');"></div>
    <div class="container">
        <div class="sec-title text-center">

            <h6 class="sec-title__tagline bw-split-in-right"><span class="sec-title__tagline__left-border"></span>Get In Touch<span class="sec-title__tagline__right-border"></span></h6><!-- /.sec-title__tagline -->

            <h3 class="sec-title__title bw-split-in-left">Send us your <span>Requirements</span></h3><!-- /.sec-title__title -->
        </div><!-- /.sec-title -->
        <div class="row">
            <div class="col-xl-4 col-lg-5 wow fadeInLeft" data-wow-delay="00ms">
                <div class="feature-three__box">
                    <div class="feature-three__box__icon"><i class="fas fa-phone"></i></div>
                    <h5 class="feature-three__box__title">24/7 Support</h5>
                    @foreach ($numbers as $number)
                        <a href="tel:+88{{ $number->phone }}" class="feature-three__box__text">{{ $number->phone }}</a>
                    @endforeach
                    {{-- <p class="feature-three__box__text">
                        Nulla facilisi. Pellentesque imperdiet,<br> sem et commodo interdum, justo velit.
                    </p> --}}
                </div>
                <div class="feature-three__box">
                    <div class="feature-three__box__icon"><i class="fas fa-envelope"></i></div>
                    <h5 class="feature-three__box__title">Support Mail</h5>
                    <a href="mailto:support@dfnbd.net" class="feature-three__box__text">support@dfnbd.net</a> <br>
                    <a href="mailto:info@dfnbd.net" class="feature-three__box__text">info@dfnbd.net</a>
                </div>
            </div>
            <div class="col-xl-8 col-lg-7 wow fadeInUp" data-wow-delay="100ms">
                <form class="contact-one__form contact-form-validated form-one wow fadeInUp animated" action="{{ route('quotationr') }}" id="quotationForm" method="POST">@csrf
                    <div class="contact-one__form__bg" style="background-image: url( '{{ asset('assets/images/shapes/contact-bg-1.png') }}' );"></div> <!-- Form background -->
                    <div class="row">
                        <div class="col-md-12">
                            <div class="form-one__group"> <!-- Form group -->
                                <div class="form-one__control form-one__control--full">
                                    <input type="text" name="name" id="name" placeholder="Name" required="">
                                </div>
                                <div class="col-12">
                                    <div class="form-one__control form-one__control--full">
                                        <input type="text" name="email" id="email" placeholder="Email" required="">
                                    </div>
                                </div>
                                <div class="col-12">
                                    <div class="form-one__control form-one__control--full">
                                        <input type="text" name="phone" id="phone" placeholder="Phone" required="">
                                    </div>
                                </div>
                                <div class="col-12">
                                    <div class="row">
                                        <div class="col-6">
                                            <div class="form-check form-check-inline">
                                                <label class="form-check-label" for="Individual">Individual</label>
                                                <input class="form-check-input" type="radio" name="quotation_for" id="Individual" required=""  value="0" >
                                                
                                            </div>
                                        </div>
                                        <div class="col-6">
                                            <div class="form-check form-check-inline">
                                                <label class="form-check-label" for="company">Company</label>
                                                <input class="form-check-input" type="radio" name="quotation_for" required="" id="company" value="1" checked>
                                                
                                            </div>
                                        </div>
                                            
                                    </div>
                                </div>
                                <div class="col-12">
                                    <div class="form-one__control form-one__control--full">
                                        <input type="text" name="company" id="company" placeholder="Your Company name">
                                    </div>
                                </div>
                                <div class="form-one__control form-one__control--full">
                                    <textarea name="requirement" id="requirement" placeholder="Requirements" required="" ></textarea>
                                            <span style="font-size: 12px;color: #000">Requirement Example : Internet 100MBPS , Data connectivity 200 MBPS , Mail Server</span>
                                </div>
                                <div class="form-one__control form-one__control--full">
                                    <textarea name="address" id="address" placeholder="Your Full Address" required="" ></textarea>
                                </div>
                                
                                <div class="form-one__control form-one__control--full">
                                    <button type="submit" id="submitBtn" class="ienet-btn"> <!-- Submit button -->
                                        <span>Submit<span class="ienet-btn__icon"><i class="fas fa-chevron-right"></i></span></span>
                                    </button>
                                </div>
                            </div>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>
</section>

<section class="faq-one faq-one--home-three">
    <div class="faq-one__bg" style="background-image: url('{{ asset('assets/images/shapes/faq-bg-3.png') }}');"></div>
    <div class="container">
        <div class="row">
            <div class="col-lg-6">
                <div class="faq-one__content">
                    <div class="sec-title text-left">

                        <h6 class="sec-title__tagline bw-split-in-right"><span class="sec-title__tagline__left-border"></span>frequently asked questions<span class="sec-title__tagline__right-border"></span></h6><!-- /.sec-title__tagline -->

                        <h3 class="sec-title__title bw-split-in-left">Why Should <span>Work</span> With Us</h3><!-- /.sec-title__title -->
                    </div><!-- /.sec-title -->
                    <!-- section-title -->
                    <div class="about-two__content__box">
                        <div class="about-two__content__box__icon"><i class="icon-world"></i></div>
                        <h5 class="about-two__content__box__title">Fast Connected</h5>
                        <p class="about-two__content__box__text">
                            Embarrassing hidden in the middle All the Lorem Ipsum<br> generators on the Internet repeat
                            predefined chunks
                        </p>
                    </div>
                    <div class="about-two__content__box">
                        <div class="about-two__content__box__icon"><i class="icon-wifi-router"></i></div>
                        <h5 class="about-two__content__box__title">Free Installations</h5>
                        <p class="about-two__content__box__text">
                            Embarrassing hidden in the middle All the Lorem Ipsum<br> generators on the Internet repeat
                            predefined chunks
                        </p>
                    </div>
                </div><!-- /.faq-one__contact -->
            </div><!-- /.col-lg-6 -->
            <div class="col-lg-6">
                <div class="faq-one__accordion ienet-accrodion" data-grp-name="ienet-accrodion">
                    <div class="accrodion">
                        <div class="accrodion-title">
                            <h4>
                                <span class="accrodion-title__icon"></span><!-- /.accrodion-title__icon -->
                                What is broadband internet?
                            </h4>
                        </div><!-- /.accordian-title -->
                        <div class="accrodion-content">
                            <div class="inner">
                                <p>
                                    Bring to the table win-win survival strategies to ensure proactive domination. At
                                    the end of the day, going forward,
                                    a new normal that has evolved from generation X is on the
                                </p>
                            </div><!-- /.accordian-content -->
                        </div>
                    </div><!-- /.accordian-item -->
                    <div class="accrodion active">
                        <div class="accrodion-title">
                            <h4>
                                <span class="accrodion-title__icon"></span><!-- /.accrodion-title__icon -->
                                How does broadband internet work?
                            </h4>
                        </div><!-- /.accordian-title -->
                        <div class="accrodion-content">
                            <div class="inner">
                                <p>
                                    Bring to the table win-win survival strategies to ensure proactive domination. At
                                    the end of the day, going forward,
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
                        <div class="accrodion-content">
                            <div class="inner">
                                <p>
                                    Bring to the table win-win survival strategies to ensure proactive domination. At
                                    the end of the day, going forward,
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
                        <div class="accrodion-content">
                            <div class="inner">
                                <p>
                                    Bring to the table win-win survival strategies to ensure proactive domination. At
                                    the end of the day, going forward,
                                    a new normal that has evolved from generation X is on the
                                </p>
                            </div><!-- /.accordian-content -->
                        </div>
                    </div><!-- /.accordian-item -->
                </div>
            </div><!-- /.col-lg-6 -->
        </div><!-- /.row -->
    </div><!-- /.container -->
</section><!-- /.faq-one -->

@endsection

@section('scripts')
<script src="{{ asset('assets/admin/plugins/jquery-validation/jquery.validate.min.js') }}"></script>
<script src="{{ asset('assets/admin/plugins/jquery-validation/additional-methods.min.js') }}"></script>

{{-- <script type="text/javascript">
 $(function() {
   $("input[name='quotation_for']").click(function() {
     if ($("#company").is(":checked")) {
       $("#person").show();
     } else {
       $("#person").hide();
     }
   });
 });

</script> --}}
<script>
    $(function () {
    //   $.validator.setDefaults({
    //     submitHandler: function () {
    //       alert( "Form successful submitted!" );
    //     }
    //   });
      $('#contact-form').validate({
        rules: {
          name: {
            required: true,
          },
          email: {
            required: true,
            email: true,
          },
          phone: {
            required: true,
            maxlength: 11,
            minlength: 11,
          },          
          quotation_for: {
            required: true,
          },           
          requirement: {
            required: true,
          },          
          address: {
            required: true,
          },
          
        },
        messages: {
          name: {
            required: "Please enter a Branch Name",
          },          
          email: {
            required: "Please enter a email address",
            email: "Please enter a valid email address"
          },
          phone: {
            required: "Please enter phone number",
          },
          address: {
            required: "Please enter  Branch office address",
          },
          
        },
        errorElement: 'span',
        errorPlacement: function (error, element) {
          error.addClass('invalid-feedback');
          element.closest('.form-group').append(error);
        },
        highlight: function (element, errorClass, validClass) {
          $(element).addClass('is-invalid');
        },
        unhighlight: function (element, errorClass, validClass) {
          $(element).removeClass('is-invalid');
        }
      });
    });

    </script>
@endsection
