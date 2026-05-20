@section('style')
<style>
    /* Main Dashboard Styles */
    .user-dashboard {
        padding: 30px 0;
        position: relative;
    }

    /* Dashboard Sections */
    .dashboard-section {
        background: #fff;
        border-radius: 10px;
        box-shadow: 0 4px 20px rgba(0, 0, 0, 0.05);
        padding: 25px;
        margin-bottom: 25px;
    }
    
    .section-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-bottom: 25px;
    }
    
    .section-header h3 {
        font-size: 1.25rem;
        font-weight: 600;
        margin: 0;
        color: #2c3e50;
    }
    
    .offer-card {
        background-color: #ffffff;
        border-radius: 12px;
        box-shadow: 0 4px 20px rgba(0, 0, 0, 0.05);
        transition: all 0.3s ease;
        height: 100%;
        border: none;
    }

    .offer-card:hover {
        transform: translateY(-5px);
        box-shadow: 0 10px 30px rgba(0, 0, 0, 0.1);
    }

    .offer-card .card-body {
        padding: 1.75rem;
    }

    .offer-card .card-title {
        font-size: 1.25rem;
        font-weight: 600;
        color: #4e73df;
        margin-bottom: 1rem;
    }

    .offer-card p {
        margin-bottom: 0.75rem;
        font-size: 0.95rem;
        color: #555;
    }

    .offer-card .font-weight-semibold {
        color: #2c3e50;
    }

    .offer-card .font-weight-bold {
        color: #4e73df;
        font-size: 1.5rem;
    }



    /* Responsive adjustments */
    @media (max-width: 768px) {
        .dashboard-section {
            padding: 20px;
        }
        
        .offer-card .card-body {
            padding: 1.5rem;
        }
    }

    @media (max-width: 576px) {
        .dashboard-section {
            padding: 15px;
        }
        
        .offer-card .card-body {
            padding: 1.25rem;
        }
        
        .offer-card .card-title {
            font-size: 1.1rem;
        }
    }
</style>
@endsection

@extends('layouts.web.master')
@section('title', 'Selfcare Dashboard')
@section('content')

<section class="page-header">
    <div class="page-header__bg"></div>
    <div class="page-header__layer"></div>
    <div class="container">
        <h2 class="page-header__title bw-split-in-left">Dhaka Fiber Net Limited | DFN Care</h2>
        <ul class="ienet-breadcrumb list-unstyled">
            <li><a href="{{ url('/') }}">Home</a></li>
            <li><span>Offer Packages</span></li>
        </ul>
    </div>
</section>

<section class="user-dashboard">
    <div class="container">
        <div class="row">
            @include('users.layouts.sidenav')
            <div class="col-md-9">
                <!-- User Profile Card with Dropdown -->
                @include('users.layouts.UserProfileCard')
                
                <!-- Internet Package Offers Section -->
                <div class="dashboard-section">
                    <div class="section-header">
                        <h3>Available Offer Packages</h3>
                    </div>
                    <div class="row">
                        <!-- Starter Pack -->
                        <div class="col-lg-4 col-md-6 mb-4">
                            <div class="card offer-card">
                                <div class="card-body text-center">
                                    <h5 class="card-title">Starter Pack</h5>
                                    <p>Speed: <span class="font-weight-semibold">20 MBPS</span></p>
                                    <p>Validity: <span class="font-weight-semibold">7 Days</span></p>
                                    <p>Price: <span class="font-weight-bold">৳500</span></p>
                                    <button class="ienet-btn" type="submit">Subscribe Now</button>
                                </div>
                            </div>
                        </div>

                        <!-- Pro Pack -->
                        <div class="col-lg-4 col-md-6 mb-4">
                            <div class="card offer-card">
                                <div class="card-body text-center">
                                    <h5 class="card-title">Pro Pack</h5>
                                    <p>Speed: <span class="font-weight-semibold">100 MBPS</span></p>
                                    <p>Validity: <span class="font-weight-semibold">7 Days</span></p>
                                    <p>Price: <span class="font-weight-bold">৳1500</span></p>
                                    <button class="ienet-btn ">Subscribe Now</button>
                                </div>
                            </div>
                        </div>

                        <!-- Unlimited Pack -->
                        {{-- <div class="col-lg-4 col-md-6 mb-4">
                            <div class="card offer-card">
                                <div class="card-body text-center">
                                    <h5 class="card-title">3 Month recharge</h5>
                                    <p>Speed: <span class="font-weight-semibold">Unlimited</span></p>
                                    <p>Validity: <span class="font-weight-semibold">30 Days</span></p>
                                    <p>Price: <span class="font-weight-bold">৳30</span></p>
                                    <button class="btn ienet-btn btn-primary">Subscribe Now</button>
                                </div>
                            </div>
                        </div> --}}
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

@endsection