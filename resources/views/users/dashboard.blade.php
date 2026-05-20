@extends('layouts.web.master')
@section('style')
<style>
    /* Popup styling - Mobile First Approach */
    .wifi-popup {
        display: none;
        position: fixed;
        top: 0;
        left: 0;
        width: 100%;
        height: 100%;
        background-color: rgba(0,0,0,0.9);
        z-index: 1050;
        align-items: center;
        justify-content: center;
        font-family: 'Poppins', sans-serif;
        padding: 15px;
        box-sizing: border-box;
    }
    
    .wifi-popup-container {
        display: flex;
        flex-direction: column;
        width: 100%;
        max-width: 420px;
        background: white;
        border-radius: 12px;
        overflow: hidden;
        box-shadow: 0 10px 30px rgba(0,0,0,0.3);
        animation: slideUp 0.4s;
        max-height: 90vh;
        overflow-y: auto;
    }
    
    @keyframes slideUp {
        from { opacity: 0; transform: translateY(30px); }
        to { opacity: 1; transform: translateY(0); }
    }
    
    .popup-image {
        height: 180px;
        background: linear-gradient(rgba(0,0,0,0.2), rgba(0,0,0,0.2)), 
                    url('https://images.unsplash.com/photo-1597773150796-e5c14ebecbf5?ixlib=rb-1.2.1&auto=format&fit=crop&w=500&q=80');
        background-size: cover;
        background-position: center;
        display: flex;
        flex-direction: column;
        justify-content: flex-end;
        padding: 20px;
        color: white;
        position: relative;
    }
    
    .popup-image::after {
        content: '';
        position: absolute;
        bottom: 0;
        left: 0;
        width: 100%;
        height: 60%;
        background: linear-gradient(to top, rgba(0,0,0,0.7), transparent);
    }
    
    .popup-image-content {
        position: relative;
        z-index: 2;
    }
    
    .popup-image h3 {
        font-size: 20px;
        font-weight: 700;
        margin-bottom: 8px;
    }
    
    .popup-image p {
        font-size: 13px;
        opacity: 0.9;
        margin-bottom: 0;
    }
    
    .popup-form {
        padding: 25px;
    }
    .user-avatar{
        width: 70px;
        height: 70px;
        border-radius: 50%;
        margin-right: 15px;
        border: 2px solid #007bff;
    }
    .close-popup {
        position: absolute;
        top: 12px;
        right: 12px;
        font-size: 22px;
        color: white;
        cursor: pointer;
        z-index: 3;
        background: rgba(0,0,0,0.4);
        width: 36px;
        height: 36px;
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        border: none;
        transition: all 0.3s;
    }
    
    .close-popup:hover {
        background: rgba(0,0,0,0.6);
    }
    
    .popup-form h2 {
        color: #333;
        font-size: 22px;
        margin-bottom: 5px;
        font-weight: 700;
    }
    
    .popup-form p {
        color: #666;
        font-size: 13px;
        margin-bottom: 20px;
    }
    
    .form-group {
        margin-bottom: 16px;
    }
    
    .form-group label {
        display: block;
        margin-bottom: 6px;
        font-size: 13px;
        color: #555;
        font-weight: 500;
    }
    
    .form-group input {
        width: 100%;
        padding: 12px 15px;
        border: 1px solid #e0e0e0;
        border-radius: 8px;
        font-size: 14px;
        transition: all 0.3s;
        box-sizing: border-box;
    }
    
    .form-group input:focus {
        border-color: #4e54c8;
        box-shadow: 0 0 0 3px rgba(78, 84, 200, 0.1);
        outline: none;
    }
    
    .btn-connect {
        background: #4e54c8;
        color: white;
        border: none;
        padding: 14px;
        font-size: 15px;
        font-weight: 600;
        border-radius: 8px;
        cursor: pointer;
        transition: all 0.3s;
        margin-top: 8px;
        width: 100%;
    }
    
    .btn-connect:hover {
        background: #4348b1;
    }
    
    .skip-link {
        text-align: center;
        margin-top: 15px;
    }
    
    .skip-link a {
        color: #888;
        font-size: 13px;
        text-decoration: none;
        transition: all 0.3s;
    }
    
    .skip-link a:hover {
        color: #4e54c8;
    }
    
    .offer-badge {
        position: absolute;
        top: 15px;
        left: 15px;
        background: #ff4757;
        color: white;
        padding: 4px 12px;
        border-radius: 20px;
        font-size: 11px;
        font-weight: 600;
        z-index: 2;
        animation: pulse 2s infinite;
    }
    
    @keyframes pulse {
        0% { transform: scale(1); }
        50% { transform: scale(1.05); }
        100% { transform: scale(1); }
    }
    
    /* Tablet and Desktop Styles */
    @media (min-width: 768px) {
        .wifi-popup-container {
            flex-direction: row;
            max-width: 700px;
            max-height: 500px;
        }
        
        .popup-image {
            width: 45%;
            height: auto;
        }
        
        .popup-form {
            width: 55%;
            padding: 30px;
        }
        
        .popup-image h3 {
            font-size: 22px;
        }
        
        .popup-image p {
            font-size: 14px;
        }
        
        .popup-form h2 {
            font-size: 24px;
        }
        
        .popup-form p {
            font-size: 14px;
        }
    }
    
    /* Large Desktop Styles */
    @media (min-width: 992px) {
        .wifi-popup-container {
            max-width: 800px;
        }
        
        .popup-image h3 {
            font-size: 24px;
        }
    }

</style>
@endsection
@section('title', 'Customer Dashboard')
@section('content')
{{-- <div class="mobile-notification">
    <div class="notification-content">
      <p>📱 Enjoy better experience by using our selfcare App! Download now.</p>
      <a href="https://dfninternet.com/assets/SelfCare.apk" class="download-button">Download App</a>
      <span class="close-notification">×</span>
    </div>
</div> --}}
<section class="page-header">
    <div class="page-header__bg"></div>
    <div class="page-header__layer"></div>
    <!-- /.page-header__bg -->
    <div class="container">
        <h2 class="page-header__title bw-split-in-left">Dhaka Fiber Net Limited | DFN Care</h2><!-- /.page-title -->
        <ul class="ienet-breadcrumb list-unstyled">
            <li><a href="{{ url('/') }}">Home</a></li>
            <li><span>Nationwide ISP Operator in Bangladesh</span></li>
        </ul><!-- /.thm-breadcrumb list-unstyled -->
    </div><!-- /.container -->
</section><!-- /.page-header -->

<section class="user-dashboard">
    <button class="toggle-sidebar-btn" id="toggleSidebar">Menu ☰</button>
    <div class="container">
        <div class="row">
            @include('users.layouts.sidenav')
            <div class="col-md-9">
            <!-- User Header -->
            <div class="user-profile-header">

                 @if (!empty(Auth::user()->picture))
                    <img src="{{ asset('assets/images/user/' . Auth::user()->picture) }}" alt="Profile Picture"  class="user-avatar" >
                @else
                    <img src="{{ asset('assets/images/avatar-user.png') }}" alt="Profile Picture" class="user-avatar" >
                @endif 
                <div class="user-info">
                    <h4 class="mb-0">{{ Auth::user()->name ?? ' Name' }}</h4>
                    @if (Auth::user()->profileCompleteness() < 80)
                        <div class="progress mt-2" style="height: 10px;">
                            <div class="progress-bar bg-success" role="progressbar" style="width: {{ Auth::user()->profileCompleteness() }}%;" aria-valuenow="{{ Auth::user()->profileCompleteness() }}" aria-valuemin="0" aria-valuemax="100">
                            </div>
                        </div>
                    <a href="{{ route('user.profile') }}"><small class="text-muted">Complete Profile: {{ Auth::user()->profileCompleteness() }}%</small></a>
                @endif
                    <!--<p class="text-muted mb-0">Member</p>-->
            </div>
            </div>

            <div class="dashboard-content">
                <h3>Welcome to Dhaka Fiber Net Limited </h3>
                    {{-- <a href="{{ url()->previous() }}" class="close-button" aria-label="Close">
                        <svg width="24" height="24" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                          <path d="M18 6L6 18M6 6L18 18" stroke="currentColor" stroke-width="2" stroke-linecap="round"/>
                        </svg>
                    </a> --}}
                <div class="card">
                    <div class="card-body">
                        <h5 class="card-title">Profile Information</h5>
                        <a href="{{ route('user.profile') }}"><small class="text-muted">Complete Profile: {{ Auth::user()->profileCompleteness() }}%</small></a>
                        <div class="progress mt-2" style="height: 10px;">
                            <div class="progress-bar bg-success" role="progressbar" style="width: {{ Auth::user()->profileCompleteness() }}%;" aria-valuenow="{{ Auth::user()->profileCompleteness() }}" aria-valuemin="0" aria-valuemax="100">
                            </div>
                        </div>
                        
                        <p class="card-text">Update your profile information here.</p>
                        <a href="{{ url('/customer/profile') }}" class="btn btn-primary">Edit Profile</a>
                    </div>
                </div>
                {{-- <div class="card">
                    <div class="card-body">
                        <h5 class="card-title">Recent Orders</h5>
                        <p class="card-text">View your recent orders and track their status.</p>
                        <a href="{{ url('/customer/orders') }}" class="btn btn-primary">View Orders</a>
                    </div>
                </div> --}}
                {{-- <div class="card">
                    <div class="card-body">
                        <h5 class="card-title">Internet Accounts</h5>
                        <p class="card-text">If your are using our internet please add and manage your accounts .</p>
                        <a href="{{ url('/customer/add-internet-info') }}" class="btn btn-danger">Manage Accounts</a>
                    </div>
                </div> --}}
    
            </div>
            </div>
        </div>
    </div>
          
</section>




<!-- WiFi Popup -->
<div class="wifi-popup" id="wifiPopup">
    <div class="wifi-popup-container">
        <button class="close-popup" id="closePopup">&times;</button>
        
        <div class="popup-image">
            <span class="offer-badge">Selfcare Login</span>
            <div class="popup-image-content">
                <h3>Our Selfcare</h3>
                <p>Connect your wifi internet and enjoy to access your internet details</p>
            </div>
        </div>
        
        <div class="popup-form">
            <h2>Connect Your WIFI</h2>
            <p>Enter your credentials to access our ERP SelfCare</p>
            
            <form id="wifiInfoFormd" action="{{ route('user.saveisp') }}" method="POST">@csrf
                <div class="form-group">
                    <label for="wifiUsername">Username</label>
                    <input type="text" id="wifiUsername"  name="user_name" placeholder="Enter your username" required>
                </div>
                
                <div class="form-group">
                    <label for="wifiPassword">Password</label>
                    <input type="password" id="wifiPassword"  name="password" placeholder="Enter your password" required>
                </div>
                
                <button type="submit" id="submitBtn" class="btn-connect">
                    Login <i class="fas fa-arrow-right" style="margin-left: 5px;"></i>
                </button>
                
                <div class="skip-link">
                    <a href="#" id="skipBtn">I'll connect later</a>
                </div>
            </form>
        </div>
    </div>
</div>

@endsection
@section('scripts')

{{-- <script>
    document.addEventListener('DOMContentLoaded', function() {
        @if(!session()->has('client_id'))
        setTimeout(function() {
            const wifiPopup = document.getElementById('wifiPopup');
            if (wifiPopup) {
                wifiPopup.style.display = 'flex';
                
                document.getElementById('closePopup')?.addEventListener('click', function() {
                    wifiPopup.style.display = 'none';
                });
                
                document.getElementById('skipBtn')?.addEventListener('click', function(e) {
                    e.preventDefault();
                    wifiPopup.style.display = 'none';
                });
                
                wifiPopup.addEventListener('click', function(e) {
                    if(e.target === wifiPopup) {
                        wifiPopup.style.display = 'none';
                    }
                });
            }
        }, 2000); 
        @endif
    });
</script> --}}
<script>
    document.querySelector('.close-notification').addEventListener('click', function() {
      document.querySelector('.mobile-notification').style.display = 'none';
    });
</script>
@endsection