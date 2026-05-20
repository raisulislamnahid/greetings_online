<div class="col-md-3">
    <div class="dashboard-sidebar" id="dashboardSidebar">
        <!-- <h2>User Dashboard</h2>  Added h2 heading -->
        <div class="service-sidebar__single">
            <ul class="list-unstyled service-sidebar__nav">
                <li class="{{ request()->routeIs('user.dashboard') ? 'current' : 'hidden'  }}">
                    <a href="{{ route('user.dashboard') }}" style="justify-content:left"><i class="fas fa-home"></i> &nbsp;
                        Dashboard</a>
                </li>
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

        $complainCurl = curl_init();
        curl_setopt_array($complainCurl, [
            CURLOPT_URL => 'https://erp.dfnbd.net/API/get_complain_list',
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
    
        $complainResponse = curl_exec($complainCurl);

        if (curl_errno($complainCurl)) {
            throw new \Exception('CURL Error: ' . curl_error($complainCurl));
        }
        curl_close($complainCurl);

        $complainData = json_decode($complainResponse, true);

        $pendingCount = collect($complainData['data']['0'])->where('status', 'Active')->count();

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

                @if (Session::has('user_name'))
                    

                    <li class="{{ request()->routeIs('user.viewisp') ? 'current' : 'hidden'  }}">
                        <a href="{{ route('user.viewisp') }}" style="justify-content:left"><i class="fas fa-wifi"></i> &nbsp; My Internet</a>
                    </li>
                    <li class="{{ request()->routeIs('user.addisp') ? 'current' : 'hidden'  }}">
                        <a href="{{ route('user.addisp') }}" style="justify-content:left"><i class="fas fa-users"></i> &nbsp; Internet Accounts</a>
                    </li>   
                    <li class="{{ request()->routeIs('user.paymentHistory') ? 'current' : 'hidden'  }}" ><a href="{{ route('user.paymentHistory') }}" style="justify-content:left" > <i class="fas fa-file-invoice"></i> &nbsp; Payment History</a></li>                      
                        
                    <li class="{{ request()->routeIs('user.ticketes') ? 'current' : 'hidden'  }}" ><a href="{{ route('user.ticketes') }}" style="justify-content:left" >  <i class="fas fa-ticket-alt"></i> &nbsp; Tickets </a></li>
                    <li class="{{ request()->routeIs('user.offers') ? 'current' : 'hidden'  }}" ><a href="#" style="justify-content:left" > <i class="fas fa-comments icon"></i> &nbsp; Live Chat</a></li>  
                    <li class="{{ request()->routeIs('user.referral') ? 'current' : 'hidden'  }} " >
                        <a href="{{ route('user.referral') }}" style="justify-content:left" ><i class="fas fa-user-friends"></i> &nbsp; Referral</a>
                    </li>
                @else
                <li class="{{ request()->routeIs('user.addisp') ? 'current' : 'hidden' }}" id="useSelfCareBtns">
                    <a href="{{ route('user.addisp') }}" style="justify-content:left">
                        <i class="fas fa-wifi"></i> &nbsp; Manage Accounts
                        <!--<span class="pulse-badge">Click Here!</span>-->
                    </a>
                </li>

                <!-- Fake cursor (optional) 
                <div id="fakeCursor" style="position: fixed; width: 20px; height: 20px; background: red; border-radius: 50%; pointer-events: none; z-index: 9999; display: none;"></div> -->

                @endif
                {{-- <li class="{{ request()->routeIs('user.murequests') ? 'current' : 'hidden'  }}">
                    <a href="{{ route('user.murequests') }}" style="justify-content:left"><i class="fas fa-bell"></i> &nbsp; My Requests</a>
                </li>                 --}}
                @if(auth()->user()->orders()->count() > 0)

                <li class="{{ request()->routeIs('user.orders') ? 'current' : 'hidden'  }}">
                    <a href="{{ route('user.orders') }}" style="justify-content:left"><i class="fas fa-cart-arrow-down"></i> &nbsp; Orders</a>
                </li>
                @endif
                <li class="{{ request()->routeIs('user.profile') ? 'current' : 'hidden'  }} mobile-nav">
                    <a href="{{ route('user.profile') }}" style="justify-content:left"><i class="fas fa-user"></i>&nbsp; Profile</a>
                </li>
                <li class="{{ request()->routeIs('user.changepass') ? 'current' : 'hidden'  }} mobile-nav" >
                    <a href="{{ route('user.changepass') }}" style="justify-content:left" ><i class="fas fa-cogs"></i> &nbsp; Settings</a>
                </li>
                <li class="mobile-nav">
                    <a href="{{ route('user.logout') }}" style="justify-content:left" ><i class="fas fa-sign-out-alt"></i> &nbsp; Logout</a>
                </li>
            </ul>
        </div>
        <div class="service-sidebar__single">
            <div class="service-sidebar__contact text-center" style="background-image: url('{{ asset('assets/images/backgrounds/service-contact-bg-1.jpg') }}');">
                <div class="service-sidebar__contact__icon">
                    <i class="icon-telephone"></i>
                </div>
                <p class="service-sidebar__contact__number">
                    <span>24/7 Support</span>
                    <a href="tel:09611688988">09611688988</a>
                </p>
            </div>
        </div>
    </div>
</div>

