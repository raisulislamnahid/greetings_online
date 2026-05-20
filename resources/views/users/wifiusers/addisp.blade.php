@section('style')
<style>
    .account-table {
        width: 100%;
        border-collapse: separate;
        border-spacing: 0;
        overflow: visible;



    }
    .account-table th {
        background-color: #f8f9fc;
        color: #5a5c69;
        text-align: left;
    }
    .account-table td {
        position: relative; 
        padding: 5px 8px;
        vertical-align: middle;
        border-bottom: 1px solid #e3e6f0;
    }
/* Prevent dropdown from creating scroll */
.table-responsive {
    overflow-x: auto;
    overflow-y: visible; /* Changed from hidden to visible */
}

/* Ensure dropdowns stay visible */
.dropdown-menu {
    position: absolute !important;
    will-change: transform;
    z-index: 1060;
}

/* Fix for Bootstrap 5 dropdowns */
.dropdown {
    position: static; /* Changed from relative to static */
}
</style>
@endsection


@extends('layouts.web.master')
@section('title' , 'Manage Internet Accounts')
@section('content')

<section class="page-header">
    <div class="page-header__bg"></div>
    <div class="page-header__layer"></div>
    <div class="container">
        <h2 class="page-header__title bw-split-in-left">Dhaka Fiber Net Limited | DFN Care</h2>
        <ul class="ienet-breadcrumb list-unstyled">
            <li><a href="{{ url('/') }}">Home</a></li>
            <li><span>Manage Accounts</span></li>
        </ul>
    </div>
</section>

<section class="user-dashboard">
    <button class="toggle-sidebar-btn" id="toggleSidebar">Menu ☰</button>
    <div class="container">
        <div class="news-area">
            <div class="row">
                @include('users.layouts.sidenav')
                <div class="col-md-9" >
                    <div class="card mb-4 border-0 shadow-sm">
                        <div class="card-body p-4">
                            <div class="d-flex justify-content-between align-items-center mb-4">
                                <div>
                                    <h4 class="mb-1 fw-bold"><i class="fas fa-wifi account-icon"></i> Internet Accounts</h4>
                                    <p class="text-muted mb-0">Add, View or Manage Internet Accounts</p>
                                </div>
                                <button class="btn btn-primary rounded-pill px-4" data-bs-toggle="modal" data-bs-target="#addModal">
                                    <i class="fas fa-plus-circle me-2"></i> Add Account
                                </button>
                            </div>

<!-- Add this error message div near the top of your content section -->
        @if(session('error'))
            <div class="alert alert-danger alert-dismissible fade show mx-3 mt-3" role="alert">
                <i class="fas fa-exclamation-circle me-2"></i> if you want to get your password, click <a href="#" class="text-decoration-underline" data-bs-toggle="modal" data-bs-target="#passwordResetModal">here</a> to get your password.
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        @endif



<!-- Add this password reset modal at the bottom of your content, before the scripts section -->
<div class="modal fade" id="passwordResetModal" tabindex="-1" aria-labelledby="passwordResetModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content rounded-3 border-0 shadow-sm">
            <form method="POST" action="#" id="passwordResetForm">
                @csrf
                <div class="modal-header bg-success text-white rounded-top-3">
                    <h5 class="modal-title" style="color: #FFF"><i class="fas fa-key me-2"></i> Get Password</h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <div class="mb-3">
                        <label for="current_password" class="form-label fw-bold">User Name</label>
                        <div class="input-group">
                            <input type="text" class="form-control" name="current_password" required placeholder="Enter user name or phone number">
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-primary" id="resetPasswordBtn">
                        <span id="resetPasswordText">Get Password</span>
                        <span id="resetPasswordSpinner" class="spinner-border spinner-border-sm d-none" role="status" aria-hidden="true"></span>
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>


    <!-- Active Accounts Table -->
    <div class="mb-5">
        <h5 class="mb-3 fw-bold text-primary">Managed Accounts</h5>
        @if($wifiusers->isEmpty())
            <div class="alert alert-info">
                <i class="fas fa-info-circle me-2"></i> No active internet accounts found.
            </div>
        @else
            <div class="table-responsive">
                <table class="account-table" style="overflow: visible;" >
                    <thead>
                        <tr>
                            <th>Account</th>
                            <th>Customer Status</th>
                            {{-- <th>Status</th> --}}
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody >
                        @foreach ($wifiusers as $wifiuser)
                        @php
                            $uid = rand(111111,999999);
                            $com_id = $wifiuser->com_id;
                            $client_id = $wifiuser->client_id;
                            $package = $wifiuser->package;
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
                            
                            // if (!$bearerToken) {
                            //     throw new \Exception('Bearer Token not found in response: ' . $tokenResponse);
                            // }
                            if (!$bearerToken) {
                        echo "<script>
                            Swal.fire({
                                icon: 'error',
                                title: 'API Error',
                                text: 'Bearer Token not found in response!',
                                confirmButtonColor: '#3085d6',
                                confirmButtonText: 'OK'
                            });
                        </script>";
                        continue;
                    }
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
                        CURLOPT_POSTFIELDS => array(
                            'uid' => $uid,
                            'id' => $package,
                            'status' => 'Enable',
                            'limit' => 1,
                            'com_id' => $com_id
                        ),
                    ]);
                    
                    $serviceResponse = curl_exec($serviceCurl);
                    if (curl_errno($serviceCurl)) {
                        throw new \Exception('CURL Error: ' . curl_error($serviceCurl));
                    }
                    curl_close($serviceCurl);
                    
                    $packageData = json_decode($serviceResponse, true);
                    $packageSpeed = explode(' ', $packageData['data'][0]['descr'] ?? 'N/A')[0];

                                // Authenticate User
                    $userCurl = curl_init();
                    curl_setopt_array($userCurl, [
                        CURLOPT_URL => 'https://erp.dfnbd.net/API/get_client_info',
                        CURLOPT_RETURNTRANSFER => true,
                        CURLOPT_POST => true,
                        CURLOPT_HTTPHEADER => [
                            'Authorization: Bearer ' . $bearerToken,
                        ],
                        CURLOPT_POSTFIELDS => [
                            'uid'       => $uid,
                            'client_id' => $client_id
                        ],
                    ]);
            
                    $userResponse = curl_exec($userCurl);
                    $userData = json_decode($userResponse, true);
                @endphp
                <tr>
                    <td>
                        <div class="d-flex align-items-center">
                            <div class="me-3">
                                <i class="fas fa-user-circle fa-2x text-success"></i>
                            </div>
                            <div>
                                @php
                                $uid = rand(111111, 999999);
                                $client_id = $wifiuser->client_id;
                                $com_id = $wifiuser->com_id;
                                $tokenCurl = curl_init();
                                curl_setopt_array($tokenCurl, [
                                    CURLOPT_URL => 'https://erp.dfnbd.net/API/getBearerToken',
                                    CURLOPT_RETURNTRANSFER => true,
                                    CURLOPT_POST => true,
                                    CURLOPT_HTTPHEADER => [
                                        'username: DHAKAFIBERNET',
                                        'password: D@1ha9KfB5eRm3',
                                    ],
                                    CURLOPT_POSTFIELDS => [
                                        'app_key'    => '2je9aum2gscng80lpur07me6v2',
                                        'app_secret' => '35r36iil5nm6q5m9hiad4dv12hb1roj3qdj6pe6rostbf8p9rfc',
                                        'com_id'     => '1',
                                        'uid'        => $uid,
                                    ],
                                ]);
                            
                                $tokenResponse = curl_exec($tokenCurl);
                                if (curl_errno($tokenCurl)) {
                                    Log::error('CURL Error: ' . curl_error($tokenCurl));
                                    return back()->with('error', 'Failed to get Bearer Token.');
                                }
                                curl_close($tokenCurl);
                            
                                $tokenData = json_decode($tokenResponse, true);
                                $bearerToken = $tokenData['data']['token'] ?? null;

                                if (!$bearerToken) {
                                    Log::error('Bearer Token Error: ' . $tokenResponse);
                                    return back()->with('error', 'Invalid Bearer Token response.');
                                }
                            
                                // Step 2: Authenticate User
                                $userCurl = curl_init();
                                curl_setopt_array($userCurl, [
                                    CURLOPT_URL => 'https://erp.dfnbd.net/API/get_client_info',
                                    CURLOPT_RETURNTRANSFER => true,
                                    CURLOPT_POST => true,
                                    CURLOPT_HTTPHEADER => [
                                        'Authorization: Bearer ' . $bearerToken,
                                    ],
                                    CURLOPT_POSTFIELDS => [
                                        'uid'       => $uid,
                                        'client_id' => $client_id
                                    ],
                                ]);
                            
                                $userResponse = curl_exec($userCurl);

                                if (curl_errno($userCurl)) {
                                    Log::error('CURL Error: ' . curl_error($userCurl));
                                    toast('Failed to authenticate user.','success');    
                                    return back();
                                }
                                curl_close($userCurl);
                                $userData = json_decode($userResponse, true);
                                //dd($userData);
                                @endphp
                                @php
                                    $expirationDate = \Carbon\Carbon::parse($userData['data'][0]['expiration']);
                                    $now = \Carbon\Carbon::now();
                                    
                                    if ($expirationDate->isPast()) {
                                        $countdownText = 'Expired';
                                        $color = '#F13A1D!important';
                                    } else {

                                        $countdownText = 'Active';
                                        $color = '#336EF8!important';
                                    }
                                @endphp
                                <h6 class="mb-0 fw-bold">{{ $wifiuser->name }}</h6>
                                <small class="text-muted">{{ $wifiuser->user_name }} | {{ $packageSpeed }} Mbps | <b style="color: {{ $color }}" > {{ $countdownText }}</b> @if($userData['data'][0]['grace'] == 1) ( on Grace ) @endif   | <a href="{{ route('user.instantR',$wifiuser->client_id) }}" style="color: {{ $color }}">Recharge</a></small> <br>
                                
                            </div>
                        </div>
                    </td>
                    @php
                        if (!function_exists('getCustomerAc')) {
                            function getCustomerAc($activationDate) {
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
                                            'title' => 'Standard',
                                            'badge' => asset('assets/images/standerd_badge.png')
                                        ];
                                    } elseif ($yearsActive >= 1 && $yearsActive < 2) {
                                        return [
                                            'title' => 'Silver',
                                            'badge' => asset('assets/images/Silver__badge.png')
                                        ];
                                    } elseif ($yearsActive >= 2 && $yearsActive < 3) {
                                        return [
                                            'title' => 'Gold',
                                            'badge' => asset('assets/images/Gold_badge.png')
                                        ];
                                    } else {
                                        return [
                                            'title' => 'Platinum',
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
                        }

                        $customerF = getCustomerAc($userData['data'][0]['active_date'] ?? null);
                    @endphp

                    <td>
                        <p class="profile-title">
                            @if($customerF['badge'])
                                <img src="{{ $customerF['badge'] }}" style="height: 40px; width: 40px;" alt="">
                            @endif
                            {{ $customerF['title'] }}
                        </p>
                    </td>

                    {{-- <td>
                        
                        @if ($wifiuser->client_id === Session::get('client_id'))
                            <span class="status-badge bg-success text-white">
                                <i class="fas fa-check-circle me-1"></i> Active
                            </span>
                        @else
                            <span class="status-badge bg-secondary text-white">
                                Inactive
                            </span>
                        @endif

                    </td> --}}
<td data-label="Actions">
    <div class="d-flex flex-wrap gap-2">
        @if ($wifiuser->client_id === Session::get('client_id'))
            <button class="btn btn-sm btn-success" disabled>
                <i class="fas fa-check me-1 d-none d-sm-inline"></i> Default
            </button>
        @else
            <a href="{{ route('user.changeInternet', $wifiuser->client_id) }}" class="btn btn-sm btn-outline-primary">
                <i class="fas fa-exchange-alt me-1 d-none d-sm-inline"></i> Switch
            </a>
        @endif
        
        <div class="dropdown dropend">
            <button class="btn btn-sm btn-outline-secondary dropdown-toggle" 
                    data-bs-toggle="dropdown" 
                    aria-expanded="false"
                    data-bs-boundary="viewport">
                <i class="fas fa-ellipsis-v"></i>
                <span class="visually-hidden">Actions</span>
            </button>
            <ul class="dropdown-menu dropdown-menu-end">
                <li>
                    <a class="dropdown-item" href="{{ route('user.viewprofile', $wifiuser->client_id) }}">
                        <i class="fas fa-eye me-2"></i> View Profile
                    </a>
                </li>
                <li>
                    <a class="dropdown-item" href="{{ route('user.offers') }}">
                        <i class="fas fa-gift me-2"></i> Offers
                    </a>
                </li>
                @if ($wifiuser->client_id != Session::get('client_id'))
                    <li><hr class="dropdown-divider"></li>
                    <li>
                        <a class="dropdown-item text-danger" data-bs-toggle="modal"
                        data-bs-target="#confirmRemoveModal{{ $wifiuser->client_id }}"
                        data-name="{{ $wifiuser->name }}" data-url="#">
                            <i class="fas fa-trash-alt me-2"></i> Remove
                        </a>
                    </li>
                @endif
            </ul>
        </div>
    </div>
</td>
                </tr>

                <!-- Confirm Remove Modal -->
                <div class="modal fade" id="confirmRemoveModal{{ $wifiuser->client_id }}" tabindex="-1" aria-labelledby="confirmRemoveModalLabel" aria-hidden="true">
                    <div class="modal-dialog modal-dialog-centered">
                        <div class="modal-content rounded-3 border-0 shadow-sm">
                            <div class="modal-header bg-danger text-white">
                                <h5 class="modal-title" style="color:#FFF;"><i class="fas fa-exclamation-triangle me-2"></i> Confirm Removal</h5>
                                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
                            </div>
                            <div class="modal-body">
                                <p>Are you sure you want to remove <strong>{{ $wifiuser->name }}</strong> from your accounts?</p>
                                <p class="text-muted small">This will move the account to deleted items where it can be restored within 30 days.</p>
                            </div>
                            <div class="modal-footer">
                                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                                <a href="{{ route('user.removeisp',[$wifiuser->client_id , $wifiuser->user_id] ) }}" class="btn btn-danger">
                                    <i class="fas fa-trash-alt me-1"></i> Remove Account
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
                                                
                        @endforeach
                    </tbody>
                </table>
            </div>
        @endif
    </div>

                            <!-- Deleted Accounts Section -->
                            @if(!$deleted_ids->isEmpty())
                            <div>
                                <h5 class="mb-3 fw-bold text-danger">
                                    <i class="fas fa-trash-alt deleted-icon"></i> Removed Accounts
                                </h5>
                                <div class="table-responsive">
                                    <table class="account-table">
                                        <thead>
                                            <tr>
                                                <th>Account</th>
                                                <th>Package</th>
                                                <th>Deleted at</th>
                                                <th>Actions</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            @foreach ($deleted_ids as $wifiuser)
                                            @php
                                                $uid = rand(111111,999999);
                                                $com_id = $wifiuser->com_id;
                                                $package = $wifiuser->package;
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
                                                
                                                // if (!$bearerToken) {
                                                //     throw new \Exception('Bearer Token not found in response: ' . $tokenResponse);
                                                // }
                                                if (!$bearerToken) {
                                                    echo "<script>
                                                        Swal.fire({
                                                            icon: 'error',
                                                            title: 'API Error',
                                                            text: 'Bearer Token not found in response!',
                                                            confirmButtonColor: '#3085d6',
                                                            confirmButtonText: 'OK'
                                                        });
                                                    </script>";
                                                }
                                                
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
                                                    CURLOPT_POSTFIELDS => array(
                                                        'uid' => $uid,
                                                        'id' => $package,
                                                        'status' => 'Enable',
                                                        'limit' => 1,
                                                        'com_id' => $com_id
                                                    ),
                                                ]);
                                                
                                                $serviceResponse = curl_exec($serviceCurl);
                                                if (curl_errno($serviceCurl)) {
                                                    throw new \Exception('CURL Error: ' . curl_error($serviceCurl));
                                                }
                                                curl_close($serviceCurl);
                                                
                                                $packageData = json_decode($serviceResponse, true);
                                                $packageSpeed = explode(' ', $packageData['data'][0]['descr'] ?? 'N/A')[0];
                                            @endphp
                                            <tr class="deleted-row">
                                                <td>
                                                    <div class="d-flex align-items-center">
                                                        <div class="me-3">
                                                            <i class="fas fa-user-circle fa-2x text-danger"></i>
                                                        </div>
                                                        <div>
                                                            <h6 class="mb-0 fw-bold">{{ $wifiuser->name }}</h6>
                                                            <small class="text-muted">{{ $wifiuser->user_name }}</small>
                                                        </div>
                                                    </div>
                                                </td>
                                                <td>
                                                    <span class="speed-badge me-2">
                                                        <i class="fas fa-wifi me-1"></i> {{ $packageSpeed }} Mbps
                                                    </span>
                                                </td>
                                                <td>
                                                    <span class="status-badge bg-warning text-dark">
                                                        <i class="fas fa-clock me-1"></i> 
                                                        <span id="countdown-timer-{{ $wifiuser->client_id }}">30 days</span>
                                                    </span>
                                                </td>
                                                <td>
                                                    <div class="d-flex">
                                                        <a href="{{ route('user.restoreisp', $wifiuser->client_id) }}" class="btn btn-sm btn-success me-2">
                                                            <i class="fas fa-undo me-1"></i> Restore
                                                        </a>
                                                        
                                                        <div class="dropdown">
                                                            <button class="btn btn-sm btn-outline-danger dropdown-toggle" data-bs-toggle="dropdown">
                                                                <i class="fas fa-ellipsis-v"></i>
                                                            </button>
                                                            <ul class="dropdown-menu dropdown-menu-end">
                                                                <li>
                                                                    {{--  --}}
                                                                    <a class="dropdown-item text-danger" data-bs-toggle="modal" data-bs-target="#perRemoveModal{{ $wifiuser->client_id }}" href="#" >
                                                                        <i class="fas fa-trash-alt me-2"></i> Delete Permanently
                                                                    </a>
                                                                </li>
                                                            </ul>
                                                        </div>
                                                    </div>
                                                </td>
                                            </tr>

                                            <!-- Permanent Delete Modal -->
                                            <div class="modal fade" id="perRemoveModal{{ $wifiuser->client_id }}" tabindex="-1" aria-labelledby="perRemoveModalLabel" aria-hidden="true">
                                                <div class="modal-dialog modal-dialog-centered">
                                                    <div class="modal-content rounded-3 border-0 shadow-sm">
                                                        <div class="modal-header bg-danger text-white">
                                                            <h5 class="modal-title" style="color:#FFF;"><i class="fas fa-exclamation-triangle me-2"></i> Permanent Deletion</h5>
                                                            <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
                                                        </div>
                                                        <div class="modal-body">
                                                            <p>Are you sure you want to <strong>permanently delete</strong> the account <strong>{{ $wifiuser->name }}</strong>?</p>
                                                            <p class="text-danger small"><i class="fas fa-exclamation-circle me-1"></i> This action cannot be undone. All account data will be permanently removed.</p>
                                                        </div>
                                                        <div class="modal-footer">
                                                            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                                                            <a href="{{ route('user.forcedelisp',$wifiuser->client_id ) }}" class="btn btn-danger">
                                                                <i class="fas fa-trash-alt me-1"></i> Delete Permanently
                                                            </a>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                            @endforeach
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                            @endif
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Add Internet Modal -->
<div class="modal fade" id="addModal" tabindex="-1" aria-labelledby="addModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content rounded-3 border-0 shadow-sm">
            <form method="POST" action="{{ route('user.saveisp') }}" id="ispForm">
    @csrf
    <div class="modal-header bg-success text-white rounded-top-3" >
        <h5 class="modal-title"style="color: #FFF;"><i class="fas fa-plus-circle me-2"></i> Insert Account Credentials</h5>
        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
    </div>
    <div class="modal-body">
        <div class="mb-3">
            <label for="user_name" class="form-label fw-bold">PPPoE Username</label>
            <div class="input-group">
                <span class="input-group-text"><i class="fas fa-user"></i></span>
                <input type="text" class="form-control" name="user_name" required placeholder="e.g. johndoe123">
            </div>
        </div>
        <div class="mb-3">
            <label for="password" class="form-label fw-bold">Password</label>
            <div class="input-group">
                <span class="input-group-text"><i class="fas fa-lock"></i></span>
                <input type="password" class="form-control password-field" name="password" required placeholder="••••••••">
                <button class="btn btn-outline-secondary toggle-password" type="button">
                    <i class="fas fa-eye"></i>
                </button>
            </div>
        </div>
    </div>
    <div class="modal-footer">
        <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Cancel</button>
        <button type="submit" class="btn btn-success" id="submitBtn">
            <span id="submitText">Add Account</span>
            <span id="loadingSpinner" class="spinner-border spinner-border-sm d-none" role="status" aria-hidden="true"></span>
        </button>
    </div>
</form>
        </div>
    </div>
</div>
{{-- @php
    if (!$bearerToken) {
    echo "<script>alert('Error: Currently no data found!');</script>";

}
@endphp --}}
@endsection

@section('scripts')
{{-- <script src="{{ asset('assets/admin/plugins/jquery-validation/jquery.validate.min.js') }}"></script>
<script src="{{ asset('assets/admin/plugins/jquery-validation/additional-methods.min.js') }}"></script>
<script src="{{ asset('assets/js/form-validation.js') }}"></script> --}}
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

<script>
    document.addEventListener('DOMContentLoaded', function () {
        // Toggle password visibility
        document.querySelectorAll('.toggle-password').forEach(button => {
            button.addEventListener('click', function() {
                const input = this.closest('.input-group').querySelector('input');
                const icon = this.querySelector('i');
                if (input.type === 'password') {
                    input.type = 'text';
                    icon.classList.remove('fa-eye');
                    icon.classList.add('fa-eye-slash');
                } else {
                    input.type = 'password';
                    icon.classList.remove('fa-eye-slash');
                    icon.classList.add('fa-eye');
                }
            });
        });

        // Form submission handler
        document.getElementById('ispForm').addEventListener('submit', function() {
            document.getElementById('submitText').textContent = 'Processing...';
            document.getElementById('loadingSpinner').classList.remove('d-none');
            document.getElementById('submitBtn').disabled = true;
        });

    });
    </script>
    {{-- <script>
        document.addEventListener('DOMContentLoaded', function () {
            const countdownElement = document.getElementById("countdown-timer");
            const storageKey = "countdownEndTime";
        
            let endTime;
            if (sessionStorage.getItem(storageKey)) {
                endTime = parseInt(sessionStorage.getItem(storageKey), 10);
            } else {
                endTime = new Date().getTime() + (30 * 24 * 60 * 60 * 1000);
                sessionStorage.setItem(storageKey, endTime);
            }
        
            const timer = setInterval(function () {
                const now = new Date().getTime();
                const distance = endTime - now;
        
                if (distance <= 0) {
                    clearInterval(timer);
                    countdownElement.textContent = "00:00:00:00";
                    sessionStorage.removeItem(storageKey); // Optional: clear after expiry
                    return;
                }
        
                const days = Math.floor(distance / (1000 * 60 * 60 * 24));
                const hours = Math.floor((distance % (1000 * 60 * 60 * 24)) / (1000 * 60 * 60));
                const minutes = Math.floor((distance % (1000 * 60 * 60)) / (1000 * 60));
                const seconds = Math.floor((distance % (1000 * 60)) / 1000);
        
                const formatted = [
                    days.toString().padStart(2, '0'),
                    hours.toString().padStart(2, '0'),
                    minutes.toString().padStart(2, '0'),
                    seconds.toString().padStart(2, '0')
                ].join(':');
        
                countdownElement.textContent = formatted;
            }, 1000);
        });
        </script> --}}
        
    <!-- Add this to your scripts section -->

    <script>
        document.addEventListener('DOMContentLoaded', function () {
            // Password reset form submission
            document.getElementById('passwordResetForm').addEventListener('submit', function(e) {
                document.getElementById('resetPasswordText').textContent = 'Processing...';
                document.getElementById('resetPasswordSpinner').classList.remove('d-none');
                document.getElementById('resetPasswordBtn').disabled = true;
            });

            // Toggle password visibility for all password fields
            document.querySelectorAll('.toggle-password').forEach(button => {
                button.addEventListener('click', function() {
                    const input = this.closest('.input-group').querySelector('input');
                    const icon = this.querySelector('i');
                    if (input.type === 'password') {
                        input.type = 'text';
                        icon.classList.remove('fa-eye');
                        icon.classList.add('fa-eye-slash');
                    } else {
                        input.type = 'password';
                        icon.classList.remove('fa-eye-slash');
                        icon.classList.add('fa-eye');
                    }
                });
            });

            // Add this to your existing form validation if needed
            $("#passwordResetForm").validate({
                rules: {
                    current_password: {
                        required: true,
                        minlength: 8
                    },
                    new_password: {
                        required: true,
                        minlength: 8
                    },
                    new_password_confirmation: {
                        required: true,
                        minlength: 8,
                        equalTo: "[name='new_password']"
                    }
                },
                messages: {
                    new_password_confirmation: {
                        equalTo: "Passwords do not match"
                    }
                },
                errorElement: "div",
                errorPlacement: function(error, element) {
                    error.addClass("invalid-feedback");
                    element.closest(".input-group").after(error);
                },
                highlight: function(element, errorClass, validClass) {
                    $(element).addClass("is-invalid").removeClass("is-valid");
                },
                unhighlight: function(element, errorClass, validClass) {
                    $(element).removeClass("is-invalid").addClass("is-valid");
                }
            });
        });
        // Add this to your JavaScript if using Bootstrap 5
var dropdownElementList = [].slice.call(document.querySelectorAll('.dropdown-toggle'))
var dropdownList = dropdownElementList.map(function (dropdownToggleEl) {
    return new bootstrap.Dropdown(dropdownToggleEl, {
        boundary: 'viewport', // Prevents clipping
        popperConfig: {
            modifiers: [
                {
                    name: 'preventOverflow',
                    options: {
                        boundary: document.body
                    }
                }
            ]
        }
    })
})
    </script>
    <script>
    document.addEventListener("DOMContentLoaded", function () {
        const toggleBtn = document.querySelector('.toggle-password');
        const passwordInput = document.querySelector('.password-field');
        const icon = toggleBtn.querySelector('i');

        toggleBtn.addEventListener('click', function () {
            const isPassword = passwordInput.type === 'password';
            passwordInput.type = isPassword ? 'text' : 'password';
            icon.classList.toggle('fa-eye');
            icon.classList.toggle('fa-eye-slash');
        });
    });
</script>
@endsection