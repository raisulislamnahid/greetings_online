@extends('layouts.web.master')

@section('title', 'Track Your Order')

@section('metatag')
    <!-- Primary Meta Tags -->
    <meta name="title" content="Track Your Order | Dhaka Fiber Net Ltd.">
    <meta name="description" content="Track your Dhaka Fiber Net order status in real-time. Enter your order ID to get instant updates on your internet service installation or equipment delivery.">
    <meta name="keywords" content="order tracking, track internet order, Dhaka Fiber Net order status, internet service tracking, broadband order tracking Dhaka" />

    <!-- Open Graph / Facebook -->
    <meta property="og:type" content="website">
    <meta property="og:url" content="{{ url()->current() }}">
    <meta property="og:title" content="Track Your Order | Dhaka Fiber Net Ltd.">
    <meta property="og:description" content="Track your Dhaka Fiber Net order status in real-time. Enter your order ID to get instant updates.">
    <meta property="og:image" content="{{ asset('assets/images/seo/tracking-image.png') }}">
    <meta property="og:site_name" content="Dhaka Fiber Net Ltd">
    <meta property="og:locale" content="en_BD">

    <!-- Twitter -->
    <meta name="twitter:card" content="summary_large_image">
    <meta name="twitter:title" content="Track Your Order | Dhaka Fiber Net Ltd.">
    <meta name="twitter:description" content="Track your Dhaka Fiber Net order status in real-time. Enter your order ID to get instant updates.">
    <meta name="twitter:image" content="{{ asset('assets/images/seo/tracking-image.png') }}">
    <meta name="twitter:site" content="@dfnbd">
    <meta name="twitter:creator" content="@dfnbd">

    <!-- Schema.org markup for Google -->
    <meta itemprop="name" content="Track Your Order | Dhaka Fiber Net Ltd.">
    <meta itemprop="description" content="Track your Dhaka Fiber Net order status in real-time. Enter your order ID to get instant updates.">
    <meta itemprop="image" content="{{ asset('assets/images/seo/tracking-image.png') }}">
@endsection

@section('content')
    <!-- Page Header Start -->
    <section class="page-header">
        <div class="page-header__bg"></div>
        <div class="page-header__layer"></div>
        <div class="container">
            <h2 class="page-header__title bw-split-in-left">Order Tracking</h2>
            <ul class="ienet-breadcrumb list-unstyled">
                <li><a href="{{ url('/') }}">Home</a></li>
                <li><a href="{{ url('/products') }}">Products</a></li>
                <li>Track Order</li>
            </ul>
        </div>
    </section>
    <!-- Page Header End -->

    <!-- Order Tracking Section Start -->
    <section class="trusted-client-section fix section-padding pt-4 pb-4">
        <div class="container">
            <div class="trusted-client-wrapper">
                <div class="row g-4 align-items-center">
                    <div class="col-xl-5">
                        <div class="trusted-client-image bg-cover" 
                             style="background-image: url('{{ asset('assets/images/5656323.avif') }}'); min-height: 400px;">
                            {{-- <div class="icon-box">
                                <img src="assets/img/circle.png" alt="circle decoration" class="text-circle">
                                <div class="icon">
                                    <img src="assets/img/icon.png" alt="icon">
                                </div>
                            </div> --}}
                        </div>
                    </div>
                    
                    <div class="col-xl-7 pt-2">
                        <div class="trusted-content ps-xl-4">
                            <div class="section-title">
                                <h2 class="wow fadeInUp" data-wow-delay=".3s">
                                    Track Your Order
                                </h2>
                            </div>
                            
                            <p class="mt-4 wow fadeInUp" data-wow-delay=".5s">
                                Please enter your Order ID to check your order status
                            </p>
                            
                            <div class="search_widget mt-4 wow fadeInUp" data-wow-delay=".7s">
                                <form role="search" method="get" 
                                      action="{{ route('shop.order_tracking_info') }}">
                                    
                                    <div class="input-group">
                                        <input type="text" 
                                               name="order_id" 
                                               id="order_id" 
                                               class="form-control" 
                                               placeholder="Enter your order ID " 
                                               required>
                                        <button type="submit" class="ienet-btn" aria-label="Track Order">
                                            <span><i class="icon-search"></i> Track</span>
                                        </button>
                                    </div>
                                </form>
                            </div>

                            <!-- Help Text -->
                            <p class="mt-3 small text-muted wow fadeInUp" data-wow-delay=".9s">
                                <i class="icon-info-circle"></i> 
                                Your order ID can be found in your confirmation email or invoice.
                            </p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
    <!-- Order Tracking Section End -->

    <!-- Additional Information Section (Optional) -->
    <section class="help-section section-padding pt-5">
        <div class="container">
            <div class="row">
                <div class="col-12">
                    <div class="help-content text-center">
                        <h3 class="h5">Need Help?</h3>
                        <p class="mb-0">
                            If you're having trouble tracking your order, please 
                            <a href="{{ url('/contact') }}">contact our support team</a> 
                            or call us at <a href="tel:09611688988">09611688988</a>
                        </p>
                    </div>
                </div>
            </div>
        </div>
    </section>
@endsection

@section('style')
<style>
/* Additional custom styles if needed */
.trusted-client-image {
    border-radius: 20px;
    box-shadow: 0 10px 30px rgba(0,0,0,0.1);
    min-height: 400px;
    background-position: center;
    background-size: cover;
    background-repeat: no-repeat;
}

.search_widget .input-group {
    max-width: 500px;
}

.search_widget .ienet-btn {
    padding: 12px 25px;
    color: #fff;
    border-radius: 0 5px 5px 0;
    transition: all 0.3s ease;
}

.search_widget .ienet-btn:hover {
    background: var(--primary-dark, #0056b3);
}

.search_widget .form-control {
    padding: 12px 20px;
    border: 1px solid #ddd;
    border-radius: 5px 0 0 5px;
    font-size: 16px;
}

.search_widget .form-control:focus {
    outline: none;
    border-color: var(--primary-color, #007bff);
    box-shadow: 0 0 0 2px rgba(0,123,255,0.25);
}

.help-section {
    background-color: #f8f9fa;
}
</style>
@endsection

@push('scripts')
<script>
// Optional JavaScript for form validation or enhancements
document.addEventListener('DOMContentLoaded', function() {
    const orderForm = document.querySelector('.search-popup__form');
    
    if (orderForm) {
        orderForm.addEventListener('submit', function(e) {
            const orderId = document.getElementById('order_id').value.trim();
            
            if (!orderId) {
                e.preventDefault();
                alert('Please enter your Order ID');
                return false;
            }
            
            // Optional: Add order ID format validation
            // if (!orderId.match(/^DFN-\d{4}-\d{3}$/)) {
            //     e.preventDefault();
            //     alert('Please enter a valid Order ID format (e.g., DFN-2024-001)');
            //     return false;
            // }
        });
    }
});
</script>
@endpush