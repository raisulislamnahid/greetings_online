@extends('layouts.web.master')
@section('title' , 'Your wifi Info')
@section('content')

<section class="page-header">
    <div class="page-header__bg"></div>
    <div class="page-header__layer"></div>
    <!-- /.page-header__bg -->
    <div class="container">
        <h2 class="page-header__title bw-split-in-left">Self Care </h2><!-- /.page-title -->
        <ul class="ienet-breadcrumb list-unstyled">
            <li><a href="{{ url('/') }}">Home</a></li>
            <li><span>My Internet</span></li>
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
                    <img src="{{ asset('assets/images/user/' . Auth::user()->picture) }}" alt="Profile Picture" class="user-avatar" >
                    @elseif (!empty(Auth::user()->name))
                        {!! Avatar::create(Auth::user()->name)->setDimension(60, 60)->setFontSize(16)->toSvg() !!}
                    @elseif (!empty(Auth::user()->phone))  
                        {!! Avatar::create(Auth::user()->phone)->setDimension(60, 60)->setFontSize(16)->toSvg() !!}
                    @endif
                    <div class="user-info">
                        <h4 class="mb-0">{{ Auth::user()->name ?? ' Name' }}</h4>
                        @if (Auth::user()->profileCompleteness() < 50)
                            <div class="progress mt-2" style="height: 10px;">
                                <div class="progress-bar bg-success" role="progressbar" style="width: {{ Auth::user()->profileCompleteness() }}%;" aria-valuenow="{{ Auth::user()->profileCompleteness() }}" aria-valuemin="0" aria-valuemax="100"></div>
                            </div>
                            <a href="{{ route('user.profile') }}"><small class="text-muted">Complete Profile: {{ Auth::user()->profileCompleteness() }}%</small></a>
                        @endif
                        <p class="text-muted mb-0">Member</p>
                </div>
            </div>

                <!-- Dashboard Cards -->
                <div class="row dashboard-cards">
                    <div class="col-md-6 col-lg-6">
                        <div class="dashboard-card">
                            <div class="card-icon">
                                <i class="fas fa-wifi"></i>
                            </div>
                            <h3>Current Plan</h3>
                            <div class="plan-details">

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
                                
                                $packageData =   json_decode($serviceResponse, true);
                                //$packageName = $packageData['data']['srvname'];

                                @endphp

                                <h4 class="text-primary">{{ explode(' ', $packageData['data'][0]['descr'] ?? 'Default Value')[0] . ' Mbps' }} </h4>
                                <p class="text-muted">Activation: {{ date('d F Y', strtotime($userData['data'][0]['active_date'])) }}</p>
                            </div>
                        </div>
                    </div>

                    {{-- <div class="col-md-6 col-lg-3">
                        <div class="dashboard-card">
                            <div class="card-icon">
                                <i class="fas fa-chart-line"></i>
                            </div>
                            <h3>Data Usage</h3>
                            <div class="usage-progress">
                                <h4 class="text-primary">450GB/500GB</h4>
                                <div class="progress mt-2">
                                    <div class="progress-bar" role="progressbar" style="width: 75%" 
                                        aria-valuenow="75" aria-valuemin="0" aria-valuemax="100"></div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="col-md-6 col-lg-3">
                        <div class="dashboard-card">
                            <div class="card-icon">
                                <i class="fas fa-tv"></i>
                            </div>
                            <h3>Active Services</h3>
                            <div class="services-count">
                                <h4 class="text-primary">3 Services</h4>
                                <p class="text-muted">Internet + TV + Phone</p>
                            </div>
                        </div>
                    </div> --}}
                    @php

                        $expirationDate = \Carbon\Carbon::parse($userData['data'][0]['expiration']);
                        $now = \Carbon\Carbon::now();
                        
                        if ($expirationDate->isPast()) {
                            $countdownText = 'Expired';
                            $color = 'red';
                        } else {
                            $diffDays = $now->diffInDays($expirationDate);
                            $diffHours = $now->diffInHours($expirationDate) % 24;
                            $countdownText = "$diffDays days, $diffHours hours .";
                            $color = 'green';
                        }
                    @endphp  
                    <div class="col-md-6 col-lg-6">
                        <div class="dashboard-card">
                            <div class="card-icon">
                                <i class="fas fa-file-invoice-dollar"></i>
                            </div>
                            <h3>Current Bill</h3>
                            <div class="bill-amount">
                                <h4 class="text-primary">{{ $userData['data'][0]['monthly_fee'] }} taka</h4>
                                <p class="text-muted">Expire : {{ $countdownText }}</p>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="dashboard-card mt-4 mb-4" >
                    <h3>Pay Bill</h3>

                    <div class="payment-methods">

                        <div class="payment-method">
                            <form id="bkashForm" action="#" method="get" onsubmit="event.preventDefault(); showPaymentPopup(this);">
                                <input type="hidden" value="{{ Session::get('client_id') }}" name="client_id">
                                <input type="hidden" value="1" name="flag">
                                <label for="bkash" class="payment-label">
                                    <img src="{{ asset('assets/images/Bkash-Logo.png') }}" alt="bKash" class="payment-logo">
                                    <button type="submit" class="btn" style="color: #D51469">bKash</button>
                                </label>
                            </form>
                        </div>

                        <div class="payment-method">
                            <form id="nagadForm" action="#" method="get" onsubmit="event.preventDefault(); showNagadPopup(this);">
                                <input type="hidden" value="{{ Session::get('client_id') }}" name="client_id">
                                <input type="hidden" value="1" name="flag">
                                <input type="radio" id="nagad" name="payment-method" value="nagad" >
                                <label for="nagad" class="payment-label">
                                    <img src="{{ asset('assets/images/Nagad-Logo.wine.png') }}" alt="Nagad" class="payment-logo">
                                    <button type="submit" class="btn" style="color: #d58114">Nagad</button>
                                </label>
                                
                            </form>
                        </div>

                        <div class="payment-method">
                            <form id="sslForm" action="#" method="get" onsubmit="event.preventDefault(); showsslPopup(this);">
                                <input type="hidden" value="{{ Session::get('client_id') }}" name="client_id">
                                <input type="hidden" value="1" name="flag">
                                <input type="radio" id="sslcommerz" name="payment-method" value="sslcommerz" >
                                <label for="sslcommerz" class="payment-label">
                                    <img src="{{ asset('assets/images/ssllogo.png') }}" alt="SSLCommerz" class="payment-logo">
                                    <button type="submit" class="btn" style="color: #2114d5"><span class="payment-name">SSLCommerz</span></button>
                                </label>
                            
                            </form>
                        </div>

                        
                    </div>
                        
                </div>
                <!-- Service Usage Section -->
                <div class="dashboard-card service-usage">
                    <h3>Internet current Usage</h3>
                    <div class="row">
                        <div class="col-md-8">
                            <canvas id="wifiUsageChart" style="height: 100px; width:65%;" ></canvas>
                        </div>
                        <div class="col-md-4">
                            <div class="usage-details">
                                <div class="usage-item">
                                    <h5>Download Usage</h5>
                                    <p id="downloadSpeeds">0 Mbps</p>
                                </div>
                                <div class="usage-item">
                                    <h5>Upload Usage</h5>
                                    <p id="uploadSpeeds">0 Mbps</p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

            </div>
        </div>
    </div>
</section>

<!-- Payment Popup -->
<div id="paymentPopup" style="display: none; position: fixed; top: 10%; left: 50%; transform: translateX(-50%); width: 60%; height: 80vh; background: white; border: 2px solid #ddd; box-shadow: 0px 4px 10px rgba(0,0,0,0.2); z-index: 1000;">
    <div style="display: flex; justify-content: space-between; padding: 10px; background: #f5f5f5; border-bottom: 1px solid #ddd;">
        <h5>Payment Processing</h5>
        <button onclick="closePaymentPopup()" style="border: none; background: none; font-size: 18px; cursor: pointer;">✖</button>
    </div>
    <iframe id="paymentIframe" src="about:blank" style="width: 100%; height: 90%; border: none;"></iframe>
</div>



<!-- Nagad Payment Popup -->
<div id="NagadPopup" style="display: none; position: fixed; top: 10%; left: 50%; transform: translateX(-50%); width: 60%; height: 80vh; background: white; border: 2px solid #ddd; box-shadow: 0px 4px 10px rgba(0,0,0,0.2); z-index: 1000;">
    <div style="display: flex; justify-content: space-between; padding: 10px; background: #f5f5f5; border-bottom: 1px solid #ddd;">
        <h5>Payment Processing</h5>
        <button onclick="closeNagadPopup()" style="border: none; background: none; font-size: 18px; cursor: pointer;">✖</button>
    </div>
    <iframe id="nagadIframe" src="about:blank" style="width: 100%; height: 90%; border: none;"></iframe>
</div>
<!-- ssl Payment Popup -->
<div id="sslPopup" style="display: none; position: fixed; top: 10%; left: 50%; transform: translateX(-50%); width: 60%; height: 80vh; background: white; border: 2px solid #ddd; box-shadow: 0px 4px 10px rgba(0,0,0,0.2); z-index: 1000;">
    <div style="display: flex; justify-content: space-between; padding: 10px; background: #f5f5f5; border-bottom: 1px solid #ddd;">
        <h5>Payment Processing</h5>
        <button onclick="closesslPopup()" style="border: none; background: none; font-size: 18px; cursor: pointer;">✖</button>
    </div>
    <iframe id="sslIframe" src="about:blank" style="width: 100%; height: 90%; border: none;"></iframe>
</div>

@endsection

@section('scripts')
<!-- Include Chart.js -->
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

<script>
    $(document).ready(function() {
        let ctx = document.getElementById('wifiUsageChart').getContext('2d');
        let wifiUsageChart = new Chart(ctx, {
            type: 'line',
            data: {
                labels: [], // Time labels
                datasets: [
                    {
                        label: 'Download Speed (Mbps)',
                        borderColor: 'blue',
                        backgroundColor: 'rgba(0, 0, 255, 0.2)',
                        data: []
                    },
                    {
                        label: 'Upload Speed (Mbps)',
                        borderColor: 'green',
                        backgroundColor: 'rgba(0, 255, 0, 0.2)',
                        data: []
                    }
                ]
            },
            options: {
                responsive: true,
                scales: {
                    y: {
                        beginAtZero: true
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

                        $("#downloadSpeeds").text(downloadSpeed.toFixed(2) + " Mbps");
                        $("#uploadSpeeds").text(uploadSpeed.toFixed(2) + " Mbps");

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
    } else if (event.data === "DFNErrorDFN") {
        alert("Payment Failed!");
        closePaymentPopup();
    }
});
</script>




<script>
    // Ensure the function is defined in the global scope
    window.showNagadPopup = function(form) {
      const formData = new FormData(form);
      const params = new URLSearchParams(formData);
      document.getElementById('NagadPopup').style.display = 'block';
  
      var iframe = document.getElementById('nagadIframe');
      iframe.src = `https://erp.dfnbd.net/API/nagad_payment?${params}`;
  
      // Add event listener to iframe to monitor the src
      iframe.onload = function() {
          const iframeSrc = iframe.contentWindow.location.href;
          if (iframeSrc.includes('https://erp.dfnbd.net/API/bkash_pay_success') || iframeSrc.includes('https://erp.dfnbd.net/API/bkash_pay_error')) {
              closeNagadPopup();
          }
      };
    }
  
    window.closeNagadPopup = function() {
      document.getElementById('NagadPopup').style.display = 'none';
      document.getElementById('nagadIframe').src = 'about:blank';
    }
  
    function checkIframeContent() {
      var iframeDocument = document.getElementById('nagadIframe').contentDocument;
      if (iframeDocument) {
          var bodyContent = iframeDocument.body.textContent;
          console.log(bodyContent);
          // Check if the content contains "Error"
          if (bodyContent.includes("DFNErrorDFN")) {
              console.log(bodyContent);
              alert("Payment Failed");
              clearInterval(checkInterval); // Stop checking
          }
          else if (bodyContent.includes("DFNSuccessDFN")) {
              console.log(bodyContent);
              alert("Payment Success");
              clearInterval(checkInterval); // Stop checking
          }
      }
    }
  
    var checkInterval = setInterval(checkIframeContent, 1000);
  </script>
<script>
    // Ensure the function is defined in the global scope
    window.showsslPopup = function(form) {
      const formData = new FormData(form);
      const params = new URLSearchParams(formData);
      document.getElementById('sslPopup').style.display = 'block';
  
      var iframe = document.getElementById('sslIframe');
      iframe.src = `https://erp.dfnbd.net/API/ssl_pay?${params}`;
  
      // Add event listener to iframe to monitor the src
      iframe.onload = function() {
          const iframeSrc = iframe.contentWindow.location.href;
          if (iframeSrc.includes('https://erp.dfnbd.net/API/bkash_pay_success') || iframeSrc.includes('https://erp.dfnbd.net/API/bkash_pay_error')) {
              closesslPopup();
          }
      };
    }
  
    window.closesslPopup = function() {
      document.getElementById('sslPopup').style.display = 'none';
      document.getElementById('sslIframe').src = 'about:blank';
    }
  
    function checkIframeContent() {
      var iframeDocument = document.getElementById('sslIframe').contentDocument;
      if (iframeDocument) {
          var bodyContent = iframeDocument.body.textContent;
          console.log(bodyContent);
          // Check if the content contains "Error"
          if (bodyContent.includes("DFNErrorDFN")) {
              console.log(bodyContent);
              alert("Payment Failed");
              clearInterval(checkInterval); // Stop checking
          }
          else if (bodyContent.includes("DFNSuccessDFN")) {
              console.log(bodyContent);
              alert("Payment Success");
              clearInterval(checkInterval); // Stop checking
          }
      }
    }
  
    var checkInterval = setInterval(checkIframeContent, 1000);
  </script>


@endsection