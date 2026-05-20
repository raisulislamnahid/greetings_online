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
        padding: 20px;
        margin-bottom: 20px;
    }
    
    .section-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-bottom: 20px;
    }
    
    .section-header h3 {
        font-size: 18px;
        font-weight: 600;
        margin: 0;
    }
    
    .view-all {
        font-size: 14px;
        color: #4e73df;
        text-decoration: none;
    }
    
    /* Offers Carousel */
    .offers-carousel {
        display: flex;
        gap: 15px;
        overflow-x: auto;
        padding-bottom: 10px;
    }
    
    .offer-card {
        min-width: 250px;
        border-radius: 10px;
        overflow: hidden;
        position: relative;
        box-shadow: 0 4px 10px rgba(0, 0, 0, 0.05);
        transition: transform 0.3s;
    }
    
    .offer-card:hover {
        transform: translateY(-5px);
    }
    
    .offer-badge {
        position: absolute;
        top: 10px;
        right: 10px;
        padding: 3px 10px;
        border-radius: 20px;
        font-size: 12px;
        font-weight: 600;
        color: #fff;
    }
    
    .offer-card.premium .offer-badge {
        background: linear-gradient(135deg, #f6c23e 0%, #dda20a 100%);
    }
    
    .offer-card.popular .offer-badge {
        background: linear-gradient(135deg, #e74a3b 0%, #be2617 100%);
    }
    
    .offer-card.new .offer-badge {
        background: linear-gradient(135deg, #36b9cc 0%, #258391 100%);
    }
    
    .offer-content {
        padding: 20px;
        background: #fff;
    }
    
    .offer-content h5 {
        font-size: 16px;
        font-weight: 600;
        margin-bottom: 5px;
    }
    
    .offer-content p {
        font-size: 13px;
        color: #6c757d;
        margin-bottom: 15px;
    }
    
    .offer-price {
        margin-bottom: 15px;
    }
    
    .original-price {
        text-decoration: line-through;
        color: #6c757d;
        font-size: 14px;
        margin-right: 10px;
    }
    
    .discounted-price {
        font-size: 18px;
        font-weight: 600;
        color: #4e73df;
    }
    
    .offer-content button {
        width: 100%;
    }
    
    /* Packages Grid */
    .packages-grid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
        gap: 20px;
    }
    
    .package-card {
        border: 1px solid #eee;
        border-radius: 10px;
        padding: 20px;
        text-align: center;
        position: relative;
        transition: transform 0.3s, box-shadow 0.3s;
    }
    
    .package-card:hover {
        transform: translateY(-5px);
        box-shadow: 0 10px 25px rgba(0, 0, 0, 0.1);
    }
    
    .package-card.featured {
        border: 2px solid #4e73df;
    }
    
    .featured-badge {
        position: absolute;
        top: -10px;
        left: 50%;
        transform: translateX(-50%);
        background: #4e73df;
        color: #fff;
        padding: 3px 15px;
        border-radius: 20px;
        font-size: 12px;
        font-weight: 600;
    }
    
    .package-header h5 {
        font-size: 18px;
        font-weight: 600;
        margin-bottom: 5px;
    }
    
    .package-header p {
        font-size: 14px;
        color: #6c757d;
        margin-bottom: 15px;
    }
    
    .package-speed h2 {
        font-size: 36px;
        font-weight: 700;
        margin-bottom: 5px;
        color: #4e73df;
    }
    
    .package-speed span {
        font-size: 16px;
        font-weight: 400;
        color: #6c757d;
    }
    
    .package-price h3 {
        font-size: 28px;
        font-weight: 600;
        margin-bottom: 20px;
    }
    
    .package-price span {
        font-size: 14px;
        font-weight: 400;
        color: #6c757d;
    }
    
    .package-features {
        list-style: none;
        padding: 0;
        margin: 0 0 20px 0;
        text-align: left;
    }
    
    .package-features li {
        margin-bottom: 10px;
        font-size: 14px;
    }
    
    .package-features i {
        margin-right: 8px;
        color: #4e73df;
    }
    
    /* Payment Options */
    .payment-options {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(150px, 1fr));
        gap: 15px;
    }
    
    .payment-btn {
        width: 100%;
        padding: 15px;
        border-radius: 8px;
        border: 1px solid #eee;
        background: #fff;
        display: flex;
        flex-direction: column;
        align-items: center;
        justify-content: center;
        transition: all 0.3s;
    }
    
    .payment-btn:hover {
        transform: translateY(-3px);
        box-shadow: 0 5px 15px rgba(0, 0, 0, 0.1);
    }
    
    .payment-btn img {
        height: 30px;
        margin-bottom: 10px;
    }
    
    .payment-btn span {
        font-size: 14px;
        font-weight: 500;
    }
    
    .payment-btn.bkash:hover {
        border-color: #d51469;
        background: rgba(213, 20, 105, 0.05);
    }
    
    .payment-btn.nagad:hover {
        border-color: #d58114;
        background: rgba(213, 129, 20, 0.05);
    }
    
    .payment-btn.ssl:hover {
        border-color: #2114d5;
        background: rgba(33, 20, 213, 0.05);
    }
    
    .payment-btn.bank:hover {
        border-color: #14d52e;
        background: rgba(20, 213, 46, 0.05);
    }
    
    /* Usage Analytics */
    .usage-analytics {
        display: grid;
        grid-template-columns: 2fr 1fr;
        gap: 20px;
    }
    
    .usage-chart {
        height: 250px;
    }
    
    .usage-stats {
        display: grid;
        grid-template-columns: 1fr;
        gap: 15px;
    }
    
    .stat-item {
        background: #f8f9fa;
        border-radius: 8px;
        padding: 15px;
        display: flex;
        align-items: center;
    }
    
    .stat-icon {
        width: 40px;
        height: 40px;
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        margin-right: 15px;
        color: #fff;
    }
    
    .stat-icon.download {
        background: #4e73df;
    }
    
    .stat-icon.upload {
        background: #1cc88a;
    }
    
    .stat-icon.data {
        background: #36b9cc;
    }
    
    .stat-icon.reset {
        background: #f6c23e;
    }
    
    .stat-info h5 {
        font-size: 13px;
        color: #6c757d;
        margin-bottom: 5px;
    }
    
    .stat-info h6 {
        font-size: 16px;
        font-weight: 600;
        margin: 0;
    }
    
    .stat-info h6 span {
        font-size: 10px;
        font-weight: 400;
        color: #6c757d;
    }
    
    /* Activity Timeline */
    .activity-timeline {
        display: grid;
        gap: 15px;
    }
    
    .activity-item {
        display: flex;
        align-items: center;
        padding: 15px;
        background: #fff;
        border-radius: 8px;
        box-shadow: 0 5px 15px rgba(0, 0, 0, 0.1);
    }
    .activity-item:hover {
        background: rgb(28, 63, 34,0.06);
        border: .6px solid #7aa832;
        border-radius: 8px;
    }
    
    .activity-icon {
        width: 40px;
        height: 40px;
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        margin-right: 15px;
        color: #fff;
    }
    
    .activity-icon.success {
        background: #1cc88a;
    }
    
    .activity-icon.warning {
        background: #f6c23e;
    }
    
    .activity-icon.info {
        background: #36b9cc;
    }
    
    .activity-content h5 {
        font-size: 15px;
        font-weight: 600;
        margin-bottom: 5px;
    }
    
    .activity-content p {
        font-size: 13px;
        margin: 0;
    }
    
    .activity-amount {
        margin-left: auto;
        font-weight: 600;
        color: #1cc88a;
    }
    /* .activity-item:nth-child(odd) {
        background: rgba(122, 168, 50, 0.08); 
    } */

    /* Payment Modal */
    .payment-modal {
        display: none;
        position: fixed;
        top: 50%;
        left: 50%;
        transform: translate(-50%, -50%);
        width: 80%;
        max-width: 800px;
        height: 80vh;
        background: white;
        border-radius: 10px;
        box-shadow: 0 10px 30px rgba(0, 0, 0, 0.2);
        z-index: 1050;
        overflow: hidden;
    }
    
    .modal-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        padding: 15px 20px;
        background: #f8f9fa;
        border-bottom: 1px solid #eee;
    }
    
    .modal-header h5 {
        margin: 0;
        font-size: 18px;
    }
    
    .close-btn {
        border: none;
        background: none;
        font-size: 20px;
        cursor: pointer;
        color: #6c757d;
    }
    
    .payment-modal iframe {
        width: 100%;
        height: calc(100% - 52px);
        border: none;
    }
    
    /* Bank Transfer Modal */
    .bank-details {
        margin-bottom: 20px;
    }
    
    .bank-info {
        display: flex;
        align-items: center;
        margin-bottom: 20px;
    }
    
    .bank-logo {
        width: 50px;
        height: 50px;
        border-radius: 50%;
        overflow: hidden;
        margin-right: 15px;
        background: #f8f9fa;
        display: flex;
        align-items: center;
        justify-content: center;
    }
    
    .bank-logo img {
        max-width: 80%;
        max-height: 80%;
    }
    
    .bank-text h6 {
        font-size: 16px;
        font-weight: 600;
        margin-bottom: 5px;
    }
    
    .bank-text p {
        font-size: 14px;
        color: #6c757d;
        margin: 0;
    }
    
    .bank-account-details {
        list-style: none;
        padding: 0;
        margin: 0;
        border: 1px solid #eee;
        border-radius: 8px;
        overflow: hidden;
    }
    
    .bank-account-details li {
        display: flex;
        justify-content: space-between;
        padding: 12px 15px;
        border-bottom: 1px solid #eee;
    }
    
    .bank-account-details li:last-child {
        border-bottom: none;
    }
    
    .bank-account-details li span:first-child {
        color: #6c757d;
    }
    
    .bank-account-details li span:last-child {
        font-weight: 500;
    }
    
    .file-upload-wrapper {
        position: relative;
        margin-bottom: 10px;
    }
    
    .file-upload-wrapper input[type="file"] {
        position: absolute;
        left: 0;
        top: 0;
        opacity: 0;
        width: 100%;
        height: 100%;
        cursor: pointer;
    }
    
    .upload-label {
        display: flex;
        flex-direction: column;
        align-items: center;
        justify-content: center;
        padding: 30px;
        border: 2px dashed #ddd;
        border-radius: 8px;
        background: #f8f9fa;
        text-align: center;
        cursor: pointer;
    }
    
    .upload-label i {
        font-size: 24px;
        color: #6c757d;
        margin-bottom: 10px;
    }
    /* .dropdown-menu {
        z-index: 1500;
    } */
    .upload-label span {
        font-size: 14px;
        color: #6c757d;
    }
        /* Special Offers Section - Simplified */
    .special-offers {
        padding: 40px 0;
        background: #f8fafc;
    }

    .section-header {
        text-align: center;
        margin-bottom: 30px;
    }

    .section-header h2 {
        font-size: 28px;
        color: #2d3748;
        margin-bottom: 8px;
    }

    .section-header p {
        color: #718096;
        font-size: 16px;
    }

    .offer-grid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
        gap: 20px;
    }

    .offer-card {
        background: white;
        border-radius: 8px;
        padding: 25px;
        box-shadow: 0 4px 6px rgba(0,0,0,0.05);
        position: relative;
        border: 1px solid #e2e8f0;
        transition: transform 0.2s ease;
    }

    .offer-card:hover {
        transform: translateY(-3px);
        box-shadow: 0 6px 12px rgba(0,0,0,0.1);
    }

    .offer-card.highlight {
        border-top: 3px solid #7AA832;
    }

    .offer-tag {
        position: absolute;
        top: -10px;
        right: 15px;
        background: #4e54c8;
        color: white;
        padding: 4px 12px;
        border-radius: 20px;
        font-size: 12px;
        font-weight: 600;
    }

    .offer-card h3 {
        font-size: 20px;
        color: #2d3748;
        margin-bottom: 15px;
    }

    .price {
        margin-bottom: 15px;
    }

    .original {
        text-decoration: line-through;
        color: #718096;
        font-size: 14px;
        margin-right: 8px;
    }

    .discounted {
        font-size: 22px;
        font-weight: 700;
        color: #4e54c8;
    }

    .features {
        list-style: none;
        padding: 0;
        margin: 0 0 20px 0;
    }

    .features li {
        padding: 6px 0;
        color: #4a5568;
        font-size: 15px;
        position: relative;
        padding-left: 20px;
    }

    .features li:before {
        content: "✓";
        color: #4e54c8;
        position: absolute;
        left: 0;
    }


    @media (max-width: 768px) {
        .offer-grid {
            grid-template-columns: 1fr;
        }
        
        .section-header h2 {
            font-size: 24px;
        }
    }
    
    /* Responsive Adjustments */
    @media (max-width: 992px) {
        .usage-analytics {
            grid-template-columns: 1fr;
        }
        
        .packages-grid {
            grid-template-columns: 1fr;
        }
    }
    
    @media (max-width: 768px) {
        .profile-header {
            flex-direction: column;
            text-align: center;
        }
        
        .user-avatar-container {
            margin-right: 0;
            margin-bottom: 15px;
        }
        
        .account-switcher {
            margin-left: 0;
            margin-top: 15px;
        }

        
        .payment-options {
            grid-template-columns: 1fr 1fr;
        }
        
        .payment-modal {
            width: 95%;
            height: 90vh;
        }
    }
    
    @media (max-width: 576px) {
        .payment-options {
            grid-template-columns: 1fr;
        }
        
        .offer-card {
            min-width: 200px;
        }
    }
     .payment-btn.disabled {
        opacity: 1;
        pointer-events: none;
    }
    
    .highlight-label {
        background-color: #fff3cd;
        border: 1px solid #ffc107;
        padding: 4px 8px;
        border-radius: 4px;
        transition: background-color 0.3s;
    }
    /* Red circle around checkbox */
    .checkbox-error {
        outline: 2px solid rgb(228, 43, 43);
        outline-offset: 2px;
        /* border-radius: 5px; */
    }

  /* Dashboard Styles */
  .data-usage-dashboard {
    max-width: 1200px;
    margin: 20px auto;
    padding: 20px;
    background: #fff;
    border-radius: 10px;
    box-shadow: 0 2px 10px rgba(0,0,0,0.05);
    font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
  }
  
  .dashboard-header {
    display: flex;
    justify-content: space-between;
    align-items: center;
    margin-bottom: 25px;
  }
  
  .text-primary {
    color: #3498db;
    text-decoration: none;
    font-weight: 600;
    font-size: 0.95rem;
    cursor: pointer;
  }

  .text-primary::after {
    content: "Activation: {{ date('d F Y', strtotime($userData['data'][0]['active_date'])) }}";
    position: absolute;
    right: 12px; 
    bottom: 10px;
    transform: translateY(-150%);
    background-color: #159C6B;
    /* border: 1px solid #7BA833; */
    color: #fff;
    padding: 3px 9px;
    border-radius: 6px;
    white-space: nowrap;
    opacity: 0;
    pointer-events: none;
    transition: opacity 0.3s ease, transform 0.3s ease;
    font-size: 11px;
    box-shadow: 0 4px 10px rgba(0, 0, 0, 0.2);
    z-index: 10;
}

.text-primary:hover::after {
    opacity: 1;
    transform: translateY(-50%) translateX(5px);
}
  
  .usage-grid {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
    gap: 20px;
  }
  
  .usage-card {
    background: #f9f9f9;
    border-radius: 8px;
    padding: 15px;
  }
  
  .graph-container {
    height: 150px;
    margin-bottom: 10px;
  }
  
  .usage-graph {
    width: 100%;
    height: 100%;
    object-fit: contain;
  }
  
  /* Modal Styles */
  .modal {
    display: none;
    position: fixed;
    z-index: 1000;
    left: 0;
    top: 0;
    width: 100%;
    height: 100%;
    background-color: rgba(0,0,0,0.7);
  }
  
  .modal-content {
    background-color: #fefefe;
    margin: 20px auto;
    padding: 20px;
    border-radius: 8px;
    width: 90%;
    max-width: 1000px;
    max-height: 90vh;
    overflow-y: auto;
    position: relative;
  }
  
.close {
    color: #28533D;
    float: right;
    font-size: 28px;
    font-weight: bold;
    cursor: pointer;
    position: absolute; /* Change to absolute positioning */

    
    right: 20px;
    top: -5px;
}
  
  .modal-graphs {
    display: grid;
    grid-template-columns: repeat(2, 1fr);
    gap: 20px;
    margin: 10px 0;
  }
  
  .modal-graph-container {
    background: #fff;
    padding: 15px;
    border-radius: 6px;
    border: 1px solid #eee;
  }
  
  .modal-graph-container img {
    width: 100%;
    height: auto;
    max-height: 250px;
    object-fit: contain;
  }
  
  .modal-graph-container h3 {
    margin-top: 0;
    color: #2c3e50;
  }
  
  .modal-footer {
    text-align: right;
    padding-top: 15px;
  }
  
  .close-btn {
    padding: 8px 16px;
    background: #3498db;
    color: white;
    border: none;
    border-radius: 4px;
    cursor: pointer;
  }

  @media (max-width: 768px) {
    .modal-graphs {
      grid-template-columns: 1fr;
    }
  }
.email-modal-overlay {
    position: fixed;
    inset: 0;
    background: rgba(0,0,0,0.4);
    display: none;
    align-items: center;
    justify-content: center;
    z-index: 9999;
}

.email-modal {
    background: #fff;
    width: 320px;
    border-radius: 8px;
    padding: 15px;
    animation: fadeIn 0.2s ease-in-out;
}

.modal-header {
    display: flex;
    justify-content: space-between;
    align-items: center;
}

.close-modal {
    border: none;
    background: none;
    font-size: 20px;
    cursor: pointer;
}

@keyframes fadeIn {
    from { transform: scale(0.95); opacity: 0; }
    to { transform: scale(1); opacity: 1; }
}


</style>
@endsection
@extends('layouts.web.master')
@section('title' , 'DFN Care Dashbaord')
@section('content')

<section class="page-header">
    <div class="page-header__bg"></div>
    <div class="page-header__layer"></div>
    <div class="container">
        <h2 class="page-header__title bw-split-in-left">Dhaka Fiber Net Limited | DFN Care </h2>
        <ul class="ienet-breadcrumb list-unstyled">
            <li><a href="{{ url('/') }}">Home</a></li>
            <li><span>My Internet</span></li>
        </ul>
    </div>
</section>

<section class="user-dashboard">
    <button class="toggle-sidebar-btn" id="toggleSidebar">Menu ☰</button>
    <div class="container">
        <div class="row">
            @include('users.layouts.sidenav')
            <div class="col-md-9">
                <!-- User Profile Card with Dropdown -->
                @include('users.layouts.UserProfileCard')
                <!-- Quick Stats Cards -->
                <div class="row quick-stats mt-4">
                    @php
                    $uid = rand(111111,999999);
                    $com_id = Session::get('com_id');
                    $package = $userData['data']['0']['package'];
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
                            'limit' => 1,
                            'com_id' => $com_id
                        ),
                    ]);
                    
                    $serviceResponse = curl_exec($serviceCurl);
                    if (curl_errno($serviceCurl)) {
                        throw new \Exception('CURL Error: ' . curl_error($serviceCurl));
                    }
                    curl_close($serviceCurl);
                    
                    $packageData =   json_decode($serviceResponse, true);

                    $comCurl = curl_init();
                    curl_setopt_array($comCurl, [
                        CURLOPT_URL => 'https://erp.dfnbd.net/API/get_com_info',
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
                            'id' => $com_id
                        ),
                    ]);
                    
                    $comResponse = curl_exec($comCurl);
                    if (curl_errno($comCurl)) {
                        throw new \Exception('CURL Error: ' . curl_error($comCurl));
                    }
                    curl_close($comCurl);
                    
                    $com_data =   json_decode($comResponse, true);



                    @endphp

                    @php
                        $expirationDate = \Carbon\Carbon::parse($userData['data'][0]['expiration']);
                        $now = \Carbon\Carbon::now();
                        
                        if ($expirationDate->isPast()) {
                            $countdownText = 'Expired';
                            $color = '#F13A1D!important';
                        } else {
                            $diffDays = $now->diffInDays($expirationDate);
                            $diffHours = $now->diffInHours($expirationDate) % 24;
                            $countdownText = "Live Time: $diffDays days, $diffHours hours";
                            $color = '#336EF8!important';
                        }
                    @endphp

        <div class="col-md-6 col-lg-6 pb-3">
            <div class="stat-card plan-card position-relative p-4 rounded shadow-sm">
                <div class="stat-content">
                    <div class="d-flex justify-content-between align-items-center" >
                        <h5 style="float:left;color:#000;"><i class="fas fa-building"></i> Head Office</h5>
                    </div>
                    <p class="text-dark ">24/7 Remote Support | Hotline </p>
                    <h3 style="font-size: 18px!important;"><i class="fas fa-phone"></i>
                        09611688988, 01866975621-22              
                    </h3>
                    <p class="text-secondary "> <b><i class="fas fa-map-marker-alt"></i> 89/2, West Panthapath, Haque Chamber, Suit # 10-B & C, Dhaka-1215</b> </p>
                </div>
            </div>
        </div>
            
        <div class="col-md-6 col-lg-6 pb-3 ">
            <div class="stat-card plan-card position-relative p-4 rounded shadow-sm">
                {{-- <div class="stat-icon">
                    <i class="fas fa-building"></i>
                </div> --}}
                <div class="stat-content">
                    <div class="d-flex justify-content-between  align-items-center" >
                        <h5 style="float:left;" class="text-dark"><i class="fas fa-building"></i> {{ $com_data['data']['0']['company_name'] }}</h5>
                    </div>
                    <p class="text-dark"> PoP Office | Support Hour: 10 AM to 8 PM</p>
                    @php
                        $mobiles = explode(',', $com_data['data']['0']['mobile']);
                    @endphp
                    <h3 style="font-size: 18px!important;"> <i class="fas fa-phone"></i>
                        @foreach ($mobiles as $mobile)
                            {{ $mobile }} @if (!$loop->last), @endif
                        @endforeach
                    </h3>
                    <p class="text-secondary"> <b><i class="fas fa-map-marker-alt"></i> {{ $com_data['data']['0']['address'] }}</b> </p>
                </div>
            </div>
        </div>
    


    <div class="col-md-6 col-lg-6">
        <div class="stat-card plan-card position-relative p-4 rounded shadow-sm">
            <div class="stat-icon">
                <i class="fas fa-wifi"></i>
            </div>
            <div class="stat-content">
                <div class="d-flex justify-content-between align-items-center" >
                    <h5 style="float:left;">Current Package Plan</h5>
                    {{-- <h5 style="float:right;">
                        <a href="#" class="text-primary small" data-bs-toggle="modal" data-bs-target="#migrateModal">Upgrade</a>
                    </h5> --}}
                </div>
                               
                {{-- {{ explode(' ', $packageData['data'][0]['descr'] ?? 'Default Value')[0] . '' }} --}}

                <h3>
                    @if (isset($packageData['data'][0]['descr']) && !empty($packageData['data'][0]['descr']))
                        {{ $packageData['data'][0]['descr'] }} 
                        
                        
                    @endif
                    
                    
                </h3>
                <p class="text-primary"> <b>Expires in: {{ date('d F Y', strtotime($userData['data'][0]['expiration'])) }}</b> </p>
            </div>
        </div>
    </div>

            <!-- Migration Modal -->
            <div class="modal fade" id="migrateModal" tabindex="-1" aria-labelledby="migrateModalLabel" aria-hidden="true">
                <div class="modal-dialog">
                    <div class="modal-content">
                    
                        <div class="modal-header" >
                            <h5 class="modal-title" id="migrateModalLabel">Migrate to Another Package</h5>
                            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                        </div>
                        
                        <div class="modal-body">
                            <form id="migrateForm">
                                <div class="mb-3">
                                    <label for="packageSelect" class="form-label">Choose a New Package</label>
                                    <select class="form-select" id="packageSelect" onchange="showPackageDetails()">
                                        <option selected disabled>Select package</option>
                                        @foreach ($packages as $package)
                                            <option value="{{ $package['id'] }}" data-name="{{ $package['name'] }}" data-price="{{ $package['price'] }}" data-expiry="{{ $package['expiry'] }}">{{ $package['name'] }} | {{ $package['price'] }} taka</option>
                                        @endforeach

                                    </select>
                                </div>
            
                                <!-- Package Details Box -->
                                <div id="packageDetails" class="border rounded p-3" style="padding: 10px;">
                                    <h6>Package Details</h6>
                                    <p><strong>Package Name:</strong> <span id="detailName"></span></p>
                                    <p><strong>Price:</strong> <span id="detailPrice"></span></p>
                                    <p><strong>Expire Date:</strong> <span id="new_expire_date1"></span></p>
                                </div>
                                <input type="hidden" id="package_com_id" name="com_id" value="{{ Session::get('com_id') }}">
                                <input type="hidden" id="package_client_id" name="client_id" value="{{ Session::get('client_id') }}">
                                <input type="hidden" id="package_user_name" name="user_name" value="{{ Session::get('user_name') }}">
                                <input type="hidden" id="new_price" name="price" value="">
                                <input type="hidden" id="old_price" name="old_price" value="{{ $userData['data'][0]['monthly_fee'] }}">
                                <input type="hidden" id="new_expire_date" name="expiration" value="">
                                <input type="hidden" id="old_expire_date" name="old_expiration" value="{{ $userData['data'][0]['expiration'] }}">
                                {{-- <input type="hidden" id="old_package" name="old_package" value="{{ $packageData['data'][0]['id'] }}"> --}}
                                <input type="hidden" id="new_package1" name="new_package1" value=""> 
                            </form>
                        </div>
            
                        <div class="modal-footer">
                            <button type="button" class="btn btn-light" data-bs-dismiss="modal">Close</button>
                            <button type="button" class="btn btn-success" onclick="handleMigration()">Migrate</button>
                        </div>
            
                    </div>
                </div>
            </div>

                    <div class="col-md-6 col-lg-6">
                        <div class="stat-card bill-card">
                            <div class="stat-icon">
                                <i class="fas fa-file-invoice-dollar"></i>
                            </div>
                            <div class="stat-content">
                                <h5>Current Package Price</h5>
                                <h3>{{ $userData['data'][0]['monthly_fee'] }}৳</h3>
                                <p class="text-muted" style="color: {{ $color }}"><b> {{ $countdownText }}</b> @if($userData['data'][0]['grace'] == 1) (Active on Grace) @endif </p>
                            </div>
                        </div>
                    </div>

                  
                <!-- Usage Analytics -->
                <div class="dashboard-section mt-4">
                    <div class="usage-analytics">
                        <div class="usage-chart mb-5">
                            <canvas id="wifiUsageChart"></canvas>
                            <div style="text-align:center; margin-top:10px;">
                                Download: <b><span id="downloadSpeeds" style="color:#4E73DF;font-size:16px;" >0</span></b> Mbps | 
                                Upload: <b><span id="uploadSpeeds" style="color:#1DC88A;font-size:16px;">  0</span></b> Mbps
                                 
                                <br>
                                <u><a href="#" class="text-primary mb-5" id="usageHistoryBtn" >Show Graphs</a></u> 
                            </div>
                        </div>

                        <!-- Modal with 4 graphs -->
                        <div class="modal-header">
                                                                
                            <div id="usageHistoryModal" class="modal">
                                
                                <div class="modal-content" >
                                    <span class="close" >&times;</span>
                                    <div class="modal-graphs mt-4">
                                    <div class="modal-graph-container">
                                        <h6>Daily Usage</h6>
                                        @if (!empty($graphData['data']['0']))
                                            <img src="{{ $graphData['data']['0'] }}" alt="Daily History">
                                        @else
                                            <p>No data available for today.</p>
                                        @endif
                                        
                                    </div>
                                    <div class="modal-graph-container">
                                        <h6>Weekly Usage</h6>
                                        @if (!empty($graphData['data']['1']))
                                            <img src="{{ $graphData['data']['1'] }}" alt="Weekly History">
                                        @else
                                            <p>No data available for this week.</p>
                                            
                                        @endif
                                        
                                    </div>
                                    <div class="modal-graph-container">
                                        <h6>Monthly Usage</h6>
                                        @if (!empty($graphData['data']['2']))
                                            <img src="{{ $graphData['data']['2'] }}" alt="Monthly History">
                                        @else
                                            <p>No data available for this month.</p>
                                            
                                        @endif
                                        
                                        
                                    </div>
                                    <div class="modal-graph-container">
                                        <h6>Yearly Usage</h6>
                                        @if (!empty($graphData['data']['3']))
                                            <img src="{{ $graphData['data']['3'] }}" alt="Yearly History">
                                        @else
                                            <p>No data available for this year.</p>
                                            
                                        @endif
                                    </div>
                                    </div>
                                    <div class="modal-footer">
                                    {{-- <button class="close-btn ">Close</button>
                                    </div> --}}
                                </div>
                            </div>
                        </div>

@php
        $inputBytes = $radiousData['data']['acctinputoctets'] ?? 0;
        $outputBytes = $radiousData['data']['acctoutputoctets'] ?? 0; 
        $inputGB = round($inputBytes / 1073741824, 2);
        $outputGB = round($outputBytes / 1073741824, 2);
        
        $todayInputBytes = $radiousData['data']['dacctinputoctets'] ?? 0;
        $todayOutputBytes = $radiousData['data']['dacctoutputoctets'] ?? 0;
        
        $todayInputGB = round($todayInputBytes / 1073741824, 2);
        $todayOutputGB = round($todayOutputBytes / 1073741824, 2);

        $monthInputBytes = $radiousData['data']['macctinputoctets'] ?? 0;
        $monthOutputBytes = $radiousData['data']['macctoutputoctets'] ?? 0;
        
        $monthInputGB = round($monthInputBytes / 1073741824, 2);
        $monthOutputGB = round($monthOutputBytes / 1073741824, 2);

        
@endphp


                        <div class="usage-stats">
                            <div class="stat-item">
                                <div class="stat-icon download">
                                    <i class="fas fa-download"></i>
                                </div>
                                <div class="stat-info">
                                    <h5>Current Session</h5>
                                    <h6> UP: {{ $inputGB }} <span>GB</span> 
                                        <br> DOWN : {{ $outputGB }} <span>GB</span></h6>
                                </div>
                            </div>
                            <div class="stat-item">
                                <div class="stat-icon upload">
                                    <i class="fas fa-upload"></i>
                                </div>
                                <div class="stat-info">
                                    <h5>Today's Total</h5>
                                    <h6> UP: {{ $todayInputGB }} <span>GB</span> 
                                        <br> DOWN : {{ $todayOutputGB }} <span>GB</span></h6>
                                </div>
                            </div>
                             <div class="stat-item">
                                <div class="stat-icon data">
                                    <i class="fas fa-database"></i>
                                </div>
                                <div class="stat-info">
                                    <h5>Month's Total</h5>
                                    <h6> UP: {{ $monthInputGB }} <span>GB</span> 
                                        <br> DOWN : {{ $monthOutputGB }} <span>GB</span></h6>
                                </div>
                            </div> 
                              
                        </div>
                    </div>
                </div>
                <!-- Payment Section -->
                <div class="dashboard-section mt-4" id="show_payment">
                    <div class="section-header">
                        <h3>Payment Methods:</h3>
                    </div>
                    <div class="terms-conditions mt-3 mb-3" >
                        <input type="checkbox" id="terms" >
                        <label for="terms" class="terms-label">
                            I have read and agree to the <a href="{{ url('/page/terms-conditions') }}" class="terms-link">Terms and Conditions</a>, <a href="{{ url('page/privacy-policy') }}" class="terms-link">Privacy Policy</a>, and <a href="{{ url('page/refund-and-return-policy') }}" class="terms-link">Refund and Return Policy</a>.
                        </label>
                    </div>
                    <div class="payment-options">
                        <div class="payment-method">
                            <form id="bkashForm" action="#" method="get" onsubmit="event.preventDefault(); showPaymentPopup(this);">
                                <input type="hidden" value="{{ Session::get('client_id') }}" name="client_id">
                                <input type="hidden" value="1" name="flag">
                                <button type="submit" class="payment-btn bkash">
                                    <img src="{{ asset('assets/images/Bkash-Logo.png') }}" alt="bKash">
                                    <span style="color: #d51469;">Pay with bKash</span>
                                </button>
                            </form>
                        </div>
                        <div class="payment-method">
                            <form id="nagadForm" action="#" method="get" onsubmit="event.preventDefault(); showNagadPopup(this);">
                                <input type="hidden" value="{{ Session::get('client_id') }}" name="client_id">
                                <input type="hidden" value="1" name="flag">
                                <button type="submit" class="payment-btn nagad">
                                    <img src="{{ asset('assets/images/Nagad-Logo.wine.png') }}" alt="Nagad">
                                    <span style="color:#d58114;">Pay with Nagad</span>
                                </button>
                            </form>
                        </div>
                        <div class="payment-method">
                            <form id="sslForm" action="#" method="get" onsubmit="event.preventDefault(); showsslPopup(this);">
                                <input type="hidden" value="{{ Session::get('client_id') }}" name="client_id">
                                <input type="hidden" value="1" name="flag">
                                <button type="submit" class="payment-btn ssl">
                                    <img src="{{ asset('assets/images/ssllogo.png') }}" alt="SSLCommerz">
                                    <span style="color:#2114d5;">Other Payment</span>
                                </button>
                            </form>
                        </div>
                        {{-- <div class="payment-method">
                            <button type="button" class="payment-btn bank" data-bs-toggle="modal" data-bs-target="#bankModal">
                                <img src="{{ asset('assets/images/bank-transfer.png') }}" alt="Bank Transfer">
                                <span>Bank Transfer</span>
                            </button>
                        </div> --}}
                    </div>

                </div>
                <!-- Recent Activity -->
                <div class="dashboard-section mt-4">
                    <div class="section-header">
                        <h3>Recent Transactions:</h3>
                        <a href="{{ route('user.paymentHistory') }}" class="view-all">View All</a>
                    </div>
                    <div class="activity-timeline">
                        @foreach($lastFiveBills as $lastFiveBill)    
                        <div class="activity-item">
                            <div class="activity-icon success">
                                <i class="fas fa-check-circle"></i>
                            </div>
                            <div class="activity-content">
                                <h5>Payment Received</h5>
                                <p class="text-muted">{{ date('d-m-Y', strtotime($lastFiveBill['pay_date'])) }} - {{ $lastFiveBill['paid'] }}৳ via  
                                @if ($lastFiveBill['col_rec_by'] == 'Bkash Payment') bKash @elseif ($lastFiveBill['col_rec_by'] == 'Nagad Payment') Nagad  @elseif ($lastFiveBill['col_rec_by'] == 'SSLCommarze') SSLCommarze @endif

                                </p>
                            </div>
                            <div class="activity-amount">
                            {{ $lastFiveBill['paid'] }}৳
                            </div>
                        </div>
                        @endforeach    
                    </div>
                </div>

                <div class="special-offers" id="show_offers">
                    <div class="container">
                        <div class="section-header">
                            <h2>Your Offers</h2>
                        </div>
                <div class="offer-grid">
                    <h2>No Offers available now. Thank you for continuing with DFN.</h2>
                </div>
                        {{-- <div class="offer-grid">
                            <div class="offer-card highlight">
                                <h3>Pro Internet</h3>
                                <div class="price">
                                    <span class="original">৳1500/mo</span>
                                    <span class="discounted">৳1400/mo</span>
                                </div>
                                <ul class="features">
                                    <li>100 Mbps speed</li>
                                    <li>Unlimited data</li>
                                    <li>Free router included</li>
                                </ul>
                                <a href="#" class="btn btn-sm btn-success">Get This Deal</a>
                            </div>
                
                            <div class="offer-card highlight">
                                <h3>First 3 Months</h3>
                                <div class="price">
                                    <span class="discounted">50% OFF</span>
                                </div>
                                <ul class="features">
                                    <li>Applies to any annual plan</li>
                                    <li>No hidden fees</li>
                                    <li>Same great service</li>
                                </ul>
                                <a href="#" class="btn btn-sm btn-primary">Claim Discount</a>
                            </div>
                        </div> --}}
                    </div>
                </div>
        </div>
    </div>
</section>

<!-- Payment Popup -->
<div id="paymentPopup" class="payment-modal">
    <div class="modal-header">
        <h5>Payment Processing</h5>
        <button onclick="closePaymentPopup()" class="close-btn">✖</button>
    </div>
    <iframe id="paymentIframe" src="about:blank"></iframe>
</div>

<!-- Nagad Payment Popup -->
<div id="NagadPopup" class="payment-modal">
    <div class="modal-header">
        <h5>Payment Processing</h5>
        <button onclick="closeNagadPopup()" class="close-btn">✖</button>
    </div>
    <iframe id="nagadIframe" src="about:blank"></iframe>
</div>

<!-- SSL Payment Popup -->
<div id="sslPopup" class="payment-modal">
    <div class="modal-header">
        <h5>Payment Processing</h5>
        <button onclick="closesslPopup()" class="close-btn">✖</button>
    </div>
    <iframe id="sslIframe" src="about:blank"></iframe>
</div>
<!-- Email OTP Modal -->
<div class="email-modal-overlay" id="emailModalOverlay">
    <div class="email-modal">
        <div class="modal-header">
            <h5>Email Verification</h5>
            <button class="close-modal">&times;</button>
        </div>

        <div class="modal-body">
            <p class="text-muted small">
                Verify: <b>{{ $userData['data']['0']['email'] ?? '' }}</b>
            </p>

            <!-- Send OTP Section -->
            <div id="sendOtpSection">
                <button class="btn btn-sm btn-success w-100"
                        id="sendOtpBtn"
                        data-client="{{ $userData['data']['0']['id'] ?? '' }}"
                        data-email="{{ $userData['data']['0']['email'] ?? '' }}"
                        data-com="{{ $userData['data']['0']['com_id'] ?? '' }}">
                    Send OTP
                </button>
            </div>

            <!-- Verify OTP Section (Hidden First) -->
            <div id="verifyOtpSection" style="display:none;">
                <div class="form-group mt-3">
                    <input type="text"
                           id="otpInput"
                           class="form-control form-control-sm"
                           placeholder="Enter OTP">
                </div>
                <input type="hidden" id="clientInput" value="{{ $userData['data']['0']['id'] }}">
                <button class="btn btn-sm btn-primary w-100 mt-2"
                        id="verifyOtpBtn">
                    Verify OTP
                </button>
            </div>

            <div id="otpMessage" class="mt-2 small text-center"></div>
        </div>
    </div>
</div>



@endsection

@section('scripts')
<!-- Include Chart.js -->
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

<script>
    $(document).ready(function() {
        // Initialize chart
        let ctx = document.getElementById('wifiUsageChart').getContext('2d');
        let wifiUsageChart = new Chart(ctx, {
            type: 'line',
            data: {
                labels: [], // Time labels
                datasets: [
                    {
                        label: 'Download Speed (Mbps)',
                        borderColor: '#4e73df',
                        backgroundColor: 'rgba(78, 115, 223, 0.05)',
                        borderWidth: 2,
                        pointRadius: 3,
                        pointBackgroundColor: '#4e73df',
                        pointBorderColor: '#fff',
                        pointHoverRadius: 5,
                        pointHoverBackgroundColor: '#4e73df',
                        pointHoverBorderColor: '#fff',
                        pointHitRadius: 10,
                        pointBorderWidth: 2,
                        tension: 0.3,
                        data: []
                    },
                    {
                        label: 'Upload Speed (Mbps)',
                        borderColor: '#1cc88a',
                        backgroundColor: 'rgba(28, 200, 138, 0.05)',
                        borderWidth: 2,
                        pointRadius: 3,
                        pointBackgroundColor: '#1cc88a',
                        pointBorderColor: '#fff',
                        pointHoverRadius: 5,
                        pointHoverBackgroundColor: '#1cc88a',
                        pointHoverBorderColor: '#fff',
                        pointHitRadius: 10,
                        pointBorderWidth: 2,
                        tension: 0.3,
                        data: []
                    }
                ]
            },
            options: {
                maintainAspectRatio: false,
                layout: {
                    padding: {
                        left: 10,
                        right: 25,
                        top: 25,
                        bottom: 0
                    }
                },
                scales: {
                    x: {
                        grid: {
                            display: false,
                            drawBorder: false
                        },
                        ticks: {
                            maxTicksLimit: 7
                        }
                    },
                    y: {
                        beginAtZero: true,
                        grid: {
                            color: "rgb(234, 236, 244)",
                            zeroLineColor: "rgb(234, 236, 244)",
                            drawBorder: false,
                            borderDash: [2],
                            zeroLineBorderDash: [2]
                        },
                        ticks: {
                            padding: 10,
                            callback: function(value) {
                                return value + ' Mbps';
                            } 
                        }
                    }
                },
                plugins: {
                    legend: {
                        display: false
                    },
                    tooltip: {
                        backgroundColor: "rgb(255,255,255)",
                        bodyColor: "#858796",
                        titleMarginBottom: 10,
                        titleColor: '#6e707e',
                        titleFontSize: 14,
                        borderColor: '#dddfeb',
                        borderWidth: 1,
                        xPadding: 15,
                        yPadding: 15,
                        displayColors: false,
                        intersect: false,
                        mode: 'index',
                        caretPadding: 10,
                        callbacks: {
                            label: function(context) {
                                var label = context.dataset.label || '';
                                if (label) {
                                    label += ': ';
                                }
                                if (context.parsed.y !== null) {
                                    label += context.parsed.y + ' Mbps';
                                }
                                return label;
                            }
                        }
                    }
                }
            }
        });

        function fetchTrafficData() {
            $.ajax({
                url: "{{ route('get_traffic_data') }}",
                type: "GET",
                dataType: "json",
                success: function(response) {
                    if (response && response.data) {
                        const downloadSpeed = parseFloat(response.data.down);
                        const uploadSpeed = parseFloat(response.data.up);

                        $("#downloadSpeeds").text(downloadSpeed.toFixed(2));
                        $("#uploadSpeeds").text(uploadSpeed.toFixed(2));

                        let now = new Date().toLocaleTimeString();

                        if (wifiUsageChart.data.labels.length > 20) {
                            wifiUsageChart.data.labels.shift();
                            wifiUsageChart.data.datasets[0].data.shift();
                            wifiUsageChart.data.datasets[1].data.shift();
                        }

                        wifiUsageChart.data.labels.push(now);
                        wifiUsageChart.data.datasets[0].data.push(downloadSpeed);
                        wifiUsageChart.data.datasets[1].data.push(uploadSpeed);
                        wifiUsageChart.update();
                    } else {
                        console.error("Invalid response:", response);
                    }
                },
                error: function(xhr, status, error) {
                    console.error("AJAX Error:", status, error);
                }
            });
        }

        setInterval(fetchTrafficData, 2000);
        fetchTrafficData();
    });
</script>

<script>
window.showPaymentPopup = function(form) {
    const formDatax = new FormData(form);
    const paramsx = new URLSearchParams(formDatax);
    document.getElementById('paymentPopup').style.display = 'block';

    var iframex = document.getElementById('paymentIframe');
    iframex.src = `https://erp.dfnbd.net/API/bkash_pay?${paramsx}`;
};

window.closePaymentPopup = function() {
    document.getElementById('paymentPopup').style.display = 'none';
    document.getElementById('paymentIframe').src = 'about:blank'; 
};

window.addEventListener("message", function(event) {
    if (event.origin !== "https://erp.dfnbd.net") return; 

    console.log("Received message from iframe:", event.data);

    if (event.data === "DFNSuccessDFN") {
        alert("Payment Successful!");
        closePaymentPopup();
        location.reload();
    } else if (event.data === "DFNErrorDFN") {
        alert("Payment Failed!");
        closePaymentPopup();
    }
});
</script>

<script>
window.showNagadPopup = function(form) {
    const formData = new FormData(form);
    const params = new URLSearchParams(formData);
    document.getElementById('NagadPopup').style.display = 'block';

    var iframe = document.getElementById('nagadIframe');
    iframe.src = `https://erp.dfnbd.net/API/nagad_payment?${params}`;
};

window.closeNagadPopup = function() {
    document.getElementById('NagadPopup').style.display = 'none';
    document.getElementById('nagadIframe').src = 'about:blank';
};

window.showsslPopup = function(form) {
    const formData = new FormData(form);
    const params = new URLSearchParams(formData);
    document.getElementById('sslPopup').style.display = 'block';

    var iframe = document.getElementById('sslIframe');
    iframe.src = `https://erp.dfnbd.net/API/ssl_pay?${params}`;
};

window.closesslPopup = function() {
    document.getElementById('sslPopup').style.display = 'none';
    document.getElementById('sslIframe').src = 'about:blank';
};
</script>

<script>
    function showPackageDetails() {
        const selected = document.querySelector('#packageSelect').selectedOptions[0];
        const newPrice = parseFloat(selected.dataset.price);
        const newName = selected.dataset.name;
    
        document.getElementById('detailName').innerText = newName;
        document.getElementById('detailPrice').innerText = newPrice + ' ৳';
    
        const oldPrice = parseFloat(document.getElementById('old_price').value);
        const oldExpireDate = new Date(document.getElementById('old_expire_date').value);
        const today = new Date();
        const msPerDay = 1000 * 60 * 60 * 24;
    
        // Calculate days remaining on the old package
        let daysLeft = Math.ceil((oldExpireDate - today) / msPerDay);
        if (daysLeft < 0) daysLeft = 0;
    
        // Calculate old per-day cost and remaining value
        const oldPerDay = oldPrice / 30; // assuming 30-day month
        const remainingValue = oldPerDay * daysLeft;
    
        // Calculate new per-day cost and new duration
        const newPerDay = newPrice / 30; // also 30-day month
        const newDays = Math.floor(remainingValue / newPerDay);
    
        // Set new expiration date
        const newExpireDate = new Date();
        newExpireDate.setDate(today.getDate() + newDays);
    
        const formattedDate = newExpireDate.toISOString().split('T')[0];
        const formattedDisplayDate = `${String(newExpireDate.getDate()).padStart(2, '0')}-${String(newExpireDate.getMonth() + 1).padStart(2, '0')}-${newExpireDate.getFullYear()}`;
    
        // Set values to form
        document.getElementById('new_expire_date').value = formattedDate;
        document.getElementById('new_expire_date1').innerText = formattedDisplayDate;
        document.getElementById('new_price').value = newPrice;
        document.getElementById('new_package1').value = selected.value;
    }
    </script>
<script>
document.addEventListener("DOMContentLoaded", function () {
    const termsCheckbox = document.getElementById("terms");
    const paymentButtons = document.querySelectorAll(".payment-options .payment-btn");
    const paymentOptions = document.querySelector(".payment-options");
    const termsLabel = document.querySelector(".terms-label");

    // Enable/disable payment buttons
    function togglePaymentButtons() {
        const isChecked = termsCheckbox.checked;
        paymentButtons.forEach(button => {
            button.disabled = !isChecked;
            button.classList.toggle("disabled", !isChecked);
        });

        // Remove red circle if checkbox is now checked
        if (isChecked) {
            termsCheckbox.classList.remove("checkbox-error");
        }
    }

    // Highlight checkbox and show red circle
    function highlightCheckbox() {
        if (!termsCheckbox.checked) {
            termsLabel.classList.add("highlight-label");
            termsCheckbox.classList.add("checkbox-error");
            setTimeout(() => {
                termsLabel.classList.remove("highlight-label");
            }, 1500);
        }
    }

    // Initial toggle
    togglePaymentButtons();

    // Listen for checkbox change
    termsCheckbox.addEventListener("change", togglePaymentButtons);

    // If payment area is clicked without checking the box, highlight it
    paymentOptions.addEventListener("click", highlightCheckbox);
});
</script>
<script>
    document.addEventListener('DOMContentLoaded', function () {
        @if(Session::get('show_payment'))
            const target = document.getElementById('show_payment');
            if (target) {
                target.scrollIntoView({ behavior: 'smooth' });
            }
        @endif
    });
</script>
<script>
    document.addEventListener('DOMContentLoaded', function () {
        @if(Session::get('show_offers'))
            const target = document.getElementById('show_offers');
            if (target) {
                target.scrollIntoView({ behavior: 'smooth' });
            }
        @endif
    });
</script>

<script>
  // Modal functionality
  const modal = document.getElementById("usageHistoryModal");
  const btn = document.getElementById("usageHistoryBtn");
  const span = document.getElementsByClassName("close")[0];
  const closeBtn = document.querySelector(".close-btn");

  btn.onclick = function(e) {
    e.preventDefault();
    modal.style.display = "block";
    document.body.style.overflow = "hidden"; // Prevent scrolling
  }

  span.onclick = function() {
    modal.style.display = "none";
    document.body.style.overflow = "auto";
  }

  closeBtn.onclick = function() {
    modal.style.display = "none";
    document.body.style.overflow = "auto";
  }

  window.onclick = function(event) {
    if (event.target == modal) {
      modal.style.display = "none";
      document.body.style.overflow = "auto";
    }
  }
</script>
<script>
document.addEventListener("DOMContentLoaded", function () {

    const modal = document.getElementById("emailModalOverlay");
    const mailopenBtn = document.getElementById("openEmailOtpModal");
    const mailcloseBtn = document.querySelector(".close-modal");

    const sendOtpBtn = document.getElementById("sendOtpBtn");
    const verifyOtpBtn = document.getElementById("verifyOtpBtn");

    const sendSection = document.getElementById("sendOtpSection");
    const verifySection = document.getElementById("verifyOtpSection");
    const messageBox = document.getElementById("otpMessage");

    mailopenBtn.onclick = () => modal.style.display = "flex";
    mailcloseBtn.onclick = () => modal.style.display = "none";

    // SEND OTP AJAX
    sendOtpBtn.onclick = function () {

        messageBox.innerHTML = "Sending OTP...";

        fetch("{{ route('user.send_mail_otp') }}", {
            method: "POST",
            headers: {
                "Content-Type": "application/json",
                "X-CSRF-TOKEN": "{{ csrf_token() }}"
            },
            body: JSON.stringify({
                client_id: this.dataset.client,
                email: this.dataset.email,
                com_id: this.dataset.com
            })
        })
        .then(res => res.json())
        .then(data => {
            if (data.status === true) {
                messageBox.innerHTML = "<span class='text-success'>OTP Sent Successfully</span>";
                sendSection.style.display = "none";
                verifySection.style.display = "block";
            } else {
                messageBox.innerHTML = "<span class='text-danger'>Failed to send OTP</span>";
            }
        });
    };

    // VERIFY OTP AJAX
    verifyOtpBtn.onclick = function () {

        let otp = document.getElementById("otpInput").value;
        let client_id = document.getElementById("clientInput").value;

        fetch("{{ route('user.verify_mail_otp') }}", {
            method: "POST",
            headers: {
                "Content-Type": "application/json",
                "X-CSRF-TOKEN": "{{ csrf_token() }}"
            },
            body: JSON.stringify({
                otp: otp,
                client_id: client_id
            })
        })
        .then(res => res.json())
        .then(data => {
            if (data.status === true) {
                messageBox.innerHTML = "<span class='text-success'>Email Verified </span>";
                setTimeout(() => location.reload(), 1500);
            } else {
                messageBox.innerHTML = "<span class='text-danger'>Invalid OTP</span>";
            }
        });
    };

});
</script>


@endsection