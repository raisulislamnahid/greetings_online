@extends('layouts.web.master')
@section('title','Corporate Services')
@section('style')
<style>

  /* Modern UI Styling */
  .services-section {
    background: linear-gradient(135deg, #f8f9fa 0%, #ffffff 100%);
  }
  
  .gradient-overlay {
    background: radial-gradient(circle at 20% 50%, rgba(13, 110, 253, 0.03) 0%, rgba(255, 255, 255, 0) 50%);
  }
  
  .particle {
    animation: float 15s infinite ease-in-out;
  }
  
  .particle-1 {
    width: 300px;
    height: 300px;
    top: -100px;
    left: -100px;
    animation-delay: 0s;
  }
  

  .particle-2 {
    width: 200px;
    height: 200px;
    bottom: -50px;
    right: -50px;
    animation-delay: 3s;
  }
  
  .text-gradient-primary {
    background: #1C3F22;
    -webkit-background-clip: text;
    background-clip: text;
    color: transparent;
  }
  
  .service-card {
    transition: all 0.4s ease;
    border: 1px solid rgba(0, 0, 0, 0.03);
  }
  
  .service-card:hover {
    transform: translateY(-8px);
    box-shadow: 0 12px 30px rgba(13, 110, 253, 0.1) !important;
    border-color: rgba(13, 110, 253, 0.15);
  }
  
  .service-card .hover-shape {
    opacity: 0;
    transition: all 0.6s ease;
  }
  
  .service-card:hover .hover-shape {
    opacity: 1;
  }
  
  .shape-1 {
    width: 200px;
    height: 200px;
    top: -100px;
    right: -100px;
    /* filter: blur(60px); */
  }
  
  .icon-wrapper {
    transition: all 0.3s ease;
  }
  
  .service-card:hover .icon-wrapper {
    background-color: rgba(13, 253, 33, 0.2) !important;
    transform: rotate(5deg);
  }
  
  .btn-link .transition-all {
    transition: all 0.3s ease;
  }
  
  .btn-link:hover .transition-all {
    transform: translateX(4px);
  }
  
  .dot-pulse {
    position: relative;
    width: 8px;
    height: 8px;
    border-radius: 5px;
    background-color: #1C3F22;
    color: transparent;
  }
  
  .dot-pulse::before {
    position: absolute;
    content: "";
    width: 100%;
    height: 100%;
    top: 0;
    left: 0;
    background-color: #1C3F22;
    border-radius: 5px;
    animation: dot-pulse-animation 1.5s infinite ease-in-out;
  }
  
  @keyframes float {
    0%, 100% { transform: translateY(0) rotate(0deg); }
    50% { transform: translateY(-20px) rotate(5deg); }
  }
  
  @keyframes dot-pulse-animation {
    0% { transform: scale(1); opacity: 1; }
    50% { transform: scale(1.5); opacity: 0.5; }
    100% { transform: scale(1); opacity: 1; }
  }
  
  .wow {
    visibility: hidden;
  }
</style>
@endsection
@section('metatag')
<meta name="title" content="Corporate Services | Dhaka Fiber Net Ltd.">
<meta name="description" content="Dhaka Fiber Net Ltd: Reliable, high-speed fiber-optic internet in Dhaka. Affordable plans, seamless connectivity, and 24/7 support for homes and businesses">
<meta name="keywords" content="Dhaka Fiber Net Ltd,Best ISP in Dhaka, High-speed internet provider Dhaka, Unlimited fiber internet plans, Affordable home internet Dhaka, Reliable business internet service, Fast broadband in Dhaka, Dhaka internet deals 2024, Fiber-optic internet provider, 24/7 internet support Dhaka, Wi-Fi solutions for home and office" />

<!-- Open Graph general (Facebook, Pinterest & Google+) -->
<meta property="og:title" content="Corporate Services | Dhaka Fiber Net Ltd.">
<meta property="og:description" content="Dhaka Fiber Net Ltd: Reliable, high-speed fiber-optic internet in Dhaka. Affordable plans, seamless connectivity, and 24/7 support for homes and businesses">
<meta property="og:image" content="{{ asset('assets/images/seo/homeimage.png') }}">

<meta property="og:url" content="{{ url()->current() }}">
<meta property="og:site_name" content="Dhaka Fiber Net Ltd">
<meta property="og:locale" content="bd"> 
<meta property="og:type" content="internet service provider">
<!-- Schema.org for Google -->
<meta itemprop="title" content="Corporate Services | Dhaka Fiber Net Ltd.">
<meta itemprop="description" content="Dhaka Fiber Net Ltd: Reliable, high-speed fiber-optic internet in Dhaka. Affordable plans, seamless connectivity, and 24/7 support for homes and businesses">
<meta itemprop="image" content="{{ asset('assets/images/seo/homeimage.png') }}">

<!-- Twitter -->
<meta name="twitter:card" content="Corporate Services | Dhaka Fiber Net Ltd.">
<meta name="twitter:title" content="Corporate Services | Dhaka Fiber Net Ltd.">
<meta name="twitter:description" content="Dhaka Fiber Net Ltd: Reliable, high-speed fiber-optic internet in Dhaka. Affordable plans, seamless connectivity, and 24/7 support for homes and businesses">
<meta name="twitter:site" content="{{ url()->current() }}">
<meta name="twitter:creator" content="@dfnbd.net">
<meta name="twitter:image:src" content="{{ asset('assets/images/seo/homeimage.png') }}">
<!-- Twitter - Product (e-commerce) -->
<script src="https://www.google.com/recaptcha/api.js?render={{ env('NOCAPTCHA_SITEKEY') }}"></script>
<script>
    grecaptcha.ready(function() {
        grecaptcha.execute('{{ env('NOCAPTCHA_SITEKEY') }}', {action: 'submit'}).then(function(token) {
            document.getElementById("recaptchaResponse").value = token;
        });
    });
</script>
@endsection

@section('content')

<section class="page-header">
    <div class="page-header__bg"></div>
    <div class="page-header__layer"></div>
    <!-- /.page-header__bg -->
    <div class="container">
        <h2 class="page-header__title bw-split-in-left">Corporate Services</h2><!-- /.page-title -->
        <ul class="ienet-breadcrumb list-unstyled">
            <li><a href="{{ url('/') }}">Home</a></li>
            <li><span>Corporate Services</span></li>
        </ul><!-- /.thm-breadcrumb list-unstyled -->
    </div><!-- /.container -->
</section><!-- /.page-header -->


<section class="services-section position-relative overflow-hidden py-12  py-lg-16">
  <!-- Animated background elements -->
  <div class="position-absolute top-0 start-0 w-100 h-100 z-n1">
    <div class="particle particle-1 bg-primary bg-opacity-10 rounded-circle position-absolute"></div>
    <div class="particle particle-2 bg-secondary bg-opacity-10 rounded-circle position-absolute"></div>
    <div class="gradient-overlay position-absolute top-0 start-0 w-100 h-100"></div>
  </div>

  <div class="container position-relative pb-5">
    <!-- Section Header -->
    <div class="text-center mb-10 mb-lg-14 wow fadeInUp mt-5">
      <h2 class="display-5 fw-bold text-dark mb-4">DFN Corporate <span class="text-gradient-primary"> Services</span></h2>
      <p class="lead text-muted opacity-75 mx-auto" style="max-width: 700px;">
        Comprehensive IT solutions designed to empower your business with cutting-edge technology infrastructure
      </p>
    </div>

    <!-- Services Grid -->
    <div class="row g-4 g-lg-6">
      <!-- Service Card 1 -->
      <div class="col-md-6 col-lg-4 wow fadeInUp" data-wow-delay="0.1s">
        <div class="service-card bg-white rounded-4 shadow-sm p-5  d-flex flex-column position-relative overflow-hidden border-0">
          {{-- <div class="icon-wrapper bg-primary bg-opacity-10 rounded-3 p-3 mb-4" style="width: 60px; height: 60px;">
            <i class="fas fa-globe text-success fs-4"></i>
          </div> --}}
          <h3 class="h4 fw-bold mb-3">Domain Registration</h3>
          <p class="text-muted mb-4">Secure your digital identity with premium domain names</p>
          <ul class="list-unstyled mb-4">
            <li class="mb-2 d-flex align-items-center">
              <i class="fas fa-check-circle text-success me-2"></i>
              <span>Brand protection</span>
            </li>
            <li class="mb-2 d-flex align-items-center">
              <i class="fas fa-check-circle text-success me-2"></i>
              <span>DNS management</span>
            </li>
            <li class="d-flex align-items-center">
              <i class="fas fa-check-circle text-success me-2"></i>
              <span>WHOIS privacy</span>
            </li>
          </ul>
          <a href="{{ url('/service/domain-registration') }}" class="btn btn-link text-primary ps-0 mt-auto align-self-start d-flex align-items-center">
            Explore <i class="fas fa-arrow-right ms-2 transition-all"></i>
          </a>
          <div class="hover-shape position-absolute top-0 end-0 w-100 h-100 overflow-hidden z-n1">
            <div class="shape shape-1 bg-success bg-opacity-5 rounded-circle position-absolute"></div>
          </div>
        </div>
      </div>

      <!-- Service Card 2 -->
      <div class="col-md-6 col-lg-4 wow fadeInUp" data-wow-delay="0.2s">
        <div class="service-card bg-white rounded-4 shadow-sm p-5  d-flex flex-column position-relative overflow-hidden border-0">
          {{-- <div class="icon-wrapper bg-primary bg-opacity-10 rounded-3 p-3 mb-4" style="width: 60px; height: 60px;">
            <i class="fas fa-server text-success fs-4"></i>
          </div> --}}
          <h3 class="h4 fw-bold mb-3">Cloud Hosting</h3>
          <p class="text-muted mb-4">Scalable hosting solutions with enterprise-grade reliability</p>
          <ul class="list-unstyled mb-4">
            <li class="mb-2 d-flex align-items-center">
              <i class="fas fa-check-circle text-success me-2"></i>
              <span>99.99% uptime</span>
            </li>
            <li class="mb-2 d-flex align-items-center">
              <i class="fas fa-check-circle text-success me-2"></i>
              <span>Auto-scaling</span>
            </li>
            <li class="d-flex align-items-center">
              <i class="fas fa-check-circle text-success me-2"></i>
              <span>DDoS protection</span>
            </li>
          </ul>
          <a href="{{ url('/service/web-hosting') }}" class="btn btn-link text-primary ps-0 mt-auto align-self-start d-flex align-items-center">
            Explore <i class="fas fa-arrow-right ms-2 transition-all"></i>
          </a>
          <div class="hover-shape position-absolute top-0 end-0 w-100 h-100 overflow-hidden z-n1">
            <div class="shape shape-1 bg-success bg-opacity-5 rounded-circle position-absolute"></div>
          </div>
        </div>
      </div>

      <!-- Service Card 3 -->
      <div class="col-md-6 col-lg-4 wow fadeInUp" data-wow-delay="0.3s">
        <div class="service-card bg-white rounded-4 shadow-sm p-5  d-flex flex-column position-relative overflow-hidden border-0">
          {{-- <div class="icon-wrapper bg-primary bg-opacity-10 rounded-3 p-3 mb-4" style="width: 60px; height: 60px;">
            <i class="fas fa-code text-success fs-4"></i>
          </div> --}}
          <h3 class="h4 fw-bold mb-3">Web Development</h3>
          <p class="text-muted mb-4">Custom digital solutions tailored to your business needs</p>
          <ul class="list-unstyled mb-4">
            <li class="mb-2 d-flex align-items-center">
              <i class="fas fa-check-circle text-success me-2"></i>
              <span>Responsive design</span>
            </li>
            <li class="mb-2 d-flex align-items-center">
              <i class="fas fa-check-circle text-success me-2"></i>
              <span>CMS integration</span>
            </li>
            <li class="d-flex align-items-center">
              <i class="fas fa-check-circle text-success me-2"></i>
              <span>E-commerce ready</span>
            </li>
          </ul>
          <a href="{{ url('/service/website-design-development') }}" class="btn btn-link text-primary ps-0 mt-auto align-self-start d-flex align-items-center">
            Explore <i class="fas fa-arrow-right ms-2 transition-all"></i>
          </a>
          <div class="hover-shape position-absolute top-0 end-0 w-100 h-100 overflow-hidden z-n1">
            <div class="shape shape-1 bg-success bg-opacity-5 rounded-circle position-absolute"></div>
          </div>
        </div>
      </div>

      <!-- Service Card 4 -->
      <div class="col-md-6 col-lg-4 wow fadeInUp" data-wow-delay="0.4s">
        <div class="service-card bg-white rounded-4 shadow-sm p-5 d-flex flex-column position-relative overflow-hidden border-0">
          {{-- <div class="icon-wrapper bg-primary bg-opacity-10 rounded-3 p-3 mb-4" style="width: 60px; height: 60px;">
            <i class="fas fa-envelope text-success fs-4"></i>
          </div> --}}
          <h3 class="h4 fw-bold mb-3">Email Solutions</h3>
          <p class="text-muted mb-4">Professional communication for your organization</p>
          <ul class="list-unstyled mb-4">
            <li class="mb-2 d-flex align-items-center">
              <i class="fas fa-check-circle text-success me-2"></i>
              <span>Custom domains</span>
            </li>
            <li class="mb-2 d-flex align-items-center">
              <i class="fas fa-check-circle text-success me-2"></i>
              <span>Advanced security</span>
            </li>
            <li class="d-flex align-items-center">
              <i class="fas fa-check-circle text-success me-2"></i>
              <span>100GB storage</span>
            </li>
          </ul>
          <a href="{{ url('/service/dfn-corporate-email-services') }}" class="btn btn-link text-primary ps-0 mt-auto align-self-start d-flex align-items-center">
            Explore <i class="fas fa-arrow-right ms-2 transition-all"></i>
          </a>
          <div class="hover-shape position-absolute top-0 end-0 w-100 h-100 overflow-hidden z-n1">
            <div class="shape shape-1 bg-success bg-opacity-5 rounded-circle position-absolute"></div>
          </div>
        </div>
      </div>

      <!-- Service Card 5 -->
      <div class="col-md-6 col-lg-4 wow fadeInUp" data-wow-delay="0.5s">
        <div class="service-card bg-white rounded-4 shadow-sm p-5 d-flex flex-column position-relative overflow-hidden border-0">
          {{-- <div class="icon-wrapper bg-primary bg-opacity-10 rounded-3 p-3 mb-4" style="width: 60px; height: 60px;">
            <i class="fas fa-shield-alt text-success fs-4"></i>
          </div> --}}
          <h3 class="h4 fw-bold mb-3">Cyber Security</h3>
          <p class="text-muted mb-4">Protect your digital assets from modern threats</p>
          <ul class="list-unstyled mb-4">
            <li class="mb-2 d-flex align-items-center">
              <i class="fas fa-check-circle text-success me-2"></i>
              <span>24/7 monitoring</span>
            </li>
            <li class="mb-2 d-flex align-items-center">
              <i class="fas fa-check-circle text-success me-2"></i>
              <span>Vulnerability scans</span>
            </li>
            <li class="d-flex align-items-center">
              <i class="fas fa-check-circle text-success me-2"></i>
              <span>Incident response</span>
            </li>
          </ul>
          <a href="{{ url('/service/cyber-security-network-firewall-solution') }}" class="btn btn-link text-primary ps-0 mt-auto align-self-start d-flex align-items-center">
            Explore <i class="fas fa-arrow-right ms-2 transition-all"></i>
          </a>
          <div class="hover-shape position-absolute top-0 end-0 w-100 h-100 overflow-hidden z-n1">
            <div class="shape shape-1 bg-success bg-opacity-5 rounded-circle position-absolute"></div>
          </div>
        </div>
      </div>

      <!-- Service Card 6 -->
      <div class="col-md-6 col-lg-4 wow fadeInUp" data-wow-delay="0.6s">
        <div class="service-card bg-white rounded-4 shadow-sm p-5 d-flex flex-column position-relative overflow-hidden border-0">
          {{-- <div class="icon-wrapper bg-primary bg-opacity-10 rounded-3 p-3 mb-4" style="width: 60px; height: 60px;">
            <i class="fas fa-phone text-success fs-4"></i>
          </div> --}}
          <h3 class="h4 fw-bold mb-3">IP & Voice Solutions</h3>
          <p class="text-muted mb-4">Empower Your Business with Smart, Scalable Voice Solutions</p>
          <ul class="list-unstyled mb-4">
            <li class="mb-2 d-flex align-items-center">
              <i class="fas fa-check-circle text-success me-2"></i>
              <span>Hosted IPPBX Solution</span>
            </li>
            <li class="mb-2 d-flex align-items-center">
              <i class="fas fa-check-circle text-success me-2"></i>
              <span>Hybrid IPPBX Solution</span>
            </li>
            <li class="d-flex align-items-center">
              <i class="fas fa-check-circle text-success me-2"></i>
              <span>On-Premises IPPBX Solution</span>
            </li>
          </ul>
          <a href="{{ url('/service/ip-telephony-voice-communication-solutions') }}" class="btn btn-link text-primary ps-0 mt-auto align-self-start d-flex align-items-center">
            Explore <i class="fas fa-arrow-right ms-2 transition-all"></i>
          </a>
          <div class="hover-shape position-absolute top-0 end-0 w-100 h-100 overflow-hidden z-n1">
            <div class="shape shape-1 bg-success bg-opacity-5 rounded-circle position-absolute"></div>
          </div>
        </div>
      </div>
    </div>

  </div>
</section>


<!-- Feature Start -->
<section class="feature-one feature-one--home-two">
    <div class="container">
        <div class="sec-title text-center">

            <h6 class="sec-title__tagline bw-split-in-right"><span class="sec-title__tagline__left-border"></span>Our facility<span class="sec-title__tagline__right-border"></span></h6><!-- /.sec-title__tagline -->

            <h3 class="sec-title__title bw-split-in-left">Why Choose Our <span>Corporate Internet</span> Services? </h3><!-- /.sec-title__title -->
        </div><!-- /.sec-title -->
        <div class="row">
            <div class="col-lg-4 wow fadeInLeft" data-wow-delay="00ms">
                <div class="feature-one__box">
                    <div class="feature-one__box__icon"><i class="icon-dashboard"></i></div>
                    <h5 class="feature-one__box__title">Ultra-Speed Connection</h5>
                    <p class="feature-one__box__text">
                        Scalable bandwidth to meet your growing business needs.
                    </p>
                </div>
                

            </div>
            <div class="col-lg-4 wow fadeInUp" data-wow-delay="100ms">
                <div class="feature-one__image">
                    <div class="feature-one__image__one">
                        <img src="{{ asset('assets/images/resources/feature-1-2.jpg') }} " alt="Dhaka Fiber net">
                    </div>
                    <div class="feature-one__image__border">
                        <img src="{{ asset('assets/images/shapes/feature-shape-2.png') }} " alt="Dhaka Fiber net">
                    </div>
                </div>
            </div>
            <div class="col-lg-4 wow fadeInRight" data-wow-delay="00ms">
                {{-- <div class="feature-one__box">
                    <div class="feature-one__box__icon"><i class="icon-wifi-router"></i></div>
                    <h5 class="feature-one__box__title">100% free installation</h5>
                    <p class="feature-one__box__text">
                        99.9% uptime guarantee for maximum reliability.
                    </p>
                </div> --}}
                <div class="feature-one__box">
                    <div class="feature-one__box__icon"><i class="icon-support"></i></div>
                    <h5 class="feature-one__box__title">fast support 24/7</h5>
                    <p class="feature-one__box__text">
                        Customizable solutions to fit your specific requirements.
                    </p>
                </div>
                {{-- <div class="feature-one__box">
                    <div class="feature-one__box__icon"><i class="icon-4k"></i></div>
                    <h5 class="feature-one__box__title">4K And 8K quality</h5>
                    <p class="feature-one__box__text">
                        Nulla facilisi. Pellentesque imperdiet,<br> sem et commodo interdum, justo velit.
                    </p>
                </div> --}}
            </div>
        </div>
    </div>
</section>
<!-- Feature End -->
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
                    <div class="contact-one__form__bg" style="background-image: url(assets/images/shapes/contact-bg-1.png);"></div> <!-- Form background -->
                    <div class="row">
                        <div class="col-md-12">
                            <div class="form-one__group"> <!-- Form group -->
                                <div class="form-one__control form-one__control--full">
                                    <input type="text" name="name" id="name" placeholder="Name *" required>
                                </div>
                                <div class="col-12">
                                    <div class="form-one__control form-one__control--full">
                                        <input type="text" name="email" id="email" placeholder="Email *" required>
                                    </div>
                                </div>
                                <div class="col-12">
                                    <div class="form-one__control form-one__control--full">
                                        <input type="text" name="phone" id="phone" placeholder="Phone *" required>
                                    </div>
                                </div>
                                {{-- <div class="col-12">
                                    <div class="row">
                                        <div class="col-6">
                                            <div class="form-check form-check-inline">
                                                <label class="form-check-label" for="Individual">Individual</label>
                                                <input class="form-check-input" type="radio" name="quotation_for" id="Individual"  value="0" >
                                                
                                            </div>
                                        </div>
                                        <div class="col-6">
                                            <div class="form-check form-check-inline">
                                                <label class="form-check-label" for="company">Company</label>
                                                <input class="form-check-input" type="radio" name="quotation_for" id="company" value="1" checked>
                                                
                                            </div>
                                        </div>
                                            
                                    </div>
                                </div>
                                <div class="col-12"> --}}
                                    <div class="form-one__control form-one__control--full">
                                        <input type="text" name="company" id="company" placeholder="Your Company name ">
                                    </div>
                                {{-- </div> --}}
                                <div class="form-one__control form-one__control--full">
                                    <textarea name="requirement" id="requirement" placeholder="Requirements * " required></textarea>
                                            <span style="font-size: 12px;color: #000">Requirement Example : Internet 100MBPS , Data connectivity 200 MBPS , Mail Server</span>
                                </div>
                                <div class="form-one__control form-one__control--full">
                                    <textarea name="address" id="address" placeholder="Your Full Address * " required ></textarea>
                                </div>
                                <div class="form-one__control form-one__control--full">
                                    <div class="g-recaptcha" name="recaptcha" data-sitekey="{{ env('GOOGLE_RECAPTCHA_KEY') }}" data-callback="enableSubmit"></div>
                                    @if ($errors->has('g-recaptcha-response'))
                                        <span class="text-danger">{{ $errors->first('g-recaptcha-response') }}</span>
                                    @endif
                                
                                <div class="form-one__control form-one__control--full">
                                    <button type="submit" class="ienet-btn"> <!-- Submit button -->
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
    <div class="faq-one__bg" style="background-image: url(assets/images/shapes/faq-bg-3.png);"></div>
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
            <div class="col-lg-12 pt-5">
              <p>
                <a href="{{ url('/') }}">DFN Internet</a> delivers secure and high-performance <a href="{{ url('/package/corporate-services') }}">corporate internet solutions in Bangladesh</a>  designed to meet the demands of modern businesses. Our dedicated corporate broadband and fiber internet services ensure high-speed connectivity, low latency, and maximum uptime for offices, enterprises, and organizations. With guaranteed bandwidth, scalable internet packages, and 24/7 priority technical support, DFN Internet helps businesses stay connected, productive, and competitive with reliable <a href="{{ url('/package/corporate-services') }}">business internet services in BD</a>.
              </p>
            </div>
        </div><!-- /.row -->
    </div><!-- /.container -->
</section><!-- /.faq-one -->

@endsection

@section('scripts')
<script>
  // Initialize animations when page loads
  document.addEventListener('DOMContentLoaded', function() {
    new WOW().init();
  });
</script>
@endsection