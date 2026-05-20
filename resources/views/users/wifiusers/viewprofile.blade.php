@section('style')
<style>
    .close-button {
    position: absolute;
    top: 10px;
    right: 20px;
    width: 40px;
    height: 40px;
    display: flex;
    align-items: center;
    justify-content: center;
    border-radius: 50%;
    color: #888;
    background: rgba(201, 131, 131, 0.05);
    transition: all 0.2s ease;
    text-decoration: none;
  }
  
  
  .close-button:hover {
    color: #ff4444;
    background: rgba(235, 171, 171, 0.1);
    transform: rotate(90deg);
  }
  
  .close-button:active {
    transform: scale(0.9) rotate(90deg);
  }
</style>

@endsection
@extends('layouts.web.master')
@section('title', 'My Profile')
@section('content')

<section class="page-header">
    <div class="page-header__bg"></div>
    <div class="page-header__layer"></div>
    <div class="container">
        <h2 class="page-header__title bw-split-in-left">Dhaka Fiber Net Limited | DFN Care</h2>
        <ul class="ienet-breadcrumb list-unstyled">
            <li><a href="{{ url('/') }}">Home</a></li>
            <li><a href="{{ route('user.dashboard') }}">Dashboard</a></li>
            <li><span>Profile</span></li>
        </ul>
    </div>
</section>

<section class="user-dashboard">
    <button class="toggle-sidebar-btn" id="toggleSidebar">
        <i class="fas fa-bars"></i> <span class="menu-text">Menu</span>
    </button>
    <div class="container">
        <div class="news-area">
            <div class="row">
                @include('users.layouts.sidenav')
                
                <div class="col-md-9 profile-view-column ">
                    {{-- @include('users.layouts.UserProfileCard') --}}
                    <!-- Profile Card -->
                    <div class="profile-card animated-fadein ">
                        <div class="profile-header">
                            <a href="{{ url('/customer/add-internet-info') }}" class="close-button" aria-label="Close">
                                <svg width="24" height="24" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                                  <path d="M18 6L6 18M6 6L18 18" stroke="currentColor" stroke-width="2" stroke-linecap="round"/>
                                </svg>
                            </a>
                            @if (!empty($userData['data']['0']['userpic_1']))
                                <div class="avatar-upload">
                                    <div class="avatar-preview">
                                        <div class="profile-image" style="background-image: url('https://erp.dfnbd.net/upload/{{ $userData['data']['0']['userpic_1'] }}');"></div>
                                    </div>
                                </div>
                                
                            @else
                                <div class="avatar-upload">
                                    <div class="avatar-preview">
                                        <div class="profile-image" style="background-image: url('{{ asset('assets/images/default-avatar.png') }}');"></div>
                                    </div>
                                </div>
                            @endif
                            <div class="profile-meta">
                                <h1 class="profile-name">{{ $userData['data']['0']['name'] }}</h1>
                                @php
                                    function getCustomerTier($activationDate) {
                                        if (empty($activationDate)) {
                                            return [
                                                'title' => 'Standard Customer',
                                                'badge' => null
                                            ];
                                        }

                                        try {
                                            $activation = new DateTime($activationDate);
                                            $today = new DateTime();
                                            $interval = $today->diff($activation);
                                            $yearsActive = $interval->y;

                                            if ($yearsActive < 1) {
                                                return [
                                                    'title' => 'Standard Customer',
                                                    'badge' => asset('assets/images/standerd_badge.png')
                                                ];
                                            } elseif ($yearsActive >= 1 && $yearsActive < 2) {
                                                return [
                                                    'title' => 'Silver Customer',
                                                    'badge' => asset('assets/images/Silver__badge.png')
                                                ];
                                            } elseif ($yearsActive >= 2 && $yearsActive < 3) {
                                                return [
                                                    'title' => 'Gold Customer',
                                                    'badge' => asset('assets/images/Gold_badge.png')
                                                ];
                                            } else {
                                                return [
                                                    'title' => 'Platinum Customer',
                                                    'badge' => asset('assets/images/Platinum_Badge.png')
                                                ];
                                            }
                                        } catch (Exception $e) {
                                            return [
                                                'title' => 'Standard Customer',
                                                'badge' => null
                                            ];
                                        }
                                    }

                                    $customerTier = getCustomerTier($userData['data'][0]['active_date'] ?? null);
                                @endphp

                            <div class="customer-tier-display">
                                <p class="profile-title">
                                    @if($customerTier['badge'])
                                        <img src="{{ $customerTier['badge'] }}" style="height: 40px; width: 40px;" alt="">
                                    @endif
                                    {{ $customerTier['title'] }}
                                </p>
                            </div>
                                

                                <div class="profile-status">
                                    @if ($userData['data']['0']['status'] == 'Active')
                                        <span class="status-badge active">Active</span>
                                    @elseif ($userData['data']['0']['status'] == 'Deactive')
                                        <span class="status-badge inactive">Deactive</span>

                                    @elseif ($userData['data']['0']['status'] == 'suspended')
                                        <span class="status-badge inactive">Suspended</span>
                                    @else
                                        <span class="status-badge inactive">Unknown</span>    
                                    @endif    

                                    <span class="member-since">
                                        Member since {{ date('M Y', strtotime($userData['data'][0]['active_date'])) }}
                                    </span>

                                </div>
                            </div>
                            
                        </div>
                        
                        <!-- Info Tabs -->
                        <div class="profile-tabs">
                            <ul class="nav nav-tabs" id="profileTab" role="tablist">
                                <li class="nav-item" role="presentation">
                                    <button class="nav-link active" id="personal-tab" data-bs-toggle="tab" data-bs-target="#personal" type="button">
                                        <i class="fas fa-user-circle me-2"></i> Personal Info
                                    </button>
                                </li>
                            </ul>
                            
                            <div class="tab-content" id="profileTabContent">
                                <!-- Personal Info Tab -->
                                <div class="tab-pane fade show active" id="personal" role="tabpanel">
                                    <div class="info-grid">
                                        
                                        <div class="info-item">
                                            <div class="info-icon">
                                                <i class="fas fa-map-marker-alt"></i>
                                            </div>
                                            <div class="info-content">
                                                <label>Primary Address</label>
                                                <p> 
                                                                        @php
                                $uid = rand(111111,999999);
                                $com_id = Session::get('com_id');

                                $district_id = $userData['data']['0']['district_id'];
                                $upazila_id = $userData['data']['0']['upazila_id'];

                                $tokenCurl = curl_init();
                                curl_setopt_array($tokenCurl, [
                                    CURLOPT_URL => 'https://erp.dfnbd.net/API/getBearerToken',
                                    CURLOPT_RETURNTRANSFER => true,
                                    CURLOPT_ENCODING => '',
                                    CURLOPT_MAXREDIRS => 10,
                                    CURLOPT_TIMEOUT => 0,
                                    CURLOPT_FOLLOWLOCATION => true,
                                    CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
                                    CURLOPT_CUSTOMREQUEST => 'POST',
                                    CURLOPT_HTTPHEADER => [
                                        'username: DHAKAFIBERNET',
                                        'password: D@1ha9KfB5eRm3',
                                    ],
                                    CURLOPT_POSTFIELDS => array(
                                        'app_key'       => '2je9aum2gscng80lpur07me6v2',
                                        'app_secret'    => '35r36iil5nm6q5m9hiad4dv12hb1roj3qdj6pe6rostbf8p9rfc',
                                        'com_id'        => $com_id,
                                        'uid'           => $uid
                                    ),
                                ]);
                                
                                $tokenResponse = curl_exec($tokenCurl);
                                
                                if (curl_errno($tokenCurl)) {
                                    throw new \Exception('CURL Error: ' . curl_error($tokenCurl));
                                }
                                curl_close($tokenCurl);
                                
                                $tokenData = json_decode($tokenResponse, true);
                                $bearerToken = $tokenData['data']['token'] ?? null;
                                
                                if (!$bearerToken) {
                                    throw new \Exception('Bearer Token not found in response: ' . $tokenResponse);
                                }

                                $districtCurl = curl_init();
                                curl_setopt_array($districtCurl, [
                                    CURLOPT_URL => 'https://erp.dfnbd.net/API/get_district',
                                    CURLOPT_RETURNTRANSFER => true,
                                    CURLOPT_ENCODING => '',
                                    CURLOPT_MAXREDIRS => 10,
                                    CURLOPT_TIMEOUT => 0,
                                    CURLOPT_FOLLOWLOCATION => true,
                                    CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
                                    CURLOPT_CUSTOMREQUEST => 'POST',
                                    CURLOPT_HTTPHEADER => [
                                        'Authorization: Bearer ' . $bearerToken,
                                    ],
                                    CURLOPT_POSTFIELDS => array(
                                        'uid' => $uid,
                                        'id' => $district_id
                                    ),
                                ]);
                                
                                $districtResponse = curl_exec($districtCurl);
                                if (curl_errno($districtCurl)) {
                                    throw new \Exception('CURL Error: ' . curl_error($districtCurl));
                                }
                                curl_close($districtCurl);

                                $upazilaCurl = curl_init();
                                curl_setopt_array($upazilaCurl, [
                                    CURLOPT_URL => 'https://erp.dfnbd.net/API/get_upazila',
                                    CURLOPT_RETURNTRANSFER => true,
                                    CURLOPT_ENCODING => '',
                                    CURLOPT_MAXREDIRS => 10,
                                    CURLOPT_TIMEOUT => 0,
                                    CURLOPT_FOLLOWLOCATION => true,
                                    CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
                                    CURLOPT_CUSTOMREQUEST => 'POST',
                                    CURLOPT_HTTPHEADER => [
                                        'Authorization: Bearer ' . $bearerToken,
                                    ],
                                    CURLOPT_POSTFIELDS => array(
                                        'uid' => $uid,
                                        'id' => $upazila_id
                                    ),
                                ]);
                                
                                $upazilaResponse = curl_exec($upazilaCurl);
                                if (curl_errno($upazilaCurl)) {
                                    throw new \Exception('CURL Error: ' . curl_error($upazilaCurl));
                                }
                                curl_close($upazilaCurl);
                                
                                $upazilaData =   json_decode($upazilaResponse, true);
                                @endphp


                                                    H# {{ $userData['data']['0']['house_no'] ?? 'N/A' }} ,

                                                     Apt./F# {{ $userData['data']['0']['apartment_no'] ?? 'N/A' }} ,
                                                    R# {{ $userData['data']['0']['road_no'] ?? 'N/A' }} ,
                                                     {{  $userData['data']['0']['apartment_name_1'] ?? 'N/A' }} 
                                                     
                                                      {{-- {{  $userData['data']['0']['area_1'] ?? 'N/A' }}, --}}
                                                       {{ $upazilaData['data']['0']['name'] ?? 'N/A' }} {{ $districtData['data']['0']['name'] ?? 'N/A' }} - {{ $userData['data']['0']['post_code'] ?? 'N/A' }} 
                                                    




                                                    </p>
                                            </div>
                                        </div>    

                                        <div class="info-item">
                                            <div class="info-icon">
                                                <i class="fas fa-envelope"></i>
                                            </div>
                                            <div class="info-content">
                                                <label>Email Address</label>
                                                <p>{{ $userData['data']['0']['email'] }}</p>
                                                <small>Verified <i class="fas fa-check-circle text-success"></i></small>
                                            </div>
                                        </div>
                                        
                                        <div class="info-item">
                                            <div class="info-icon">
                                                <i class="fas fa-phone-alt"></i>
                                            </div>
                                            <div class="info-content">
                                                <label>Mobile Number</label>
                                                <p>{{ $userData['data']['0']['mobile'] }}</p>
                                                <small>Verified <i class="fas fa-check-circle text-success"></i></small>
                                            </div>
                                        </div>
                                        

                                        
                                        <div class="info-item">
                                            <div class="info-icon">
                                                <i class="fas fa-id-card"></i>
                                            </div>
                                            <div class="info-content">
                                                <label>Photo Identity</label>
                                                <p>{{ $userData['data']['0']['photo_id_no'] }}</p>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                
                                <!-- Account Info Tab -->
                                <div class="tab-pane fade" id="account" role="tabpanel">
                                    <div class="info-grid">
                                        <div class="info-item">
                                            <div class="info-icon">
                                                <i class="fas fa-tachometer-alt"></i>
                                            </div>
                                            <div class="info-content">
                                                <label>Internet Package</label>
                                                @php
                                                $uid = rand(111111, 999999);
                                                $com_id = Session::get('com_id');
                                                $package = $userData['data']['0']['package'];

                                                // Generate cache keys
                                                $tokenCacheKey = 'bearer_token_' . $com_id;
                                                $serviceCacheKey = 'service_data_' . $com_id . '_' . $package;

                                                // Step 1: Fetch Bearer Token (with caching)
                                                if (Cache::has($tokenCacheKey)) {
                                                    // Retrieve the bearer token from the cache
                                                    $bearerToken = Cache::get($tokenCacheKey);
                                                } else {
                                                    // Fetch the bearer token from the API
                                                    $tokenCurl = curl_init();
                                                    curl_setopt_array($tokenCurl, [
                                                        CURLOPT_URL => 'https://erp.dfnbd.net/API/getBearerToken',
                                                        CURLOPT_RETURNTRANSFER => true,
                                                        CURLOPT_ENCODING => '',
                                                        CURLOPT_MAXREDIRS => 10,
                                                        CURLOPT_TIMEOUT => 0,
                                                        CURLOPT_FOLLOWLOCATION => true,
                                                        CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
                                                        CURLOPT_CUSTOMREQUEST => 'POST',
                                                        CURLOPT_HTTPHEADER => [
                                                            'username: DHAKAFIBERNET',
                                                            'password: D@1ha9KfB5eRm3',
                                                        ],
                                                        CURLOPT_POSTFIELDS => [
                                                            'app_key'       => '2je9aum2gscng80lpur07me6v2',
                                                            'app_secret'    => '35r36iil5nm6q5m9hiad4dv12hb1roj3qdj6pe6rostbf8p9rfc',
                                                            'com_id'        => $com_id,
                                                            'uid'           => $uid,
                                                        ],
                                                    ]);

                                                    $tokenResponse = curl_exec($tokenCurl);
                                                    if (curl_errno($tokenCurl)) {
                                                        throw new \Exception('CURL Error: ' . curl_error($tokenCurl));
                                                    }
                                                    curl_close($tokenCurl);

                                                    $tokenData = json_decode($tokenResponse, true);
                                                    $bearerToken = $tokenData['data']['token'] ?? null;

                                                    if (!$bearerToken) {
                                                        throw new \Exception('Bearer Token not found in response: ' . $tokenResponse);
                                                    }

                                                    // Store the bearer token in the cache for 60 minutes (adjust as needed)
                                                    Cache::put($tokenCacheKey, $bearerToken, 60);
                                                }

                                                // Step 2: Fetch Service Data (with caching)
                                                if (Cache::has($serviceCacheKey)) {
                                                    // Retrieve the service data from the cache
                                                    $packageData = Cache::get($serviceCacheKey);
                                                } else {
                                                    // Fetch the service data from the API
                                                    $serviceCurl = curl_init();
                                                    curl_setopt_array($serviceCurl, [
                                                        CURLOPT_URL => 'https://erp.dfnbd.net/API/get_service_info',
                                                        CURLOPT_RETURNTRANSFER => true,
                                                        CURLOPT_ENCODING => '',
                                                        CURLOPT_MAXREDIRS => 10,
                                                        CURLOPT_TIMEOUT => 0,
                                                        CURLOPT_FOLLOWLOCATION => true,
                                                        CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
                                                        CURLOPT_CUSTOMREQUEST => 'POST',
                                                        CURLOPT_HTTPHEADER => [
                                                            'Authorization: Bearer ' . $bearerToken,
                                                        ],
                                                        CURLOPT_POSTFIELDS => [
                                                            'uid' => $uid,
                                                            'id' => $package,
                                                            'status' => 'Enable',
                                                            'limit' => 1,
                                                            'com_id' => $com_id,
                                                        ],
                                                    ]);

                                                    $serviceResponse = curl_exec($serviceCurl);
                                                    if (curl_errno($serviceCurl)) {
                                                        throw new \Exception('CURL Error: ' . curl_error($serviceCurl));
                                                    }
                                                    curl_close($serviceCurl);

                                                    $packageData = json_decode($serviceResponse, true);

                                                    // Store the service data in the cache for 60 minutes (adjust as needed)
                                                    Cache::put($serviceCacheKey, $packageData, 60);
                                                }

                                                // Debugging (optional)
                                                // dd($packageData);
                                            @endphp

                                                <p>{{ explode(' ', $packageData['data'][0]['descr'] ?? 'Default Value')[0] . ' Mbps' }}</p>
                                
                                            </div>
                                        </div>
                                        
                                        <div class="info-item">
                                            <div class="info-icon">
                                                <i class="fas fa-id-card"></i>
                                            </div>
                                            <div class="info-content">
                                                <label>PPPoE User ID</label>
                                                <p>{{ $userData['data']['0']['user_name'] }}</p>
                                            </div>
                                        </div>
                                        
                                        <div class="info-item">
                                            <div class="info-icon">
                                                <i class="fas fa-server"></i>
                                            </div>
                                            <div class="info-content">
                                                <label>IP Address</label>
                                                <p>{{ $userData['data']['0']['ip'] }}</p>
                                            </div>
                                        </div>
                                        
                                        <div class="info-item">
                                            <div class="info-icon">
                                                <i class="fas fa-server"></i>
                                            </div>
                                            <div class="info-content">
                                                <label>MAC Address</label>
                                                <p>{{ $userData['data']['0']['mac_1'] }}</p>
                                            </div>
                                        </div>
                                        <div class="info-item">
                                            <div class="info-icon">
                                                <i class="fas fa-calendar-check"></i>
                                            </div>
                                            <div class="info-content">
                                                <label>Activation Date</label>
                                                <p>{{ date('d M Y', strtotime($userData['data'][0]['active_date'])) }}</p>
                                            </div>
                                        </div>
                                        
                                        <div class="info-item">
                                            <div class="info-icon">
                                                <i class="fas fa-calendar-times"></i>
                                            </div>
                                            <div class="info-content">
                                                <label>Expiration Date</label>
                                                <p>{{ date('d M Y', strtotime($userData['data'][0]['expiration'])) }}</p>
                                                <a href="{{ url('/customer/payment-history') }}" class="text-primary">Payment History</a>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                
                                <!-- Security Tab -->
                                {{-- <div class="tab-pane fade" id="security" role="tabpanel">
                                    <div class="security-alert alert alert-warning">
                                        <i class="fas fa-exclamation-triangle me-2"></i>
                                        Last password change was 3 months ago. Consider updating your password regularly.
                                    </div>
                                    
                                    <div class="security-actions">
                                        <button class="btn btn-action">
                                            <i class="fas fa-key"></i>
                                            <span>Change Password</span>
                                            <i class="fas fa-chevron-right"></i>
                                        </button>
                                        
                                        <button class="btn btn-action">
                                            <i class="fas fa-mobile-alt"></i>
                                            <span>Two-Factor Authentication</span>
                                            <div class="form-check form-switch ms-auto">
                                                <input class="form-check-input" type="checkbox" checked>
                                            </div>
                                        </button>
                                        
                                        <button class="btn btn-action">
                                            <i class="fas fa-sign-out-alt"></i>
                                            <span>Logout All Devices</span>
                                            <i class="fas fa-chevron-right"></i>
                                        </button>
                                    </div>
                                </div> --}}
                            </div>
                        </div>
                        <div class="profile-tabs mb-4">
                            <ul class="nav nav-tabs" id="profileTab" role="tablist">
                                <li class="nav-item" role="presentation">
                                    <button class="nav-link active" id="account-tab" data-bs-toggle="tab" data-bs-target="#account" type="button">
                                        <i class="fas fa-wifi me-2"></i> Technical Info
                                    </button>
                                </li>
                            </ul>
                            
                            <div class="tab-content" id="profileTabContent">
                                <!-- Account Info Tab -->
                                <div class="tab-pane fade show active" id="account" role="tabpanel">
                                    <div class="info-grid">
                                        <div class="info-item">
                                            <div class="info-icon">
                                                <i class="fas fa-tachometer-alt"></i>
                                            </div>
                                            <div class="info-content">
                                                <label>Internet Package</label>
                                                @php
                                                $uid = rand(111111, 999999);
                                                $com_id = Session::get('com_id');
                                                $package = $userData['data']['0']['package'];

                                                // Generate cache keys
                                                $tokenCacheKey = 'bearer_token_' . $com_id;
                                                $serviceCacheKey = 'service_data_' . $com_id . '_' . $package;

                                                // Step 1: Fetch Bearer Token (with caching)
                                                if (Cache::has($tokenCacheKey)) {
                                                    // Retrieve the bearer token from the cache
                                                    $bearerToken = Cache::get($tokenCacheKey);
                                                } else {
                                                    // Fetch the bearer token from the API
                                                    $tokenCurl = curl_init();
                                                    curl_setopt_array($tokenCurl, [
                                                        CURLOPT_URL => 'https://erp.dfnbd.net/API/getBearerToken',
                                                        CURLOPT_RETURNTRANSFER => true,
                                                        CURLOPT_ENCODING => '',
                                                        CURLOPT_MAXREDIRS => 10,
                                                        CURLOPT_TIMEOUT => 0,
                                                        CURLOPT_FOLLOWLOCATION => true,
                                                        CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
                                                        CURLOPT_CUSTOMREQUEST => 'POST',
                                                        CURLOPT_HTTPHEADER => [
                                                            'username: DHAKAFIBERNET',
                                                            'password: D@1ha9KfB5eRm3',
                                                        ],
                                                        CURLOPT_POSTFIELDS => [
                                                            'app_key'       => '2je9aum2gscng80lpur07me6v2',
                                                            'app_secret'    => '35r36iil5nm6q5m9hiad4dv12hb1roj3qdj6pe6rostbf8p9rfc',
                                                            'com_id'        => $com_id,
                                                            'uid'           => $uid,
                                                        ],
                                                    ]);

                                                    $tokenResponse = curl_exec($tokenCurl);
                                                    if (curl_errno($tokenCurl)) {
                                                        throw new \Exception('CURL Error: ' . curl_error($tokenCurl));
                                                    }
                                                    curl_close($tokenCurl);

                                                    $tokenData = json_decode($tokenResponse, true);
                                                    $bearerToken = $tokenData['data']['token'] ?? null;

                                                    if (!$bearerToken) {
                                                        throw new \Exception('Bearer Token not found in response: ' . $tokenResponse);
                                                    }

                                                    // Store the bearer token in the cache for 60 minutes (adjust as needed)
                                                    Cache::put($tokenCacheKey, $bearerToken, 60);
                                                }

                                                // Step 2: Fetch Service Data (with caching)
                                                if (Cache::has($serviceCacheKey)) {
                                                    // Retrieve the service data from the cache
                                                    $packageData = Cache::get($serviceCacheKey);
                                                } else {
                                                    // Fetch the service data from the API
                                                    $serviceCurl = curl_init();
                                                    curl_setopt_array($serviceCurl, [
                                                        CURLOPT_URL => 'https://erp.dfnbd.net/API/get_service_info',
                                                        CURLOPT_RETURNTRANSFER => true,
                                                        CURLOPT_ENCODING => '',
                                                        CURLOPT_MAXREDIRS => 10,
                                                        CURLOPT_TIMEOUT => 0,
                                                        CURLOPT_FOLLOWLOCATION => true,
                                                        CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
                                                        CURLOPT_CUSTOMREQUEST => 'POST',
                                                        CURLOPT_HTTPHEADER => [
                                                            'Authorization: Bearer ' . $bearerToken,
                                                        ],
                                                        CURLOPT_POSTFIELDS => [
                                                            'uid' => $uid,
                                                            'id' => $package,
                                                            'status' => 'Enable',
                                                            'limit' => 1,
                                                            'com_id' => $com_id,
                                                        ],
                                                    ]);

                                                    $serviceResponse = curl_exec($serviceCurl);
                                                    if (curl_errno($serviceCurl)) {
                                                        throw new \Exception('CURL Error: ' . curl_error($serviceCurl));
                                                    }
                                                    curl_close($serviceCurl);

                                                    $packageData = json_decode($serviceResponse, true);

                                                    // Store the service data in the cache for 60 minutes (adjust as needed)
                                                    Cache::put($serviceCacheKey, $packageData, 60);
                                                }

                                                // Debugging (optional)
                                                // dd($packageData);
                                            @endphp

                                                <p>{{ explode(' ', $packageData['data'][0]['descr'] ?? 'Default Value')[0] . ' Mbps' }}</p>
                                
                                            </div>
                                        </div>
                                        
                                        <div class="info-item">
                                            <div class="info-icon">
                                                <i class="fas fa-id-card"></i>
                                            </div>
                                            <div class="info-content">
                                                <label>PPPoE User ID</label>
                                                <p>{{ $userData['data']['0']['user_name'] }}</p>
                                            </div>
                                        </div>
                                        
                                        <div class="info-item">
                                            <div class="info-icon">
                                                <i class="fas fa-server"></i>
                                            </div>
                                            <div class="info-content">
                                                <label>IP Address</label>
                                                <p>{{ $userData['data']['0']['ip'] }}</p>
                                            </div>
                                        </div>
                                        
                                        <div class="info-item">
                                            <div class="info-icon">
                                                <i class="fas fa-server"></i>
                                            </div>
                                            <div class="info-content">
                                                <label>MAC Address</label>
                                                <p>{{ $userData['data']['0']['mac_1'] }}</p>
                                            </div>
                                        </div>
                                        <div class="info-item">
                                            <div class="info-icon">
                                                <i class="fas fa-calendar-check"></i>
                                            </div>
                                            <div class="info-content">
                                                <label>Activation Date</label>
                                                <p>{{ date('d M Y', strtotime($userData['data'][0]['active_date'])) }}</p>
                                            </div>
                                        </div>
                                        
                                        <div class="info-item">
                                            <div class="info-icon">
                                                <i class="fas fa-calendar-times"></i>
                                            </div>
                                            <div class="info-content">
                                                <label>Expiration Date</label>
                                                <p>{{ date('d M Y', strtotime($userData['data'][0]['expiration'])) }}</p>
                                                <a href="{{ url('/customer/payment-history') }}" class="text-primary">Payment History</a>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                
                                <!-- Security Tab -->
                                {{-- <div class="tab-pane fade" id="security" role="tabpanel">
                                    <div class="security-alert alert alert-warning">
                                        <i class="fas fa-exclamation-triangle me-2"></i>
                                        Last password change was 3 months ago. Consider updating your password regularly.
                                    </div>
                                    
                                    <div class="security-actions">
                                        <button class="btn btn-action">
                                            <i class="fas fa-key"></i>
                                            <span>Change Password</span>
                                            <i class="fas fa-chevron-right"></i>
                                        </button>
                                        
                                        <button class="btn btn-action">
                                            <i class="fas fa-mobile-alt"></i>
                                            <span>Two-Factor Authentication</span>
                                            <div class="form-check form-switch ms-auto">
                                                <input class="form-check-input" type="checkbox" checked>
                                            </div>
                                        </button>
                                        
                                        <button class="btn btn-action">
                                            <i class="fas fa-sign-out-alt"></i>
                                            <span>Logout All Devices</span>
                                            <i class="fas fa-chevron-right"></i>
                                        </button>
                                    </div>
                                </div> --}}
                            </div>
                        </div>
                        
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
            <!-- Migration Modal -->
            <div class="modal fade" id="migrateModal" tabindex="-1" aria-labelledby="migrateModalLabel" aria-hidden="true">
                <div class="modal-dialog">
                    <div class="modal-content">
                    
                        <div class="modal-header">
                            <h5 class="modal-title" id="migrateModalLabel">Migrate to Another Package</h5>
                            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                        </div>
                        
                        <div class="modal-body">
                            <form id="migrateForm">
                                <div class="mb-3">
                                    <label for="packageSelect" class="form-label">Choose a New Package</label>
                                    <select class="form-select" id="packageSelect" onchange="showPackageDetails()">
                                        <option selected disabled>Select package</option>
                                        <option value="50" data-name="Basic 50 Mbps" data-price="$20" data-expiry="30 Days">50 Mbps</option>
                                        <option value="100" data-name="Standard 100 Mbps" data-price="$35" data-expiry="30 Days">100 Mbps</option>
                                        <option value="200" data-name="Premium 200 Mbps" data-price="$50" data-expiry="30 Days">200 Mbps</option>
                                        <option value="500" data-name="Ultra 500 Mbps" data-price="$80" data-expiry="30 Days">500 Mbps</option>
                                    </select>
                                </div>
            
                                <!-- Package Details Box -->
                                <div id="packageDetails" class="border rounded p-3" style="padding: 10px;">
                                    <h6>Package Details</h6>
                                    <p><strong>Package Name:</strong> <span id="detailName"></span></p>
                                    <p><strong>Price:</strong> <span id="detailPrice"></span></p>
                                    <p><strong>Expire Date:</strong> <span id="detailExpiry"></span></p>
                                </div>
            
                            </form>
                        </div>
            
                        <div class="modal-footer">
                            <button type="button" class="btn btn-light" data-bs-dismiss="modal">Close</button>
                            <button type="button" class="btn btn-success" onclick="handleMigration()">Migrate</button>
                        </div>
            
                    </div>
                </div>
            </div>
<style>
/* .profile-view-column {
    padding: 0;
    background: #fff;
    border: 1px solid #ededed;
    border-radius: 8px;
    overflow: hidden;
}

.profile-card {
    padding: 30px;
}

.profile-header {
    display: flex;
    flex-direction: column;
    align-items: center;
    text-align: center;
    margin-bottom: 30px;
} */

.avatar-upload {
    position: relative;
}

.avatar-preview {
    width: 120px;
    height: 120px;
    border-radius: 50%;
    overflow: hidden;
    border: 4px solid #f0f2f5;
    box-shadow: 0 2px 10px rgba(0,0,0,0.1);
    position: relative;
    margin-right: 20px;
}

.profile-image {
    width: 100%;
    height: 100%;
    background-size: cover;
    background-position: center;
    transition: all 0.3s ease;
}

.upload-hover {
    position: absolute;
    top: 0;
    left: 0;
    width: 100%;
    height: 100%;
    background: rgba(0,0,0,0.5);
    color: white;
    display: flex;
    flex-direction: column;
    justify-content: center;
    align-items: center;
    opacity: 0;
    transition: opacity 0.3s ease;
}

.avatar-preview:hover .upload-hover {
    opacity: 1;
}

.upload-hover i {
    font-size: 24px;
    margin-bottom: 5px;
}

.profile-meta {
    margin-top: 15px;
}

.profile-name {
    font-size: 24px;
    font-weight: 700;
    margin-bottom: 5px;
    color: #2c3e50;
}

.profile-title {
    color: #7f8c8d;
    font-size: 16px;
    margin-bottom: 10px;
}

.profile-status {
    display: flex;
    align-items: center;
    gap: 15px;
}

.status-badge {
    padding: 4px 12px;
    border-radius: 20px;
    font-size: 12px;
    font-weight: 600;
}

.status-badge.active {
    background: #e3f5ef;
    color: #00a76f;
}
.status-badge.inactive {
    background: #e3f5ef;
    color: #a73500;
}


.member-since {
    font-size: 13px;
    color: #7f8c8d;
}

.profile-tabs {
    margin-top: 30px;
}

.nav-tabs {
    border-bottom: 1px solid #eaeef2;
    padding: 0 10px;
}

.nav-tabs .nav-link {
    border: none;
    color: #7f8c8d;
    font-weight: 600;
    padding: 12px 20px;
    border-bottom: 3px solid transparent;
    transition: all 0.2s;
}

.nav-tabs .nav-link:hover {
    color: #3498db;
}

.nav-tabs .nav-link.active {
    color: #3498db;
    border-bottom: 3px solid #3498db;
    background: transparent;
}

.info-grid {
    display: grid;
    grid-template-columns: repeat(auto-fill, minmax(300px, 1fr));
    gap: 20px;
    margin-top: 10px;
    padding: 5px 10px;
}

.info-item {
    display: flex;
    padding: 20px;
    background: #f9fafb;
    border-radius: 8px;
    transition: all 0.3s ease;
}

.info-item:hover {
    background: #f0f4f8;
    transform: translateY(-2px);
    box-shadow: 0 4px 12px rgba(0,0,0,0.05);
}

.info-icon {
    width: 40px;
    height: 40px;
    background: #e3f2fd;
    border-radius: 8px;
    display: flex;
    align-items: center;
    justify-content: center;
    margin-right: 15px;
    color: #3498db;
    font-size: 18px;
}

.info-content {
    flex: 1;
}

.info-content label {
    font-size: 13px;
    color: #7f8c8d;
    margin-bottom: 5px;
    display: block;
}

.info-content p {
    font-size: 16px;
    font-weight: 600;
    color: #2c3e50;
    margin-bottom: 5px;
}

.info-content small, .info-content a {
    font-size: 12px;
}

.security-alert {
    border-radius: 8px;
    padding: 15px;
    margin-bottom: 25px;
}

.security-actions {
    display: flex;
    flex-direction: column;
    gap: 10px;
}

.btn-action {
    display: flex;
    align-items: center;
    padding: 15px 20px;
    background: #f9fafb;
    border: none;
    border-radius: 8px;
    text-align: left;
    width: 100%;
    transition: all 0.3s ease;
}

.btn-action:hover {
    background: #f0f4f8;
    transform: translateX(5px);
}

.btn-action i:first-child {
    margin-right: 15px;
    font-size: 18px;
    color: #3498db;
}

.btn-action span {
    flex: 1;
    font-weight: 500;
    color: #2c3e50;
}

.btn-action i:last-child {
    color: #7f8c8d;
}

.form-switch .form-check-input {
    width: 40px;
    height: 20px;
}

.animated-fadein {
    animation: fadeIn 0.5s ease-in-out;
}

@keyframes fadeIn {
    from { opacity: 0; transform: translateY(10px); }
    to { opacity: 1; transform: translateY(0); }
}

@media (max-width: 768px) {
    .profile-header {
        flex-direction: column;
    }
    
    .info-grid {
        grid-template-columns: 1fr;
    }
    
    .profile-name {
        font-size: 20px;
    }
}
</style>

<script>
document.addEventListener('DOMContentLoaded', function() {
    // Tab functionality
    const tabLinks = document.querySelectorAll('.nav-tabs .nav-link');
    
    tabLinks.forEach(link => {
        link.addEventListener('click', function(e) {
            e.preventDefault();
            tabLinks.forEach(l => l.classList.remove('active'));
            this.classList.add('active');
            
            const target = document.querySelector(this.getAttribute('data-bs-target'));
            document.querySelectorAll('.tab-pane').forEach(pane => {
                pane.classList.remove('show', 'active');
            });
            target.classList.add('show', 'active');
        });
    });
    
    // Avatar upload interaction
    const avatarPreview = document.querySelector('.avatar-preview');
    if(avatarPreview) {
        avatarPreview.addEventListener('click', function() {
            // This would trigger file upload in real implementation
            console.log('Avatar upload clicked');
        });
    }
});
</script>

@endsection