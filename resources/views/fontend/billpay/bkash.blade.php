@extends('layouts.web.master')
@section('title', 'bKash Payment | Dhaka Fiber Net Ltd.')
@section('style')
<style>
    /* Hero Section */
    .payment-method-hero-section {
        background-color: #f8f9fa;
        border-radius: 15px;
        padding: 40px;
        margin-top: 30px;
        position: relative;
        overflow: hidden;
    }
    
    .payment-method-hero-text-content h1 {
        font-size: 2.5rem;
        font-weight: 700;
        color: var(--thm-black);
        line-height: 1.3;
        margin-bottom: 25px;
    }
    
    .payment-method-hero-text-content h1 span {
        display: inline-block;
    }
    
    .payment-method-hero-button {
        display: inline-flex;
        align-items: center;
        background-color: #E21371;
        color: white;
        padding: 12px 25px;
        border-radius: 5px;
        font-weight: 600;
        text-transform: uppercase;
        transition: all 0.3s ease;
        border: 2px solid #E21371;
    }
    
    .payment-method-hero-button:hover {
        background-color: transparent;
        color: #E21371;
    }
    
    .payment-method-hero-button img {
        margin-right: 10px;
        height: 20px;
    }
    
    .payment-method-hero-image-content img {
        max-height: 300px;
    }
    
    /* Toggle Switch */
    .toggle-container {
        position: relative;
        display: flex;
        background-color: #f1f1f1;
        border-radius: 30px;
        padding: 5px;
        width: 250px;
        margin: 20px 0;
    }
    
    .toggle-background {
        position: absolute;
        top: 5px;
        left: 5px;
        width: 120px;
        height: calc(100% - 10px);
        background-color: var(--thm-base);
        border-radius: 30px;
        transition: all 0.3s ease;
    }
    
    .toggle-option {
        position: relative;
        z-index: 1;
        flex: 1;
        text-align: center;
        padding: 8px 0;
        cursor: pointer;
        color: var(--thm-black);
        font-weight: 500;
        transition: color 0.3s ease;
        border: #E21371 1px solid;
        border-radius: 30px;
        margin: 0px 2px;
        padding: 0px 6px;
    }

    input[type="radio"] {
        display: none;
    }
    
    #certificates:checked ~ .toggle-background {
        transform: translateX(120px);
    }
    
    #awards:checked ~ .toggle-option:first-child,
    #certificates:checked ~ .toggle-option:last-child {
        color: #E21371;
    }
    
    /* Slider Section */
    .app-steps-sliders {
        position: relative;
        padding: 0 40px;
    }
    
    .slide-container {
        text-align: center;
        padding: 20px;
    }
    
    .slide-container img {
        max-width: 400px;
        height: auto;
        border-radius: 10px;
        box-shadow: 0 5px 15px rgba(0, 0, 0, 0.1);
        margin-bottom: 20px;
        /* clip-path: inset(0 0 35% 0); */
    }
    
    .payment-instruction-card {
        background: white;
        padding: 25px;
        border-radius: 10px;
        box-shadow: 0 5px 15px rgba(0, 0, 0, 0.05);
        margin-top: -30px; /* Pull up slightly over the image */
        position: relative;
        z-index: 2;
        max-width: 90%;
        margin-left: auto;
        margin-right: auto;
        bottom: 126px;
    }
    
    .payment-instruction-card h3 {
        color: var(--thm-base);
        margin-bottom: 10px;
    }
    
    .payment-instruction-card p {
        color: var(--thm-text);
    }
    
    /* Progress Bar */
    .my-slider-progress {
        background: #e0e0e0;
        border-radius: 3px;
        height: 5px;
        width: 80%;
        margin-top: 20px;
    }
    
    .my-slider-progress-bar {
        background: var(--thm-base);
        height: 5px;
        border-radius: 3px;
        width: 0;
    }
    
    /* Custom Arrows */
    .custom-splide-arrow {
        position: absolute;
        top: 30%;
        transform: translateY(-50%);
        width: 40px;
        height: 40px;
        background: white;
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        box-shadow: 0 2px 10px rgba(0, 0, 0, 0.1);
        cursor: pointer;
        z-index: 1;
        color: var(--thm-base);
    }
    
    .custom-splide-arrow-left {
        left: 0;
    }
    
    .custom-splide-arrow-right {
        right: 0;
    }
    
    .custom-splide-arrow.disabled {
        opacity: 0.5;
        cursor: not-allowed;
    }
    
    /* Responsive */
    @media (max-width: 768px) {
        .payment-method-hero-section {
            flex-direction: column;
            text-align: center;
            padding: 30px 20px;
        }
        
        .payment-method-hero-text-content h1 {
            font-size: 1.8rem;
        }
        
        .payment-method-hero-image-content img {
            max-height: 200px;
            margin-top: 20px;
        }
        
        .app-steps-sliders {
            padding: 0 20px;
        }
    }
</style>
@endsection

@section('content')
<!-- Page Header -->
<section class="page-header ">
    <div class="page-header__bg" style="background-image: url(assets/images/backgrounds/page-header-bg-1.jpg);"></div>
    <div class="page-header__layer"></div>
    <div class="container">
        <h2 class="page-header__title bw-split-in-left">bKash Payment</h2>
        <ul class="ienet-breadcrumb list-unstyled">
            <li><a href="{{ url('/') }}">Home</a></li>
            <li><a href="{{ url('/pay-bill') }}">Pay Bill</a></li>
            <li><span>bKash</span></li>
        </ul>
    </div>
</section>


<!-- Payment Steps Section -->
<section class="container pt-5">
    {{-- <h1 class="section-title__title text-center">How to Pay with bKash</h1>
  
    <div class="d-flex justify-content-center mb-3">
        <div class="toggle-container">
            <input type="radio" name="award-toggle" id="awards" checked>
            <input type="radio" name="award-toggle" id="certificates">
            <div class="toggle-background"></div>
            <label class="toggle-option" onclick="showCustomTab('tab-app', '.tab-pane')" for="awards">bKash App</label>
            <label class="toggle-option" onclick="showCustomTab('tab-dial', '.tab-pane')" for="certificates">Self Care App</label>
        </div>
    </div>
   --}}
    <div class="tab-content">
        <!-- App Steps -->
        <div class="tab-pane fade show active" id="tab-app" role="tabpanel" aria-labelledby="tab-app-tab">
            <section id="app-slider" class="splide app-steps-sliders" aria-label="App Steps Slider">
                <div class="splide__track">
                    <ul class="splide__list">
                        
                        <li class="splide__slide">
                            <div class="slide-container">
                                <img src="{{ asset('assets/images/billpay/bkash/bkash_1.png') }}" 
                                     data-src="{{ asset('assets/images/billpay/bkash/bkash_1.png') }}" 
                                     alt="Step 2" class="lazyload">
                                <div class="payment-instruction-card">
                                    <h3 class="fw-bold">Step 1</h3>
                                    <p class="text-muted">Select Pay Bill option from Bikash App</p>
                                </div>
                            </div>
                        </li>
                        <li class="splide__slide">
                            <div class="slide-container">
                                <img src="{{ asset('assets/images/billpay/bkash/bkash_2.png') }}" 
                                     data-src="{{ asset('assets/images/billpay/bkash/bkash_2.png') }}" 
                                     alt="Step 2" class="lazyload">
                                <div class="payment-instruction-card">
                                    <h3 class="fw-bold">Step 2</h3>
                                    <p class="text-muted">Click on the Internet icon from here</p>
                                </div>
                            </div>
                        </li>
                        <li class="splide__slide">
                            <div class="slide-container">
                                <img src="{{ asset('assets/images/billpay/bkash/bkash_3.png') }}" 
                                     data-src="{{ asset('assets/images/billpay/bkash/bkash_3.png') }}" 
                                     alt="Step 2" class="lazyload">
                                <div class="payment-instruction-card">
                                    <h3 class="fw-bold">Step 3</h3>
                                    <p class="text-muted">Select Dhaka Fiber Net Ltd. from here</p>
                                </div>
                            </div>
                        </li>
                        <li class="splide__slide">
                            <div class="slide-container">
                                <img src="{{ asset('assets/images/billpay/bkash/bkash_4.png') }}" 
                                     data-src="{{ asset('assets/images/billpay/bkash/bkash_4.png') }}" 
                                     alt="Step 2" class="lazyload">
                                <div class="payment-instruction-card">
                                    <h3 class="fw-bold">Step 4</h3>
                                    <p class="text-muted">Enter your DFN Internet User ID</p>
                                </div>
                            </div>
                        </li>
                        <li class="splide__slide">
                            <div class="slide-container">
                                <img src="{{ asset('assets/images/billpay/bkash/bkash_5.png') }}" 
                                     data-src="{{ asset('assets/images/billpay/bkash/bkash_5.png') }}" 
                                     alt="Step 2" class="lazyload">
                                <div class="payment-instruction-card">
                                    <h3 class="fw-bold">Step 5</h3>
                                    <p class="text-muted">Check if everything is okay.</p>
                                </div>
                            </div>
                        </li>
                        <li class="splide__slide">
                            <div class="slide-container">
                                <img src="{{ asset('assets/images/billpay/bkash/bkash_6.png') }}" 
                                     data-src="{{ asset('assets/images/billpay/bkash/bkash_6.png') }}" 
                                     alt="Step 2" class="lazyload">
                                <div class="payment-instruction-card">
                                    <h3 class="fw-bold">Step 6</h3>
                                    <p class="text-muted">Enter your Bkash Account PIN number</p>
                                </div>
                            </div>
                        </li>
                        <li class="splide__slide">
                            <div class="slide-container">
                                <img src="{{ asset('assets/images/billpay/bkash/bkash_7.png') }}" 
                                     data-src="{{ asset('assets/images/billpay/bkash/bkash_7.png') }}" 
                                     alt="Step 2" class="lazyload">
                                <div class="payment-instruction-card">
                                    <h3 class="fw-bold">Step 7</h3>
                                    <p class="text-muted">Tap and hold the bottom of the screen.</p>
                                </div>
                            </div>
                        </li>
                        <li class="splide__slide">
                            <div class="slide-container">
                                <img src="{{ asset('assets/images/billpay/bkash/bkash_8.png') }}" 
                                     data-src="{{ asset('assets/images/billpay/bkash/bkash_8.png') }}" 
                                     alt="Step 2" class="lazyload">
                                <div class="payment-instruction-card">
                                    <h3 class="fw-bold">Step 8</h3>
                                    <p class="text-muted">If Bill Pay is successful, this message will be displayed</p>
                                </div>
                            </div>
                        </li>
                        
                        
                    </ul>
                </div>
                
                <div class="custom-splide-arrow custom-splide-arrow-left disabled">
                    <i class="fas fa-chevron-left"></i>
                </div>
                <div class="custom-splide-arrow custom-splide-arrow-right">
                    <i class="fas fa-chevron-right"></i>
                </div>
            </section>
        </div>
        
        <!-- Dial Steps -->
        <div class="tab-pane fade" id="tab-dial" role="tabpanel" aria-labelledby="tab-dial-tab">
            <section id="dial-slider" class="splide app-steps-sliders" aria-label="Dial Steps Slider">
                <div class="splide__track">
                    <ul class="splide__list">
                        <li class="splide__slide">
                            <div class="slide-container">
                                <img src="{{ asset('assets/images/payment/loader.svg') }}" 
                                     data-src="{{ asset('media/payment_steps/dial_steps/DDN_payment_page-26-min.jpg') }}" 
                                     alt="Step 1" class="lazyload">
                                <div class="payment-instruction-card">
                                    <h3 class="fw-bold">Step 1</h3>
                                    <p class="text-muted">Dial *247# from your phone's dialer</p>
                                </div>
                            </div>
                        </li>
                        
                        <li class="splide__slide">
                            <div class="slide-container">
                                <img src="{{ asset('assets/images/payment/loader.svg') }}" 
                                     data-src="{{ asset('media/payment_steps/dial_steps/DDN_payment_page-27-min.jpg') }}" 
                                     alt="Step 2" class="lazyload">
                                <div class="payment-instruction-card">
                                    <h3 class="fw-bold">Step 2</h3>
                                    <p class="text-muted">Select option 4 (Payment) from the bKash menu</p>
                                </div>
                            </div>
                        </li>
                        
                        <!-- Add remaining 5 steps similarly -->
                        
                    </ul>
                </div>
                
                <div class="d-flex justify-content-center my-2">
                    <div class="my-slider-progress">
                        <div class="my-slider-progress-bar"></div>
                    </div>
                </div>
                
                <div class="custom-splide-arrow custom-splide-arrow-left disabled">
                    <i class="fas fa-chevron-left"></i>
                </div>
                <div class="custom-splide-arrow custom-splide-arrow-right">
                    <i class="fas fa-chevron-right"></i>
                </div>
            </section>
        </div>
    </div>
</section>

@endsection

<!-- JavaScript for Slider Functionality -->
@section('scripts')
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/@splidejs/splide@4.1.3/dist/css/splide.min.css">
<script src="https://cdn.jsdelivr.net/npm/@splidejs/splide@4.1.3/dist/js/splide.min.js"></script>

<script>
    document.addEventListener('DOMContentLoaded', function () {
        // App Steps Slider
        const appSlider = new Splide('#app-slider', {
            type: 'slide',
            perPage: 1,
            pagination: false,
            arrows: false,
            drag: true,
            snap: true,
            waitForTransition: false
        }).mount();

        // Dial Steps Slider
        const dialSlider = new Splide('#dial-slider', {
            type: 'slide',
            perPage: 1,
            pagination: false,
            arrows: false,
            drag: true,
            snap: true,
            waitForTransition: false
        }).mount();

        // Progress bar and arrow controls for app slider
        const appProgressBar = document.querySelector('#app-slider .my-slider-progress-bar');
        const appArrows = document.querySelectorAll('#app-slider .custom-splide-arrow');

        // Progress bar and arrow controls for dial slider
        const dialProgressBar = document.querySelector('#dial-slider .my-slider-progress-bar');
        const dialArrows = document.querySelectorAll('#dial-slider .custom-splide-arrow');

        function updateSliderUI(slider, progressBar, arrows) {
            const totalSlides = slider.Components.Slides.get().length;
            const currentIndex = slider.index;
            const rate = (currentIndex + 1) / totalSlides;

            if (progressBar) {
                progressBar.style.width = `${rate * 100}%`;
            }

            if (arrows.length === 2) {
                arrows[0].classList.toggle('disabled', currentIndex === 0);
                arrows[1].classList.toggle('disabled', currentIndex === totalSlides - 1);
            }
        }

        // On slide change or mount, update UI
        appSlider.on('mounted move', function () {
            updateSliderUI(appSlider, appProgressBar, appArrows);
        });

        dialSlider.on('mounted move', function () {
            updateSliderUI(dialSlider, dialProgressBar, dialArrows);
        });

        // Custom arrow click events
        document.querySelectorAll('.custom-splide-arrow-left').forEach(arrow => {
            arrow.addEventListener('click', function () {
                if (this.classList.contains('disabled')) return;
                if (this.closest('#app-slider')) appSlider.go('-1');
                if (this.closest('#dial-slider')) dialSlider.go('-1');
            });
        });

        document.querySelectorAll('.custom-splide-arrow-right').forEach(arrow => {
            arrow.addEventListener('click', function () {
                if (this.classList.contains('disabled')) return;
                if (this.closest('#app-slider')) appSlider.go('+1');
                if (this.closest('#dial-slider')) dialSlider.go('+1');
            });
        });
    });

    // Switch between tabs and refresh slider when needed
    function showCustomTab(tabId, tabPaneClass) {
        const tabPanes = document.querySelectorAll(tabPaneClass);

        tabPanes.forEach(pane => {
            pane.classList.remove('show', 'active');

            if (pane.id === tabId) {
                pane.classList.add('show', 'active');

                if (tabId === 'tab-app' && document.querySelector('#app-slider')?.splide) {
                    document.querySelector('#app-slider').splide.refresh();
                }

                if (tabId === 'tab-dial' && document.querySelector('#dial-slider')?.splide) {
                    document.querySelector('#dial-slider').splide.refresh();
                }
            }
        });
    }
</script>
@endsection
