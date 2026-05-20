@extends('layouts.web.master')

@section('title', 'Track Your Order - Dhaka Fiber Net Ltd.')

@section('metatag')
    <meta name="title" content="Track Your Order | Dhaka Fiber Net Ltd.">
    <meta name="description" content="Track your Dhaka Fiber Net order status in real-time. View your internet service installation progress and estimated completion time.">
    <meta name="keywords" content="order tracking, track internet order, Dhaka Fiber Net order status, internet service tracking, broadband installation status" />

    <!-- Open Graph -->
    <meta property="og:title" content="Track Your Order | Dhaka Fiber Net Ltd.">
    <meta property="og:description" content="Track your Dhaka Fiber Net order status in real-time. View your internet service installation progress.">
    <meta property="og:image" content="{{ asset('assets/images/seo/tracking-image.png') }}">
    <meta property="og:url" content="{{ url()->current() }}">
    <meta property="og:site_name" content="Dhaka Fiber Net Ltd">
    <meta property="og:locale" content="en_BD">
    <meta property="og:type" content="website">

    <!-- Twitter -->
    <meta name="twitter:card" content="summary_large_image">
    <meta name="twitter:title" content="Track Your Order | Dhaka Fiber Net Ltd.">
    <meta name="twitter:description" content="Track your Dhaka Fiber Net order status in real-time.">
    <meta name="twitter:image" content="{{ asset('assets/images/seo/tracking-image.png') }}">
    <meta name="twitter:site" content="@dfnbd">

    <!-- Schema.org -->
    <meta itemprop="name" content="Track Your Order | Dhaka Fiber Net Ltd.">
    <meta itemprop="description" content="Track your Dhaka Fiber Net order status in real-time.">
    <meta itemprop="image" content="{{ asset('assets/images/seo/tracking-image.png') }}">
@endsection

@section('style')
<style>
    /* Modern Timeline Styles */
    :root {
        --primary-dark: #1E3A24;
        --primary-green: #28A745;
        --primary-light: #4CAF50;
        --success-color: #28a745;
        --warning-color: #ffc107;
        --danger-color: #dc3545;
        --info-color: #17a2b8;
    }

    .tracking-container {
        background: linear-gradient(135deg, #f5f7fa 0%, #e9ecef 100%);
        min-height: 100vh;
        padding: 1rem 0 3rem;
    }

    .tracking-card {
        background: white;
        border-radius: 24px;
        box-shadow: 0 20px 40px rgba(0,0,0,0.08), 0 6px 12px rgba(0,0,0,0.05);
        overflow: hidden;
        max-width: 900px;
        margin: 0 auto;
        transition: all 0.3s ease;
    }

    .tracking-card:hover {
        box-shadow: 0 30px 60px rgba(0,0,0,0.12);
    }

    .tracking-header {
        background: linear-gradient(135deg, var(--primary-dark) 0%, var(--primary-green) 100%);
        padding: 2rem;
        text-align: center;
        color: white;
        position: relative;
        overflow: hidden;
    }

    .tracking-header::before {
        content: '';
        position: absolute;
        top: -50%;
        right: -50%;
        width: 200%;
        height: 200%;
        background: radial-gradient(circle, rgba(255,255,255,0.1) 0%, transparent 70%);
        animation: rotate 20s linear infinite;
    }

    @keyframes rotate {
        from { transform: rotate(0deg); }
        to { transform: rotate(360deg); }
    }

    .tracking-id {
        font-size: 2.2rem;
        font-weight: 800;
        margin-bottom: 0.5rem;
        letter-spacing: 2px;
        position: relative;
        text-shadow: 2px 2px 4px rgba(0,0,0,0.2);
    }

    .tracking-badge {
        background: rgba(255,255,255,0.2);
        padding: 0.5rem 1.2rem;
        border-radius: 50px;
        display: inline-block;
        font-size: 0.9rem;
        backdrop-filter: blur(10px);
        border: 1px solid rgba(255,255,255,0.3);
        position: relative;
    }

    .timeline-wrapper {
        padding: 2rem;
    }

    /* Progress Steps - Mobile Optimized */
    .progress-steps {
        display: flex;
        justify-content: space-between;
        margin-bottom: 2rem;
        position: relative;
        flex-wrap: wrap;
        gap: 1rem;
    }

    .progress-step {
        flex: 1 1 auto;
        min-width: 80px;
        text-align: center;
        position: relative;
    }

    .progress-step::before {
        content: '';
        position: absolute;
        top: 20px;
        left: -50%;
        width: 100%;
        height: 3px;
        background: linear-gradient(90deg, #e9ecef 0%, #dee2e6 100%);
        z-index: 0;
    }

    .progress-step:first-child::before {
        display: none;
    }

    .progress-step.completed::before {
        background: linear-gradient(90deg, var(--primary-green) 0%, var(--primary-light) 100%);
    }

    .step-icon {
        width: 45px;
        height: 45px;
        background: white;
        border: 3px solid #e9ecef;
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        margin: 0 auto 0.8rem;
        position: relative;
        z-index: 2;
        transition: all 0.4s cubic-bezier(0.175, 0.885, 0.32, 1.275);
        font-size: 1.1rem;
        color: #6c757d;
    }

    .progress-step.active .step-icon {
        background: var(--primary-dark);
        border-color: var(--primary-green);
        color: white;
        transform: scale(1.1);
        box-shadow: 0 0 0 6px rgba(40, 167, 69, 0.2);
    }

    .progress-step.completed .step-icon {
        background: var(--primary-green);
        border-color: var(--primary-green);
        color: white;
    }

    .progress-step.delivered .step-icon {
        background: var(--success-color);
        border-color: var(--success-color);
        color: white;
        animation: celebration 1s ease infinite;
    }

    @keyframes celebration {
        0%, 100% { transform: scale(1); }
        50% { transform: scale(1.2); }
    }

    .step-label {
        font-size: 0.85rem;
        font-weight: 600;
        color: #6c757d;
        word-break: break-word;
        padding: 0 0.25rem;
    }

    .progress-step.active .step-label {
        color: var(--primary-dark);
        font-weight: 700;
    }

    .progress-step.completed .step-label {
        color: var(--primary-green);
    }

    .progress-step.delivered .step-label {
        color: var(--success-color);
    }

    /* Timeline - Mobile Optimized */
    .timeline {
        position: relative;
        margin: 2rem 0;
        padding-left: 25px;
    }

    .timeline::before {
        content: '';
        position: absolute;
        left: 12px;
        top: 0;
        bottom: 0;
        width: 3px;
        background: linear-gradient(to bottom, var(--primary-dark), var(--primary-green));
        border-radius: 3px;
    }

    .timeline-item {
        position: relative;
        padding: 1.2rem 1rem 1.2rem 1.8rem;
        margin-bottom: 1rem;
        background: #f8f9fa;
        border-radius: 16px;
        transition: all 0.3s ease;
        border-left: 4px solid transparent;
        cursor: pointer;
    }

    .timeline-item:last-child {
        margin-bottom: 0;
    }

    .timeline-item:hover {
        transform: translateX(8px);
        box-shadow: 0 8px 20px rgba(0,0,0,0.08);
        background: white;
    }

    .timeline-item::before {
        content: '';
        position: absolute;
        left: -29px;
        top: 50%;
        transform: translateY(-50%);
        width: 24px;
        height: 24px;
        border-radius: 50%;
        background: white;
        border: 3px solid #ced4da;
        z-index: 1;
        transition: all 0.3s ease;
    }

    .timeline-item.active {
        background: linear-gradient(135deg, rgba(30, 58, 36, 0.05) 0%, rgba(40, 167, 69, 0.05) 100%);
        border-left-color: var(--primary-green);
    }

    .timeline-item.active::before {
        background: var(--primary-green);
        border-color: var(--primary-green);
        box-shadow: 0 0 0 6px rgba(40, 167, 69, 0.15);
        animation: pulse 2s infinite;
    }

    .timeline-item.completed::before {
        background: var(--primary-green);
        border-color: var(--primary-green);
    }

    .timeline-item.delivered {
        background: linear-gradient(135deg, rgba(40, 167, 69, 0.1) 0%, rgba(76, 175, 80, 0.1) 100%);
        border-left-color: var(--success-color);
    }

    .timeline-item.delivered::before {
        background: var(--success-color);
        border-color: var(--success-color);
        box-shadow: 0 0 0 6px rgba(40, 167, 69, 0.2);
        animation: celebrate 1.5s ease infinite;
    }

    @keyframes pulse {
        0%, 100% { box-shadow: 0 0 0 4px rgba(40, 167, 69, 0.2); }
        50% { box-shadow: 0 0 0 8px rgba(40, 167, 69, 0.1); }
    }

    @keyframes celebrate {
        0%, 100% { 
            transform: translateY(-50%) scale(1);
            box-shadow: 0 0 0 4px rgba(40, 167, 69, 0.3);
        }
        50% { 
            transform: translateY(-50%) scale(1.2);
            box-shadow: 0 0 0 8px rgba(40, 167, 69, 0.2);
        }
    }

    .timeline-item h5 {
        font-size: 1.1rem;
        font-weight: 700;
        margin-bottom: 0.5rem;
        color: #333;
        display: flex;
        align-items: center;
        gap: 0.5rem;
        flex-wrap: wrap;
    }

    .timeline-item.active h5 {
        color: var(--primary-dark);
    }

    .timeline-item.delivered h5 {
        color: var(--success-color);
    }

    .timeline-item p {
        margin: 0;
        font-size: 0.9rem;
        color: #6c757d;
        display: flex;
        align-items: center;
        gap: 0.5rem;
        flex-wrap: wrap;
    }

    .status-icon {
        width: 28px;
        height: 28px;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        border-radius: 50%;
        background: rgba(30, 58, 36, 0.1);
        color: var(--primary-dark);
        font-size: 0.9rem;
    }

    .timeline-item.delivered .status-icon {
        background: rgba(40, 167, 69, 0.2);
        color: var(--success-color);
    }

    /* Celebration Banner for Delivered Orders */
    .delivery-celebration {
        background: linear-gradient(135deg, #28a745 0%, #20c997 100%);
        color: white;
        padding: 1.5rem;
        border-radius: 16px;
        text-align: center;
        margin-bottom: 2rem;
        animation: slideDown 0.5s ease;
        box-shadow: 0 10px 30px rgba(40, 167, 69, 0.3);
    }

    @keyframes slideDown {
        from {
            opacity: 0;
            transform: translateY(-20px);
        }
        to {
            opacity: 1;
            transform: translateY(0);
        }
    }

    .delivery-celebration h3 {
        font-size: 1.8rem;
        font-weight: 800;
        margin-bottom: 0.5rem;
        text-shadow: 2px 2px 4px rgba(0,0,0,0.1);
    }

    .delivery-celebration p {
        font-size: 1.1rem;
        opacity: 0.95;
        margin-bottom: 1rem;
    }

    .celebration-confetti {
        font-size: 2rem;
        margin: 0.5rem 0;
        animation: bounce 1s ease infinite;
    }

    @keyframes bounce {
        0%, 100% { transform: translateY(0); }
        50% { transform: translateY(-10px); }
    }

    /* Mobile Responsive Enhancements */
    @media (max-width: 768px) {
        .tracking-container {
            padding: 0.5rem 0 2rem;
        }

        .tracking-header {
            padding: 1.5rem 1rem;
        }

        .tracking-id {
            font-size: 1.5rem;
            word-break: break-word;
        }

        .tracking-badge {
            font-size: 0.8rem;
            padding: 0.4rem 0.8rem;
        }

        .timeline-wrapper {
            padding: 1.5rem 1rem;
        }

        .progress-steps {
            gap: 0.5rem;
        }

        .progress-step {
            min-width: 60px;
        }

        .step-icon {
            width: 35px;
            height: 35px;
            font-size: 0.9rem;
            margin-bottom: 0.4rem;
        }

        .step-label {
            font-size: 0.7rem;
        }

        .timeline-item {
            padding: 1rem 0.8rem 1rem 1.5rem;
        }

        .timeline-item h5 {
            font-size: 1rem;
            flex-direction: column;
            align-items: flex-start;
            gap: 0.25rem;
        }

        .timeline-item p {
            font-size: 0.8rem;
            flex-wrap: wrap;
        }

        .status-icon {
            width: 24px;
            height: 24px;
            font-size: 0.8rem;
        }

        .delivery-celebration h3 {
            font-size: 1.4rem;
        }

        .delivery-celebration p {
            font-size: 0.95rem;
        }

        .celebration-confetti {
            font-size: 1.5rem;
        }
    }

    /* Extra Small Devices */
    @media (max-width: 480px) {
        .tracking-id {
            font-size: 1.2rem;
        }

        .progress-step {
            min-width: 50px;
        }

        .step-icon {
            width: 30px;
            height: 30px;
            font-size: 0.8rem;
        }

        .step-label {
            font-size: 0.65rem;
        }

        .timeline-item {
            padding: 0.8rem 0.6rem 0.8rem 1.2rem;
        }

        .timeline-item::before {
            left: -25px;
            width: 20px;
            height: 20px;
        }

        .delivery-celebration {
            padding: 1rem;
        }
    }

    /* Touch-friendly improvements */
    @media (hover: none) and (pointer: coarse) {
        .timeline-item:hover {
            transform: none;
        }

        .btn-track-another,
        .btn-outline-primary {
            padding: 0.8rem 1.5rem;
            font-size: 1rem;
        }
    }
</style>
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

    <div class="tracking-container">
        <div class="container">
            <div class="tracking-card">
                <!-- Header -->
                <div class="tracking-header">
                    <h1 class="tracking-id text-white">#{{ $result->invoice_id }}</h1>
                    <span class="tracking-badge">
                        <i class="fas fa-clock me-2"></i>Last Updated: {{ now()->format('d M Y, h:i A') }}
                    </span>
                </div>

                <!-- Progress Steps -->
                <div class="timeline-wrapper">
                    @php
                        $status = App\Models\OrderStatus::where('order_id', $result->id)
                                    ->orderBy('created_at')
                                    ->get();
                        
                        // Check if order is delivered
                        $isDelivered = $status->isNotEmpty() && 
                                      strtolower($status->last()->status) === 'delivered';
                        
                        $currentStep = 1;
                    @endphp

                    <!-- Delivery Celebration Banner -->
                      {{-- @if($isDelivered)
                      <div class="delivery-celebration">
                          <div class="celebration-confetti">
                              🎉 🎊 🎈
                          </div>
                          <h3>Order Delivered Successfully! 🎉</h3>
                          <p>Thank you for choosing Dhaka Fiber Net Ltd. We hope you enjoy our service!</p>
                          <div class="celebration-confetti">
                              🎉 🎊 🎈
                          </div>
                      </div>
                      @endif --}}

                    <!-- Progress Steps -->
                    <div class="progress-steps">
                        <div class="progress-step completed">
                            <div class="step-icon">
                                <i class="fas fa-check"></i>
                            </div>
                            <div class="step-label">Order Received</div>
                        </div>
                        
                        @foreach($status as $index => $data)
                        @php
                            $stepClass = '';
                            if ($isDelivered && strtolower($data->status) === 'delivered') {
                                $stepClass = 'delivered';
                            } elseif ($index === $status->count() - 1) {
                                $stepClass = $isDelivered ? 'delivered' : 'active';
                            } else {
                                $stepClass = 'completed';
                            }
                        @endphp
                        <div class="progress-step {{ $stepClass }}">
                            <div class="step-icon">
                                @if($isDelivered && strtolower($data->status) === 'delivered')
                                    <i class="fas fa-check-circle"></i>
                                @elseif($index === $status->count() - 1 && !$isDelivered)
                                    <i class="fas fa-spinner fa-spin"></i>
                                @else
                                    <i class="fas fa-check"></i>
                                @endif
                            </div>
                            <div class="step-label">{{ Str::limit($data->status, 12) }}</div>
                        </div>
                        @endforeach
                    </div>

                    <!-- Timeline -->
                    <div class="timeline">
                        <!-- Order Received -->
                        <div class="timeline-item completed">
                            <h5>
                                <span class="status-icon">
                                    <i class="fas fa-check-circle"></i>
                                </span>
                                Order Received
                            </h5>
                            <p>
                                <i class="far fa-calendar-alt text-primary me-2"></i>
                                {{ \Carbon\Carbon::parse($result->created_at)->format('d M Y, h:i A') }}
                            </p>
                        </div>

                        <!-- Status Updates -->
                        @foreach($status as $data)
                        @php
                            $itemClass = '';
                            if ($isDelivered && strtolower($data->status) === 'delivered') {
                                $itemClass = 'delivered';
                            } elseif ($loop->last && !$isDelivered) {
                                $itemClass = 'active';
                            } else {
                                $itemClass = 'completed';
                            }
                        @endphp
                        <div class="timeline-item {{ $itemClass }}">
                            <h5>
                                <span class="status-icon">
                                    @if($isDelivered && strtolower($data->status) === 'delivered')
                                        <i class="fas fa-trophy"></i>
                                    @elseif($loop->last && !$isDelivered)
                                        <i class="fas fa-spinner fa-spin"></i>
                                    @else
                                        <i class="fas fa-check-circle"></i>
                                    @endif
                                </span>
                                {{ $data->status }}
                                @if($data->comment)
                                    <small class="text-muted fw-normal d-block d-sm-inline">
                                        - {{ $data->comment }}
                                    </small>
                                @endif
                            </h5>
                            <p>
                                <i class="far fa-clock text-primary me-2"></i>
                                {{ \Carbon\Carbon::parse($data->status_time)->format('d M Y, h:i A') }}
                            </p>
                            
                            @if($isDelivered && strtolower($data->status) === 'delivered')
                            <div class="mt-2 text-success">
                                <small>
                                    <i class="fas fa-star me-1"></i>
                                    Your order has been completed successfully!
                                </small>
                            </div>
                            @endif
                        </div>
                        @endforeach
                    </div>

                    <!-- Order Information -->
                    <div class="row mt-4 g-3">
                        <div class="col-md-6">
                            <div class="card border-0 bg-light h-100">
                                <div class="card-body">
                                    <h6 class="card-title" style="color: var(--primary-dark);">
                                        <i class="fas fa-info-circle me-2"></i>Order Details
                                    </h6>
                                    <div class="mt-3">
                                        <p class="mb-2">
                                            <strong>Order Date:</strong><br>
                                            <span class="text-muted">
                                                {{ \Carbon\Carbon::parse($result->created_at)->format('d M Y') }}
                                            </span>
                                        </p>
                                        <p class="mb-0">
                                            <strong>Current Status:</strong><br>
                                            @if($isDelivered)
                                                <span class="badge" style="background: var(--success-color);">
                                                    <i class="fas fa-check-circle me-1"></i> Delivered
                                                </span>
                                            @else
                                                <span class="badge" style="background: var(--warning-color); color: #000;">
                                                    <i class="fas fa-spinner fa-spin me-1"></i> 
                                                    {{ $status->last()->status ?? 'Processing' }}
                                                </span>
                                            @endif
                                        </p>
                                    </div>
                                </div>
                            </div>
                        </div>
                        
                        <div class="col-md-6">
                            <div class="card border-0 bg-light h-100">
                                <div class="card-body">
                                    <h6 class="card-title" style="color: var(--primary-dark);">
                                        <i class="fas fa-clock me-2"></i>Timeline
                                    </h6>
                                    <div class="mt-3">
                                        @if($isDelivered)
                                        <p class="mb-2">
                                            <strong>Delivered On:</strong><br>
                                            <span class="text-muted">
                                                <i class="fas fa-check-circle text-success me-1"></i>
                                                {{ \Carbon\Carbon::parse($status->last()->status_time)->format('d M Y, h:i A') }}
                                            </span>
                                        </p>
                                        @else
                                        <p class="mb-2">
                                            <strong>Expected Delivery:</strong><br>
                                            @php
                                                $estimatedDate = \Carbon\Carbon::parse($result->created_at)->addDays(3);
                                            @endphp
                                            <span class="text-muted">
                                                <i class="far fa-calendar-alt me-1"></i>
                                                {{ $estimatedDate->format('d M Y') }}
                                            </span>
                                        </p>
                                        @endif
                                        <p class="mb-0">
                                            <strong>Time {{ $isDelivered ? 'Taken' : 'Elapsed' }}:</strong><br>
                                            <span class="text-muted">
                                                <i class="fas fa-hourglass-half me-1"></i>
                                                {{ \Carbon\Carbon::parse($result->created_at)->diffForHumans(null, true) }}
                                            </span>
                                        </p>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Action Buttons -->
                    <div class="text-center mt-4">
                        <a href="{{ route('shop.order_tracking') }}" class="btn" style="background: linear-gradient(135deg, var(--primary-dark), var(--primary-green)); color: white; border: none; padding: .75rem 2.5rem; border-radius: 50px; font-weight: 600; transition: all 0.3s ease;" onmouseover="this.style.transform='translateY(-2px)'; this.style.boxShadow='0 5px 15px rgba(40,167,69,0.4)'"
                           onmouseout="this.style.transform='translateY(0)'; this.style.boxShadow='none'" >
                            <i class="fas fa-search me-2"></i>Track Another Order
                        </a>
                        @if($isDelivered)
                        <a href="{{ url('/products') }}" class="btn" style="background: linear-gradient(135deg, var(--primary-dark), var(--primary-green)); color: white; border: none; padding: .75rem 2.5rem; border-radius: 50px; font-weight: 600; transition: all 0.3s ease;" 
                           onmouseover="this.style.transform='translateY(-2px)'; this.style.boxShadow='0 5px 15px rgba(40,167,69,0.4)'"
                           onmouseout="this.style.transform='translateY(0)'; this.style.boxShadow='none'">
                            <i class="fas fa-shopping-cart me-2"></i>Order Again
                        </a>
                        @endif
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection

@section('scripts')
<script>
    document.addEventListener('DOMContentLoaded', function() {
        // Check if order is delivered
        const isDelivered = {{ $isDelivered ? 'true' : 'false' }};
        
        // Auto-refresh every 30 seconds if not delivered
        if (!isDelivered) {
            const refreshInterval = setInterval(function() {
                location.reload();
            }, 30000);
            
            // Clear interval when leaving page
            window.addEventListener('beforeunload', function() {
                clearInterval(refreshInterval);
            });
        }
        
        // Add smooth entrance animations
        const timelineItems = document.querySelectorAll('.timeline-item');
        timelineItems.forEach((item, index) => {
            item.style.opacity = '0';
            item.style.transform = 'translateX(20px)';
            
            setTimeout(() => {
                item.style.transition = 'all 0.5s ease';
                item.style.opacity = '1';
                item.style.transform = 'translateX(0)';
            }, 100 * index);
        });

        // Add touch-friendly ripple effect for mobile
        if ('ontouchstart' in window) {
            const buttons = document.querySelectorAll('.btn, .btn-track-another');
            buttons.forEach(button => {
                button.addEventListener('touchstart', function(e) {
                    const ripple = document.createElement('span');
                    ripple.classList.add('ripple-effect');
                    this.appendChild(ripple);
                    
                    setTimeout(() => {
                        ripple.remove();
                    }, 500);
                });
            });
        }

        // Confetti effect for delivered orders
        if (isDelivered && typeof confetti !== 'undefined') {
            confetti({
                particleCount: 100,
                spread: 70,
                origin: { y: 0.6 }
            });
        }
    });
</script>
@endsection