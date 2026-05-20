@extends('layouts.web.master')
@section('title', 'Payment History')

@section('style')
<style>
    /* ===== Modern Payment History Styles ===== */
    :root {
        --primary: #1C3F23;
        --primary-light: #2E5936;
        --text: #2D3748;
        --text-light: #718096;
        --bg: #F7FAFC;
        --card-bg: #FFFFFF;
        --border: #E2E8F0;
        --success: #38A169;
        --warning: #DD6B20;
        --danger: #E53E3E;
    }

    [data-theme="dark"] {
        --primary: #2E5936;
        --primary-light: #3D6B45;
        --text: #E2E8F0;
        --text-light: #A0AEC0;
        --bg: #1A202C;
        --card-bg: #2D3748;
        --border: #4A5568;
    }

    .payment-history-container {
        background: var(--card-bg);
        border-radius: 12px;
        box-shadow: 0 4px 24px rgba(0, 0, 0, 0.08);
        padding: 1rem;
        transition: all 0.3s ease;
    }

    /* ===== Filter Section ===== */
    .filter-section {
        display: flex;
        flex-wrap: wrap;
        gap: 1rem;
        margin-bottom: 2rem;
    }

    .filter-group {
        flex: 1;
        min-width: 180px;
    }

    .filter-group label {
        display: block;
        margin-bottom: 0.5rem;
        font-weight: 500;
        color: var(--text-light);
    }

    .filter-group input,
    .filter-group select {
        width: 100%;
        padding: 0.5rem;
        border: 1px solid var(--border);
        border-radius: 8px;
        background: var(--card-bg);
        color: var(--text);
        transition: all 0.2s;
    }

    .filter-group input:focus,
    .filter-group select:focus {
        border-color: var(--primary);
        box-shadow: 0 0 0 3px rgba(28, 63, 35, 0.2);
        outline: none;
    }

    .filter-actions {
        display: flex;
        gap: 0.75rem;
        align-items: flex-end;
        margin-bottom: 4px;
    }

    .btn {
        padding: 0.5rem 1rem;
        border-radius: 8px;
        font-weight: 500;
        cursor: pointer;
        transition: all 0.2s;
        border: none;
        display: inline-flex;
        align-items: center;
        gap: 0.5rem;
    }

    .btn-primary {
        background: var(--primary);
        color: white;
    }

    .btn-primary:hover {
        background: var(--primary-light);
    }

    .btn-outline {
        background: transparent;
        border: 1px solid var(--border);
        color: var(--text);
    }

    .btn-outline:hover {
        background: rgba(0, 0, 0, 0.05);
    }

    /* ===== Summary Cards ===== */
    .summary-cards {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
        gap: 1rem;
        margin-bottom: 2rem;
    }

    .summary-card {
        background: var(--card-bg);
        border-radius: 10px;
        padding: 1.5rem;
        border-left: 4px solid var(--primary);
        box-shadow: 0 2px 8px rgba(0, 0, 0, 0.05);
    }

    .summary-card .value {
        font-size: 1.75rem;
        font-weight: 700;
        color: var(--primary);
        margin-bottom: 0.25rem;
    }

    .summary-card .label {
        font-size: 0.875rem;
        color: var(--text-light);
    }

    /* ===== Payment Table ===== */
    .payment-table-container {
        overflow-x: auto;
        border-radius: 10px;
        border: 1px solid var(--border);
    }

    .payment-table {
        width: 100%;
        border-collapse: collapse;
    }

    .payment-table th {
        background: var(--primary);
        color: white;
        padding: 1rem;
        text-align: left;
        font-weight: 500;
    }

    .payment-table td {
        padding: 0.5rem;
        border-bottom: 1px solid var(--border);
        color: var(--text);
    }

    .payment-table tr:last-child td {
        border-bottom: none;
    }
    .payment-table tr:nth-child(even) {
        background-color: rgba(4, 70, 18, 0.06); /* Very subtle green tint */
    }

    .payment-table tr:hover {
        background: rgba(28, 63, 35, 0.05);
    }

    .payment-method {
        display: flex;
        align-items: center;
        gap: 0.5rem;
    }

    .payment-method img {
        width: 24px;
        height: 24px;
        border-radius: 4px;
    }

    .badge {
        padding: 0.35rem 0.75rem;
        border-radius: 20px;
        font-size: 0.75rem;
        font-weight: 500;
    }

    .badge-success {
        background: rgba(56, 161, 105, 0.1);
        color: var(--success);
    }

    /* ===== Empty State ===== */
    .empty-state {
        text-align: center;
        padding: 3rem;
        color: var(--text-light);
    }

    .empty-state i {
        font-size: 3rem;
        opacity: 0.5;
        margin-bottom: 1rem;
    }

    .close-button {
    position: relative;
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
    /* ===== Responsive Adjustments ===== */
    @media (max-width: 768px) {
        .filter-section {
            flex-direction: column;
        }

        .summary-cards {
            grid-template-columns: 1fr;
        }

        .payment-table th,
        .payment-table td {
            padding: 0.75rem;
        }
    }

    /* ===== Animations ===== */
    @keyframes fadeIn {
        from { opacity: 0; transform: translateY(10px); }
        to { opacity: 1; transform: translateY(0); }
    }

    .payment-table tr {
        animation: fadeIn 0.3s ease forwards;
    }
</style>
@endsection

@section('content')
<!-- Page Loader -->
{{-- <div class="page-loader">
  <div class="loader-container">
    <h3 class="loader-text">Loading ...</h3>
    <div class="progress-bar">
      <div class="progress"></div>
    </div>
  </div>
</div> --}}

<section class="page-header">
    <div class="page-header__bg"></div>
    <div class="page-header__layer"></div>
    <div class="container">
        <h2 class="page-header__title bw-split-in-left">Dhaka Fiber Net Limited | DFN Care</h2>
        <ul class="ienet-breadcrumb list-unstyled">
            <li><a href="{{ url('/') }}">Home</a></li>
            <li><span>Payment History</span></li>
        </ul>
    </div>
</section>

<section class="user-dashboard">
    <div class="container pt-5">
        <div class="news-area">
            <div class="row">
                @include('users.layouts.sidenav')
                <div class="col-md-9">
                    @include('users.layouts.UserProfileCard')
                    

                    <!-- Payment History Section -->
                    <div class="payment-history-container">
                        <div class="d-flex justify-content-between align-items-center mb-4">
                            <h3 class="mb-0">Payment History</h3>
                            {{-- <div class="filter-actions">
                                <button class="btn btn-outline" id="exportBtn">
                                    <i class="fas fa-download"></i> Statement
                                </button>
                            </div> --}}
                            <a href="{{ url()->previous() }}" class="close-button" aria-label="Close">
                                <svg width="24" height="24" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                                  <path d="M18 6L6 18M6 6L18 18" stroke="currentColor" stroke-width="2" stroke-linecap="round"/>
                                </svg>
                            </a>

                        </div>

                        <!-- Filter Section -->
                        <form action="{{ route('user.statement') }}" method="GET" >
                        <div class="filter-section">

                                <div class="filter-group">
                                    <label for="start-date">From Date</label>
                                    <input type="date" id="start-date" name="start_date" value="{{ old('start_date', \Carbon\Carbon::now()->subMonths(12)->format('Y-m-d')) }}" required >
                                </div>
                                <input type="hidden" name="client_id" value="{{ Session::get('client_id') }}">
                                <div class="filter-group">
                                    <label for="end-date">To Date</label>
                                    <input type="date" id="end-date" name="end_date" value="{{ old('start_date', \Carbon\Carbon::now()->endOfMonth()->format('Y-m-d')) }}" required>
                                </div>
                                <div class="filter-actions">
                                    <button class="btn btn-primary" id="applyFilter">
                                        <i class="fas fa-filter"></i> Statement
                                    </button>
                                    {{-- <button class="btn btn-outline" id="resetFilter">
                                        <i class="fas fa-sync-alt"></i> Reset
                                    </button> --}}
                                </div>
                                
                        </div>
                        </form> 
                        <!-- Summary Cards -->
                        {{-- <div class="summary-cards">
                            <div class="summary-card">
                                <div class="value">{{ count($paginatedBills) }}</div>
                                <div class="label">Total Payments</div>
                            </div>
                            <div class="summary-card">
                                <div class="value">{{ $paginatedBills->sum('paid') }} ৳</div>
                                <div class="label">Total Amount</div>
                            </div>
                            <div class="summary-card">
                                <div class="value">{{ $paginatedBills->first()['pay_date'] ?? 'N/A' }}</div>
                                <div class="label">Last Payment</div>
                            </div>
                        </div> --}}

                        <!-- Payment Table -->
                        <div class="payment-table-container">
                            @if(count($paginatedBills) > 0)
                                <table class="payment-table">
                                    <thead>
                                        <tr>
                                            <th>#</th>
                                            <th>Method</th>
                                            <th>Transaction ID</th>
                                            <th>Amount</th>
                                            <th>Date</th>
                                            <th>Status</th>
                                            <th>Print</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @foreach($paginatedBills as $index => $bill)
                                        <tr>
                                            <td>{{ $index + 1 }}</td>
                                            <td>
                                                <div class="payment-method">
                                                    @if($bill['col_rec_by'] == 'Bkash Payment')
                                                        <img src="{{ asset('assets/images/Bkash-Logo.png') }}" alt="Bkash">
                                                        <span>Bkash</span>
                                                    @elseif($bill['col_rec_by'] == 'Nagad Payment')
                                                        <img src="{{ asset('assets/images/Nagad-Logo.wine.png') }}" alt="Nagad">
                                                        <span>Nagad</span>
                                                    @elseif($bill['col_rec_by'] == 'SSLCommarze')
                                                        <img src="{{ asset('assets/images/ssllogo.png') }}" alt="Card">
                                                        <span>Card</span>
                                                    @else
                                                        <span>{{ $bill['col_rec_by'] }}</span>
                                                    @endif
                                                </div>
                                            </td>
                                            <td>{{ $bill['txnno'] }}</td>
                                            <td>{{ $bill['paid'] }} ৳</td>
                                            <td>{{ date('d-m-Y', strtotime($bill['pay_date'])) }}</td>
                                            <td>
                                                <span class="badge badge-success">Paid</span>
                                            </td>
                                            {{-- <td>
                                                <button class="btn btn-outline btn-sm" onclick="printInvoice({{ $bill['id'] }})">
                                                    <i class="fas fa-print"></i> Invoice
                                                </button>
                                            </td> --}}
                                            <td>
                                                <button class="badge badge-success" onclick="printInvoice({{ $bill['id'] }})"><i class="fa fa-print" aria-hidden="true"></i>
                                                    </button>
                                                    
                                                    {{-- <a href="{{ route('user.paymentInvoice',['bill_id' => $bill['bill_id'] , 'paid' => $bill['paid'] ?? null , 'expiration' => $bill['expiration'] ?? null , 'pay_date' => $bill['pay_date'] , 'sys_date' => $bill['sys_date']]) }}" target="_blank"><i class="fa fa-print" aria-hidden="true"></i>
                                                        Print</a> --}}
                                                <!-- Hidden Invoice Template -->
                                                <div id="invoice-{{ $bill['id'] }}" style="display: none;">
                                                    <html>
                                                    <head>
                                                        <style type="text/css">
                                                            	.apv {  
                                                                    font-family:Cambria, "Hoefler Text", "Liberation Serif", Times, "Times New Roman", serif;
                                                                      position: absolute;
                                                                      text-align: center;
                                                                      width: 120px;
                                                                      height: 100px;	
                                                                      top: 18px;
                                                                      left: 30px;
                                                                      -ms-transform: rotate(-90deg); 
                                                                    -webkit-transform: rotate(-90deg); 
                                                                    transform: rotate(-90deg);
                                                                }
                                                                .com_name{
                                                                    font-family:Cambria, "Hoefler Text", "Liberation Serif", Times, "Times New Roman", serif;
                                                                      position: absolute;
                                                                      text-align: center;
                                                                    alignment-baseline: center;
                                                                      left: 180px;
                                                                      top: 20px;
                                                            /*  		right: 200px;*/
                                                                    /* border: 2px solid #ff0000; */
                                                                }
                                                                .cname_text{
                                                                font-family:Cambria, "Hoefler Text", "Liberation Serif", Times, "Times New Roman", serif;
                                                                font-size: 2.0em;
                                                              }
                                                            h1 {
                                                                font-family:Cambria, "Hoefler Text", "Liberation Serif", Times, "Times New Roman", serif;
                                                                margin-top: 0;
                                                                margin-bottom: -20;
                                                            }
                                                            #narrow {
                                                              float: right;
                                                              width: 285px;
                                                                text-align: right;
                                                              margin-right: 0px;
                                                            /*  padding-right: 10px;*/
                                                            /*  background: lightblue; */ 
                                                            }
                                                                    .f1{
                                                                        font-family:Cambria, "Hoefler Text", "Liberation Serif", Times, "Times New Roman", serif;
                                                                        font-size: 19px;
                                                                    }	
                                                                    .f2{
                                                                        font-size: 15px;
                                                                    }	
                                                                    .f3{
                                                                        font-size: 16.5px;
                                                                    }	
                                                                    .f4{
                                                                        font-size: 12px;
                                                                    }
                                                            #wide {
                                                              float: left;
                                                              width: 385px;
                                                              margin-left: 0px;
                                                            /*  background: lightgreen;*/
                                                            }	
                                                            .watermark {
                                                                width: 290px;
                                                                height: 290px;
                                                                background: url(https://erp.dfnbd.net/upload/48407085.png) no-repeat center;
                                                                background-size: contain; /* optional: scales the image nicely */
                                                                opacity: 0.2;
                                                                z-index: -1;
                                                                position: absolute;
                                                                top: 50%;
                                                                left: 50%;
                                                                transform: translate(-50%, -50%);
                                                            }

                                                            
                                                            .transparentbox
                                                              {
                                                                  width:690px;
                                                                  height:985px;
                                                                  margin-top:40px;
                                                                  margin-left: 50px;
                                                                  background: transparent;
                                                            /*	  border:1px solid;
                                                                  border-color:#CD853F;*/
                                                            /*	  opacity:0.6;
                                                                  filter:alpha(opacity=60);*/
                                                              }
                                                                </style>
                                                    </head>
                                                    <body>
                                                        <div class="transparentbox">
                                                            <div class="watermark"></div>
                                                            <div id="wide">
                                                                <img style="width: 60px; height: 60px;" src="https://erp.dfnbd.net/upload/48407085.png">
                                                                <h1 class="cname_text"><b>Dhaka Fiber Net Ltd.(Head Office)</b></h1>
                                                            </div>
                                                            <div id="narrow">
                                                                <font class="f2">House #89/2, West Panthapath, Haque Chamber, Suit # 10-A,B,C, Dhaka-1215.</font>
                                                                <br><font class="f3">Contact: +88-01866975621,01866975622</font>
                                                                <br><font class="f4">E-mail : support@dfnbd.net, Web: www.dfnbd.net</font>
                                                            </div>
                                                            <br><br>
                                                            <div style="clear:both; margin-top: 100px;">
                                                                <table width="100%" border="1">
                                                                    <tr><td align="center" style="font-size: 16px; font-weight: bold;">Internet Bill : Month of {{ Carbon\Carbon::parse($bill['expiration'])->format('M Y ') }}

                                                                    </td></tr>
                                                                </table>
                                                                <table border="1" width="100%" style="font-size:12px;">
                                                                    <tr>
                                                                        <td align="center"><h4 style="color:#0000A0;">CUSTOMER DETAILS</h4></td>
                                                                        <td align="center"><h4 style="color:#0000A0;">Technical Info</h4></td>
                                                                        <td align="center"><h4 style="color:#0000A0;">Monthly Bill</h4></td>
                                                                    </tr>
                                                                    <tr>
                                                                        <td style="padding-left: 10px;">
                                                                            @php
                                                                            $uid = rand(111111, 999999);
                                                                            $client_id = Session::get('client_id');
                                                                        
                                                                            // Generate cache keys
                                                                            $tokenCacheKey = 'bearer_token_' . $client_id;
                                                                            $userCacheKey = 'user_data_' . $client_id;
                                                                        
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
                                                                        
                                                                                // Store the bearer token in the cache for 60 minutes (adjust as needed)
                                                                                Cache::put($tokenCacheKey, $bearerToken, 60);
                                                                            }
                                                                        
                                                                            // Step 2: Fetch User Data (with caching)
                                                                            if (Cache::has($userCacheKey)) {
                                                                                // Retrieve the user data from the cache
                                                                                $userData = Cache::get($userCacheKey);
                                                                            } else {
                                                                                // Fetch the user data from the API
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
                                                                                        'client_id' => $client_id,
                                                                                    ],
                                                                                ]);
                                                                        
                                                                                $userResponse = curl_exec($userCurl);
                                                                                if (curl_errno($userCurl)) {
                                                                                    Log::error('CURL Error: ' . curl_error($userCurl));
                                                                                    toast('Failed to authenticate user.', 'success');
                                                                                    return back();
                                                                                }
                                                                                curl_close($userCurl);
                                                                        
                                                                                $userData = json_decode($userResponse, true);
                                                                        
                                                                                // Store the user data in the cache for 60 minutes (adjust as needed)
                                                                                Cache::put($userCacheKey, $userData, 60);
                                                                            }
                                                                        
                                                                            // Debugging (optional)
                                                                            // dd($userData);
                                                                        @endphp
                                                                            <b>Name: {{ $userData['data']['0']['name'] }}  </b><br>
                                                                            <b>Address:</b>  {{ $userData['data']['0']['apartment_no'] ?? 'N/A' }} {{  $userData['data']['0']['apartment_name_1'] ?? 'N/A' }} {{  $userData['data']['0']['area_1'] ?? 'N/A' }}<br>
                                                                            @php
                                                                            $uid = rand(111111, 999999);
                                                                            $com_id = Session::get('com_id');
                                                                            $package = $userData['data'][0]['package'] ?? null;

                                                                            $tokenCacheKey = 'bearer_token_' . $com_id;
                                                                            $serviceCacheKey = 'service_data_' . $com_id . '_' . $package;

                                                                            // Step 1: Fetch Bearer Token (with caching)
                                                                            if (Cache::has($tokenCacheKey)) {
                                                                                $bearerToken = Cache::get($tokenCacheKey);
                                                                            } else {
                                                                                $tokenCurl = curl_init();
                                                                                curl_setopt_array($tokenCurl, [
                                                                                    CURLOPT_URL => 'https://erp.dfnbd.net/API/getBearerToken',
                                                                                    CURLOPT_RETURNTRANSFER => true,
                                                                                    CURLOPT_POST => true,
                                                                                    CURLOPT_POSTFIELDS => [
                                                                                        'app_key'    => '2je9aum2gscng80lpur07me6v2',
                                                                                        'app_secret' => '35r36iil5nm6q5m9hiad4dv12hb1roj3qdj6pe6rostbf8p9rfc',
                                                                                        'com_id'     => $com_id,
                                                                                        'uid'        => $uid,
                                                                                    ],
                                                                                    CURLOPT_HTTPHEADER => [
                                                                                        'username: DHAKAFIBERNET',
                                                                                        'password: D@1ha9KfB5eRm3',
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

                                                                                Cache::put($tokenCacheKey, $bearerToken, now()->addMinutes(60));
                                                                            }

                                                                            // Step 2: Fetch Service Data (with caching)
                                                                            if (Cache::has($serviceCacheKey)) {
                                                                                $packageData = Cache::get($serviceCacheKey);
                                                                            } else {
                                                                                $serviceCurl = curl_init();
                                                                                curl_setopt_array($serviceCurl, [
                                                                                    CURLOPT_URL => 'https://erp.dfnbd.net/API/get_service_info',
                                                                                    CURLOPT_RETURNTRANSFER => true,
                                                                                    CURLOPT_POST => true,
                                                                                    CURLOPT_POSTFIELDS => [
                                                                                        'uid'    => $uid,
                                                                                        'id'     => $package,
                                                                                        'status' => '',
                                                                                        'limit'  => 1,
                                                                                        'com_id' => $com_id,
                                                                                    ],
                                                                                    CURLOPT_HTTPHEADER => [
                                                                                        'Authorization: Bearer ' . $bearerToken,
                                                                                    ],
                                                                                ]);

                                                                                $serviceResponse = curl_exec($serviceCurl);
                                                                                if (curl_errno($serviceCurl)) {
                                                                                    throw new \Exception('CURL Error: ' . curl_error($serviceCurl));
                                                                                }
                                                                                curl_close($serviceCurl);

                                                                                $packageData = json_decode($serviceResponse, true);
                                                                                Cache::put($serviceCacheKey, $packageData, now()->addMinutes(60));
                                                                            }
                                                                        @endphp

                                                                        <b>Package:</b> {{ $packageData['data'][0]['srvname'] ?? 'N/A' }}<br>
                                                                            <b>Invoice No:</b> {{ $bill['bill_id'] }}<br>
                                                                            <b>Issue Date:</b>{{ date('d-m-Y', strtotime($bill['sys_date'])) }} <br>
                                                                            {{-- <b>Due Date:</b> {{ $bill['pay_date'] }} --}}
                                                                        </td>
                                                                        <td style="padding-left: 5px;">
                                                                            <table border="0">
                                                                                <tr><td><b>Client PPPoE ID:</b></td><td>&nbsp;{{ $userData['data']['0']['user_name'] ?? 'N/A' }}</td></tr>                                                                                
                                                                                <tr><td><b>IP Address:</b></td><td>&nbsp;{{ $userData['data']['0']['ip'] ?? 'N/A' }}</td></tr>
                                                                                <tr><td><b>Physical Address:</b></td><td>&nbsp;{{ $userData['data']['0']['mac_1'] ?? 'N/A' }}</td></tr>
                                                                            </table>
                                                                        </td>
                                                                        <td align="center">{{ $bill['paid'] }}/-</td>
                                                                    </tr>
                                                                    <tr>
                                                                        <td align="right" colspan="2"><b>Total Amount = &nbsp;</b></td>
                                                                        <td align="center"><b>{{ $bill['paid'] }}/-</b></td>
                                                                    </tr>
                                                                    <tr>
                                                                        <td colspan="3" style="padding-left: 10px;">In Words: <b>{{ \App\Helpers\NumberToWords::convert($bill['paid']) }}

                                                                            Taka Only.</b></td>
                                                                    </tr>
                                                                </table>
                                                            </div>
                                                            <div style="clear:both; padding-top:75px; font-size:14px;">
                                                                <p style="float: right;"><b>This is a system-generated online invoice. No signature is required.</b></p> 
                                                            </div>   
                                                            <div style="clear:both; padding-top:75px; font-size:14px;position: absolute;bottom: 20px;">
                                                               <p style="float: left;gap:20px;">Help Line Number: 09611688988</p> 
                                                            </div>
 

                                                            
                                                        </div>
                                                        
                                                    </body>
                                                    </html>
                                                </div>
                                            </td>
                                        </tr>
                                        @endforeach
                                    </tbody>
                                </table>
                            @else
                                <div class="empty-state">
                                    <i class="fas fa-file-invoice-dollar"></i>
                                    <h4>No Payments Found</h4>
                                    <p>You haven't made any payments yet.</p>
                                </div>
                            @endif
                        </div>

                        <!-- Pagination -->
                        @if(count($paginatedBills) > 0)
                            <div class="pagination-wrapper mt-4" style="float: right;">
                                {{ $paginatedBills->links() }}
                            </div>
                        @endif
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Hidden Invoice Templates -->
@foreach($paginatedBills as $bill)
<div id="invoice-{{ $bill['id'] }}" style="display: none;">
    <!-- Your existing invoice template -->
</div>
@endforeach

@endsection

@section('scripts')
<script>

    // Filter Functionality
    document.getElementById('applyFilter').addEventListener('click', () => {
        const startDate = document.getElementById('start-date').value;
        const endDate = document.getElementById('end-date').value;
        const method = document.getElementById('payment-method').value;
        const search = document.getElementById('search').value;

        // Build query string
        let query = `?start_date=${startDate}&end_date=${endDate}`;
        if (method) query += `&method=${method}`;
        if (search) query += `&search=${search}`;

        // Reload with filters
        window.location.href = window.location.pathname + query;
    });

    // Reset Filters
    document.getElementById('resetFilter').addEventListener('click', () => {
        window.location.href = window.location.pathname;
    });


    // Print Invoice
    function printInvoice(billId) {
        const invoiceContent = document.getElementById(`invoice-${billId}`).innerHTML;
        const printWindow = window.open('', '', 'width=800,height=600');
        printWindow.document.open();
        printWindow.document.write(invoiceContent);
        printWindow.document.close();
        printWindow.print();
    }
</script>
<script>
    function printInvoice(billId) {
        let invoiceContent = document.getElementById('invoice-' + billId).innerHTML;
        let printWindow = window.open('', '', 'width=800,height=600');
        printWindow.document.open();
        printWindow.document.write(invoiceContent);
        printWindow.document.close();
        printWindow.print();
    }
</script>
@endsection