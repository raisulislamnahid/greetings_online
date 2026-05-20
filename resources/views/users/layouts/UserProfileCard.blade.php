{{-- <div class="mobile-notification">
    <div class="notification-content">
      <p>📱 Enjoy better selfcare on the go! Download our mobile app now.</p>
      <a href="https://dfninternet.com/assets/SelfCare.apk" class="download-button">Download App</a>
      <span class="close-notification">×</span>
    </div>
  </div> --}}
@php
            $uid = rand(111111, 999999);
        $client_id = Session::get('client_id');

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
                    'client_id' => Session::get('client_id'),
                ],
            ]);
    
            $userResponse = curl_exec($userCurl);
    
            if (curl_errno($userCurl)) {
                Log::error('CURL Error: ' . curl_error($userCurl));
                return back()->with('error', 'Failed to authenticate user.');
            }
            curl_close($userCurl);
            $userData = json_decode($userResponse, true);
        
@endphp
<div class="profile-card">
    <div class="profile-header">
        <div class="user-avatar-container">
            @if (!empty($userData['data']['0']['userpic_1']))
                <img src="https://erp.dfnbd.net/upload/{{ $userData['data']['0']['userpic_1'] }}" alt="{{ $userData['data']['0']['user_name'] ?? 'user_name' }}" class="user-avatar">
            @else 
                <img src="{{ asset('assets/images/avatar-user.png') }}" alt="Profile Picture" class="user-avatar">
            @endif
            {{-- @if (!empty(Auth::user()->picture))
                <img src="{{ asset('assets/images/user.png') }}" alt="Profile Picture" class="user-avatar">
            @elseif (!empty(Auth::user()->name))
                {!! Avatar::create(Auth::user()->name)->setDimension(60, 60)->setFontSize(16)->toSvg() !!}
            @elseif (!empty(Auth::user()->phone))  
                {!! Avatar::create(Auth::user()->phone)->setDimension(60, 60)->setFontSize(16)->toSvg() !!}
            @endif --}}
        </div>
        @php 
            $user = App\Models\ErpUser::where('user_name' ,Session::get('user_name'))->first();
        @endphp
        <div class="user-info">
            <h4>{{ $user->name ?? 'Name' }}</h4>
            <p class="text-muted">Internet Account ID : <b class="text-success" >{{ $user->user_name ?? 'user_name' }}</b> </p>
            <p class="text-muted">Phone : {{ $userData['data']['0']['mobile'] ?? '' }} @if(!empty($userData['data']['0']['mobile_2'])) , {{ $userData['data']['0']['mobile_2'] }} @endif</p>
            @if (!empty($userData['data']['0']['email']))
            <div class="d-flex align-items-center gap-2">
                <p class="text-muted mb-0">
                    Email : {{ $userData['data']['0']['email'] ?? '' }}
                </p>
            @if ($userData['data']['0']['email_verify'] == 1)
                <img src="{{ asset('assets/images/approved.png') }}" alt="approved" height="16px">
            @else
                <button type="button"
                    class="btn btn-sm btn-outline-success py-0 px-2"
                    id="openEmailOtpModal">
                Verify email
            </button>
            @endif    
            


            </div>
        @else
            <p class="text-muted">Email : Not Found</p>
        @endif

            @php 
                $accounts = App\Models\ErpUser::where('user_id', Auth::user()->id)->get();
                $accountCount = $accounts->count();
            @endphp 
            
            {{-- <p class="text-muted">You are managing {{ $accountCount }} accounts .  <button class="btn btn-sm btn-success" id="accountToggle" >My Accounts</button> </p> --}}
                {{-- <button class="account-toggle" id="accountToggle"> 
                    <div class="current-account">
                        <span class="account-name">My Accounts</span>
                    </div>
                    <i class="fas fa-hand-point-up"></i>
                </button>  --}}
            {{-- </p> --}}
        </div>
        @php
            $user = App\Models\ErpUser::where('user_id' ,Auth::user()->id)->count();

        @endphp
        @if ($user > 1)
            <div class="account-switcher">
                <button class="account-toggle" id="accountToggle">
                    <div class="current-account">
                        <span class="account-name">Switch Accounts ({{ $accountCount }})</span>
                    </div>
                    <i class="fas fa-hand-point-up"></i>
                </button>
            </div>
        @endif
    </div>

    {{-- @if (Auth::user()->profileCompleteness() < 50)
    <div class="profile-progress">
        <div class="progress-info">
            <span>Profile Completion</span>
            <span>{{ Auth::user()->profileCompleteness() }}%</span>
        </div>
        <div class="progress">
            <div class="progress-bar" role="progressbar" style="width: {{ Auth::user()->profileCompleteness() }}%;"></div>
        </div>
        <a href="{{ route('user.profile') }}" class="complete-profile">Complete your profile</a>
    </div>
    @endif --}}
</div>
@php
    $accounts = App\Models\ErpUser::where('user_id', Auth::user()->id)->get();
@endphp
<!-- Account Switcher Popup -->
<div class="account-popup" id="accountPopup">
    <div class="popup-header">
        <h5>Switch Account</h5>
        <button class="close-popup">&times;</button>
    </div>
    <div class="popup-body">
        <div class="account-list">
            <!-- Current Active Account -->
            @foreach($accounts as $account)
            <div class="account-item @if(Session::get('user_name') == $account->user_name) active @endif">
                <div class="account-icon">
                    <i class="fas fa-user-circle"></i>
                </div>
                <div class="account-details">
                    <h6>{{ $account->name }}</h6>
                    <p>User Name : {{ $account->user_name }}</p>
                </div>
                @if(Session::get('user_name') == $account->user_name)
                <div class="account-badge">
                    <span class="badge-active">Default</span>
                </div>
                @else    
                <a class="btn-switch" href="{{ route('user.changeInternet', $account->client_id) }}" >Switch</a>
                @endif
            </div>
            @endforeach
            
        </div>
    </div>
</div>

