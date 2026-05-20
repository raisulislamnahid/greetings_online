@extends('layouts.web.master')
@section('title' , 'Add your wifi here')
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
        <div class="news-area">
            <div class="row">
                @include('users.layouts.sidenav')
                <div class="col-md-9" style="border: 1px solid #ededed">

                    
                    <div class="dashboard-card mb-4 mt-4">
                        <div class="row">
                            <div class="col-12" style="visibility: visible; animation-delay: 0.3s; animation-name: fadeInUp;">
                                <h3>Insert Account Credentials </h3>
                            </div>
                            <div class="col-8 mx-auto" style="visibility: visible; animation-delay: 0.3s; animation-name: fadeInUp;">
                                <div class="contact-form-items">
                                    <form action="{{ route('user.saveisp') }}" method="POST">@csrf
                                        <div data-mdb-input-init class="form-outline mb-4">
                                            <label style="float:left;" class="form-label" for="user_name">PPPOE Username <span style="color:red">*</span> </label>
                                            <input type="text" id="user_name" name="user_name" class="form-control" placeholder="PPPOE Username" required="" />
                                        </div>
                                        <div data-mdb-input-init class="form-outline mb-4">
                                            <label style="float:left;" class="form-label" for="password">Password  <span style="color:red">*</span></label>
                                            <input type="password" id="password" name="password" class="form-control" placeholder="Password" required="" />
                                        </div> 
                                        <div class="login-page__form-btn-box">
                                            <button type="submit" class="ienet-btn">
                                                <span>Login</span>
                                            </button>
                                        </div>
                                    </form>
                                    
                                </div>
                            </div>
                        </div>
                        
                        
                    </div>
                    <div class="dashboard-card">
                        <h3>My Wifi</h3>
                        <div class="table-responsive">
                            <table class="table table-bordered table-hover" id="payment-history-table">
                                <thead class="thead-light">
                                    <tr>
                                      <th scope="col">#</th>
                                      <th scope="col">UserName</th>
                                      <th scope="col">Name</th>
                                      <th scope="col">Package</th>              
                                      <th scope="col">Action</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @php
                                    $i = 1;
                                @endphp
                                @foreach ($wifiusers as $wifiuser)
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
                                <tr>
                                    <th scope="row">{{ $i++ }}</th>
                                    <td>{{ $wifiuser->user_name }}</td>
                                    <td>{{ $wifiuser->name }}</td>
                                    <td>
                                        {{ explode(' ', $packageData['data'][0]['descr'] ?? 'Default Value')[0] . ' Mbps' }}



                                    </td>

                                    <td>

                                        @if ($wifiuser->client_id === Session::get('client_id'))
                                            <span class="btn btn-success btn-sm" disabled>Using</span>
                                        @else
                                            <a href="{{ route('user.changeInternet',$wifiuser->client_id) }}" class="btn btn-primary btn-sm" >Set</a>
                                        @endif
                                        
                                    </td>
                                </tr>
                                @endforeach
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

@endsection

@section('scripts')
<script src="{{ asset('assets/admin/plugins/jquery-validation/jquery.validate.min.js') }}"></script>
<script src="{{ asset('assets/admin/plugins/jquery-validation/additional-methods.min.js') }}"></script>
<script src="{{ asset('assets/js/form-validation.js') }}"></script>
<script>

      $(document).ready(function(){
        $(document).on('change','#district', function() {
            let district_id = $(this).val();

            $('#upazila').show();
            $.ajax({
                method: 'get',
                url: "{{ url('api/upazilas/') }}/"+district_id,
                dataType:"json",
                success: function(res) {
                    if (res.status == 'success') {
                        let all_options = "<option value='' >Select Upazila/Thana</option>";
                        let all_upazilas = res.upazilas;
                        $.each(all_upazilas, function(index, value) {
                            all_options += "<option  value='" + value.id +
                                "'>" + value.name + "</option>";
                        });
                        $("#upazila").html(all_options);
                    }
                }
            })
        });
    });
    
  </script>
@endsection
