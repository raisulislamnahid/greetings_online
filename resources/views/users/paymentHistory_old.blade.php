
@extends('layouts.web.master')
@section('title', 'Payment History')
@section('content')
<section class="page-header">
    <div class="page-header__bg"></div>
    <div class="page-header__layer"></div>
    <!-- /.page-header__bg -->
    <div class="container">
        <h2 class="page-header__title bw-split-in-left">Self Care</h2><!-- /.page-title -->
        <ul class="ienet-breadcrumb list-unstyled">
            <li><a href="{{ url('/') }}">Home</a></li>
            <li><span>Payment History</span></li>
        </ul><!-- /.thm-breadcrumb list-unstyled -->
    </div><!-- /.container -->
</section><!-- /.page-header -->

<section class="user-dashboard">
    <button class="toggle-sidebar-btn" id="toggleSidebar">Menu ☰</button>
    <div class="container pt-5">
        <div class="news-area">
            <div class="row">
                @include('users.layouts.sidenav')
                <div class="col-md-9">
                    <div class="user-profile-header">
                        @if (!empty(Auth::user()->picture))
                            <img src="{{ asset('assets/images/user/' . Auth::user()->picture) }}" alt="Profile Picture" class="user-avatar">
                        @elseif (!empty(Auth::user()->name))
                            {!! Avatar::create(Auth::user()->name)->setDimension(60, 60)->setFontSize(16)->toSvg() !!}
                        @elseif (!empty(Auth::user()->phone))
                            {!! Avatar::create(Auth::user()->phone)->setDimension(60, 60)->setFontSize(16)->toSvg() !!}
                        @endif
                        <div class="user-info">
                            <h4 class="mb-0">{{ Auth::user()->name ?? 'Name' }}</h4>
                            @if (Auth::user()->profileCompleteness() < 50)
                                <div class="progress mt-2" style="height: 10px;">
                                    <div class="progress-bar bg-success" role="progressbar" style="width: {{ Auth::user()->profileCompleteness() }}%;" aria-valuenow="{{ Auth::user()->profileCompleteness() }}" aria-valuemin="0" aria-valuemax="100"></div>
                                </div>
                                <a href="{{ route('user.profile') }}"><small class="text-muted">Complete Profile: {{ Auth::user()->profileCompleteness() }}%</small></a>
                            @endif
                            <p class="text-muted mb-0">You are using - {{ Session::get('user_name') }}</p>
                        </div>
                    </div>
                    <div class="dashboard-card mt-4 mb-4">
                        <h3>Pay Bill</h3>
                        <div class="row">
                            <div class="col-md-12">
                                <div class="payment-methods">
                                    <div class="payment-method">
                                        <form id="bkashForm" action="#" method="get"  >
                                            <input type="hidden" value="{{ Session::get('client_id') }}" name="client_id">
                                            <input type="hidden" value="1" name="flag">
                                            <label for="bkash" class="payment-label" >
                                                <img src="{{ asset('assets/images/Bkash-Logo.png') }}" alt="bKash" class="payment-logo">
                                                <span class="payment-name">bKash</span>
                                            </label>
                                        </form>
                                    </div>
                                    <div class="payment-method">
                                        <input type="radio" id="nagad" name="payment-method" value="nagad" >
                                        <label for="nagad" class="payment-label">
                                            <img src="{{ asset('assets/images/Nagad-Logo.wine.png') }}" alt="Nagad" class="payment-logo">
                                            <span class="payment-name">Nagad</span>
                                        </label>
                                    </div>
                                    <div class="payment-method">
                                        <input type="radio" id="sslcommerz" name="payment-method" value="sslcommerz" >
                                        <label for="sslcommerz" class="payment-label">
                                            <img src="{{ asset('assets/images/ssllogo.png') }}" alt="SSLCommerz" class="payment-logo">
                                            <span class="payment-name">SSLCommerz</span>
                                        </label>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <!-- Payment History Section -->
                    <div class="dashboard-card">
                        <h3>Payment History</h3>
                        <div class="d-flex justify-content-between align-items-center mb-3">
                            <p class="text-muted mb-0">Payment history for: <strong id="total-records">{{ Session::get('user_name') }}</strong></p>
                        </div>
                        <div class="blog-posts">
                            <div class="table-responsive">
                                <table class="table" id="payment-history-table">
                                    <thead>
                                        <tr>
                                          <th scope="col">#</th>
                                          <th scope="col">Method</th>
                                          <th scope="col">Transaction ID</th>
                                          <th scope="col">Receipt No</th>
                                          <th scope="col">Paid Amount</th>
                                          <th scope="col">Pay Date</th>               
                                          <th scope="col">Expire Date</th>
                                          <th scope="col">Invoice</th>
                                        </tr>
                                      </thead>
                                      <tbody>
                                        @php 
                                            $i = 1;
                                        @endphp
                                        @foreach ($paginatedBills as $bill)
                                            <tr>
                                                <th scope="row">{{ $i++ }}</th>
                                                <td>
                                                    @if ($bill['col_rec_by'] == 'Bkash Payment')
                                                        <img src="{{ asset('assets/images/Bkash-Logo.png') }}" alt="Bkash Payment" style="width: 40px;">
                                                    @elseif ($bill['col_rec_by'] == 'Nagad Payment')
                                                        <img src="{{ asset('assets/images/Nagad-Logo.wine.png') }}" alt="Nagad Payment" style="width: 40px;">
                                                    @elseif ($bill['col_rec_by'] == 'SSLCommarze')
                                                        <img src="{{ asset('assets/images/ssllogo.png') }}" alt="SSLCommarze" style="width: 40px;">
                                                        
                                                    @endif
                                                </td>
                                                <td>{{ $bill['txnno'] }}</td>
                                                <td>{{ $bill['receipt'] }}</td>
                                                <td>{{ $bill['paid'] }}</td>
                                                <td>{{ $bill['pay_date'] }}</td>
                                                <td>{{ $bill['expiration'] }}</td>
                                                <td>
                                                    <a class="btn btn-primary" >Print</a>
                                                </td>

                                            </tr>
                                            
                                        @endforeach
                                      </tbody>
                                </table>
                            </div>
    
                            <div class="pagination-wrapper" style="padding-top: 20px;" id="pagination-links">
                                <!-- Pagination links will be populated here by AJAX -->
                                {{ $paginatedBills->links() }}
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
@endsection

@section('scripts')
{{-- <script>
    $(document).ready(function() {
        function fetchPaymentHistory(page = 1) {
            $.ajax({
                url: '{{ route("payment.history.data") }}',
                type: 'GET',
                data: { page: page },
                success: function(response) {
                    // Clear existing table rows
                    $('#payment-history-table tbody').empty();

                    // Populate table rows with new data
                    response.billData.forEach(function(bill, index) {
                        $('#payment-history-table tbody').append(
                            '<tr>' +
                                '<th scope="row">' + (index + 1) + '</th>' +
                                '<td>' + bill.txnno + '</td>' +
                                '<td>' + bill.receipt + '</td>' +
                                '<td>' + bill.paid + '</td>' +
                                '<td>' + bill.pay_date + '</td>' +
                                '<td>' + bill.expiration + '</td>' +
                            '</tr>'
                        );
                    });

                    // Update pagination links
                    $('#pagination-links').html(response.pagination);
                },
                error: function(xhr) {
                    console.error('Error fetching payment history:', xhr.responseText);
                }
            });
        }

        // Initial load
        fetchPaymentHistory();

        // Handle pagination clicks
        $(document).on('click', '.pagination a', function(event) {
            event.preventDefault();
            var page = $(this).attr('href').split('page=')[1];
            fetchPaymentHistory(page);
        });
    });
</script> --}}

<script>
    var iframe = document.getElementById('paymentIframe');
    function showPaymentPopup(form) {
          const formData = new FormData(form);
          const params = new URLSearchParams(formData);
          document.getElementById('paymentPopup').style.display = 'block';
  
          iframe.src = `https://erp.dfnbd.net/API/bkash_pay?${params}`;
  
          // Add event listener to iframe to monitor the src
          iframe.onload = function() {
              const iframeSrc = iframe.contentWindow.location.href;
              if (iframeSrc.includes('https://erp.dfnbd.net/API/bkash_pay_success') || iframeSrc.includes('https://erp.dfnbd.net/API/bkash_pay_error')) {
                  closePaymentPopup();
              }
          };
      }
  
      function closePaymentPopup() {
          document.getElementById('paymentPopup').style.display = 'none';
          document.getElementById('paymentIframe').src = 'about:blank';
      }
      function checkIframeContent() {
  
                  var iframeDocument = $('paymentIframe').contents().find("body");
                  //var bodyContent = $(iframeDocument.body).text(); // Get text content
                  console.log(iframeDocument);
                  // Check if the content contains "Error"
                  // if (bodyContent.includes("DFNErrorDFN")) {
                  //     console.log(bodyContent);
                  //     // Close the dialog
                  //     //$('#dialog').dialog("close");
                  //     alert("Payment Failed");
                  //     clearInterval(checkInterval); // Stop checking
                  // }
                  // else if (bodyContent.includes("DFNSuccessDFN")) {
                  //     console.log(bodyContent);
                  //     // Close the dialog
                  //     //$('#dialog').dialog("close");
                  //     alert("Payment Success");
                  //     clearInterval(checkInterval); // Stop checking
                  // }
              }
  
      var checkInterval;
      checkInterval = setInterval(checkIframeContent, 1000);
  
  </script>
  

@endsection