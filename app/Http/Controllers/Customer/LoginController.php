<?php

namespace App\Http\Controllers\Customer;

use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Http;
use Illuminate\Http\Request;
use App\Models\User;
use App\Models\ErpUser;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Cache;
use Auth;
use Str;
use Cart;
use Session;

class LoginController extends Controller
{
    
    public function login(){
        if(Auth::check()){
           return back();
        }else{
            return view('users.login');
        }
        
    }    
    public function selfcarelogin(){
        if(Auth::check()){
           return back();
        }else{
            return view('users.selfcare');
        }
        
    }    

    public function register(){
        return view('users.register');
    }

    public function signin(Request $request){
        $credentials = $request->only('phone', 'password');

        if (Auth::attempt($credentials)) {
            return redirect()->intended('/customer/dashboard');
        }

        return redirect('/login')->with('error', 'Invalid credentials. Please try again.');
    }

    public function userOtp(Request $request){
        if($request->session()->has('phone') && $request->phone != $request->session()->has('phone')){
            $mobile = $request->session()->get('phone');
        }else{
            $mobile = $request->phone;
        }
        
        $code = rand(111111,999999);
        $uid = rand(1111111,9999999);
        $urltoken = Str::random(60);
        // Step 1: Get the Bearer Token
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
                'com_id'        => '1',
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
            CURLOPT_URL => 'https://erp.dfnbd.net/API/send_sms',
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
                'body'  => 'Use OTP: '. $code . ' to proceed with Login in DFN Care. This OTP will be valid for 1 minute. Please do not share it with anyone.',
                'msisdn' => $mobile,
                'client_id' => '1001',
                'remark' => 'API',
                'com_id' => '1'
            ),
        ]);

        $serviceResponse = curl_exec($serviceCurl);
        if (curl_errno($serviceCurl)) {
            throw new \Exception('CURL Error: ' . curl_error($serviceCurl));
        }
        curl_close($serviceCurl);
        Cache::put('otp_' . $mobile, $code, now()->addMinutes(5));

        $request->session()->put('phone', $mobile);
        $request->session()->put('otp', $code);
        return redirect()->route('user.verifyphn',$urltoken)->with('success','Please Confirm your code');

    }
    public function registation(Request $request){
        $validator = Validator::make($request->all(), [
            'name' => 'required|string|max:255',
            'phone' => 'required|email|unique:users,email',
            'password' => 'required|string|min:6|confirmed',
        ]);


        $code =  random_int(100000, 999999);


        // Create user
        $user = new User ; 
        $user->name  =  $request->name;
        $user->phone  =  $request->phone;
        $user->code  =  $code;
        $user->remember_token  =  Str::random(26);
        $user->password = Hash::make(123456);

        Cache::put('otp_' . $request->phone, $code, now()->addMinutes(5));

        $curl = curl_init();

        curl_setopt_array($curl, array(
        CURLOPT_URL => 'https://erp.dfnbd.net/API/send_sms',
        CURLOPT_RETURNTRANSFER => true,
        CURLOPT_ENCODING => '',
        CURLOPT_MAXREDIRS => 10,
        CURLOPT_TIMEOUT => 0,
        CURLOPT_FOLLOWLOCATION => true,
        CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
        CURLOPT_CUSTOMREQUEST => 'POST',
        CURLOPT_POSTFIELDS => array(
            'body' => 'Use OTP: '. $code . ' to proceed with Login in DFN Care. This OTP will be valid for 1 minute. Please do not share it with anyone.',
            'client_id' => '1001',
            'com_id' => '1',
            'remark' => '1',
            'msisdn' => $request->phone),
        CURLOPT_HTTPHEADER => array(
            'Cookie: cisession=9nvo1hrgqs163freie7hs0t866q7t6cd'
        ),
        ));

        $response = curl_exec($curl);

        curl_close($curl);


        toast('Please Verify account.','success');
        return redirect()->route('user.verifyphn',$user->remember_token);
    }


    public function verifyphn(Request $request,$token){
        $user   = User::where('remember_token' , $token)->first();
        $mobile = $request->session()->get('phone');
        $otp = Cache::get('otp_' . $mobile);

        return view('users.phoneverify',compact('otp'));
    }

    
    public function verifyCode(Request $request)
    {
        $request->validate([
            'code' => 'required|string|size:6', 
        ]);
        $mobile = $request->session()->get('phone');
        if (!$mobile) {
            return redirect()->route('user.login')->with('error', 'Session expired. Please request a new OTP.');
        }
        
        $cachedOtp = Cache::get('otp_' . $mobile);
        //dd($cachedOtp);

        if ($cachedOtp == $request->code) {

            Cache::forget('otp_' . $mobile);
            session()->flash('success', 'Phone verified successfully.');
            if(Cart::count() > 0 ){
                return redirect()->route('shop.checkout');
            }else{
                $existingUser = User::where('phone' , $mobile)->first();
                if($existingUser){
                $user = User::where('phone' , $mobile)->first();
                $erpuser = ErpUser::where('user_id', $user->id)->latest()->first();
                //dd($erpuser);
                if(!empty($erpuser)){
                    Session::put([
                        'user_name' => $erpuser->user_name,
                        'client_id' => $erpuser->client_id,
                        'com_id' => $erpuser->com_id
                    ]);
                }    
                Auth::login($user);
                return redirect()->route('user.dashboard');
                }else{
                    User::insert([
                        'name'      => null,
                        'username'  => $mobile,
                        'email'     => null,
                        'password'  => Hash::make('12345678'),
                        'phone'     => $mobile
                    ]);
                    $user = User::where('phone' , $mobile)->first();
                    Auth::login($user);
                    return redirect()->route('user.dashboard');
                }
                
            }
            
        }else{

            session()->flash('error', 'Invalid OTP. Please try again.');
            return back();
        }

    }
    
    // public function erpLogin(Request $request)
    // {
    //     $request->validate([
    //         'user_name' => 'required|string',
    //         'password'  => 'required|string',
    //     ]);

    //     $uid = rand(111111, 999999);

    //     // Step 1: Get Bearer Token
    //     $tokenCurl = curl_init();
    //     curl_setopt_array($tokenCurl, [
    //         CURLOPT_URL => 'https://erp.dfnbd.net/API/getBearerToken',
    //         CURLOPT_RETURNTRANSFER => true,
    //         CURLOPT_POST => true,
    //         CURLOPT_HTTPHEADER => [
    //             'username: DHAKAFIBERNET',
    //             'password: D@1ha9KfB5eRm3',
    //         ],
    //         CURLOPT_POSTFIELDS => [
    //             'app_key'    => '2je9aum2gscng80lpur07me6v2',
    //             'app_secret' => '35r36iil5nm6q5m9hiad4dv12hb1roj3qdj6pe6rostbf8p9rfc',
    //             'com_id'     => '1',
    //             'uid'        => $uid,
    //         ],
    //     ]);

    //     $tokenResponse = curl_exec($tokenCurl);
    //     if (curl_errno($tokenCurl)) {
    //         Log::error('CURL Error: ' . curl_error($tokenCurl));
    //         return back()->with('error', 'Failed to get Bearer Token.');
    //     }
    //     curl_close($tokenCurl);

    //     $tokenData = json_decode($tokenResponse, true);
    //     $bearerToken = $tokenData['data']['token'] ?? null;

    //     if (!$bearerToken) {
    //         Log::error('Bearer Token Error: ' . $tokenResponse);
    //         return back()->with('error', 'Invalid Bearer Token response.');
    //     }

    //     // Step 2: Check if user exists locally
    //     $existingUser = User::where('username', $request->user_name)->first();

    //     // Step 3: Authenticate with ERP
    //     $userCurl = curl_init();
    //     curl_setopt_array($userCurl, [
    //         CURLOPT_URL => 'https://erp.dfnbd.net/API/authenticate_clients',
    //         CURLOPT_RETURNTRANSFER => true,
    //         CURLOPT_POST => true,
    //         CURLOPT_HTTPHEADER => [
    //             'Authorization: Bearer ' . $bearerToken,
    //         ],
    //         CURLOPT_POSTFIELDS => [
    //             'uid'       => $uid,
    //             'user_name' => $request->user_name
    //         ],
    //     ]);

    //     $userResponse = curl_exec($userCurl);
    //     if (curl_errno($userCurl)) {
    //         Log::error('CURL Error: ' . curl_error($userCurl));
    //         return back()->with('error', 'Failed to authenticate user.');
    //     }
    //     curl_close($userCurl);

    //     $userData = json_decode($userResponse, true);

    //     if (empty($userData) || !isset($userData['data']) || empty($userData['data'])) {
    //         if ($existingUser) {
    //             return back()->with('error', 'Username or password did not match !');
    //         } else {
    //             return back()->with('error', 'User not found.');
    //         }
    //     }

    //     $erpUserData = $userData['data'][0];

    //     if ($erpUserData['status'] !== 'Active') {
    //         return back()->with('error', 'Invalid ERP credentials.');
    //     }

    //     // Step 4: Proceed with login or account creation
    //     if ($existingUser) {
    //         Auth::login($existingUser);
    //     } else {
    //         $phone = $erpUserData['mobile'] ?? null;
    //         $duplicatePhoneUser = User::where('phone', $phone)->first();
    //         if ($duplicatePhoneUser) {
    //             return back()->with('error', 'Phone number already in use. ');
    //         }

    //         $user = User::create([
    //             'username' => $request->user_name,
    //             'password' => bcrypt('12345678'),
    //             'name'     => $erpUserData['name'] ?? $request->user_name,
    //             'email'    => $erpUserData['email'] ?? null,
    //             'phone'    => $phone,
    //         ]);

    //         ErpUser::create([
    //             'client_id'       => $erpUserData['id'],
    //             'user_id'         => $user->id,
    //             'user_name'       => $erpUserData['user_name'],
    //             'name'            => $erpUserData['name'],
    //             'package'         => $erpUserData['package'],
    //             'com_id'          => $erpUserData['com_id'],
    //             'remember_token'  => $bearerToken,
    //         ]);

    //         Auth::login($user);
    //     }

    //     // Set session data
    //     Session::put([
    //         'user_name' => $request->user_name,
    //         'client_id' => $erpUserData['id'],
    //         'name'      => $erpUserData['name'],
    //         'com_id'    => $erpUserData['com_id'],
    //     ]);

    //     return redirect()->route('user.dashboard')->with('success', 'Login successful.');
    // }




    public function erpLogin(Request $request)
    {
        $request->validate([
            'user_name' => 'required|string',
            'password'  => 'required|string',
        ]);
    
        $uid = rand(111111, 999999);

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

        $userCurl = curl_init();
        curl_setopt_array($userCurl, [
            CURLOPT_URL => 'https://erp.dfnbd.net/API/authenticate_clients',
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_POST => true,
            CURLOPT_HTTPHEADER => [
                'Authorization: Bearer ' . $bearerToken,
            ],
            CURLOPT_POSTFIELDS => [
                'uid'       => $uid,
                'user_name' => $request->user_name,
                'password'  => $request->password,
            ],
        ]);
    
        $userResponse = curl_exec($userCurl);
        if (curl_errno($userCurl)) {
            Log::error('CURL Error: ' . curl_error($userCurl));
            return back()->with('error', 'Failed to authenticate user.');
        }
        curl_close($userCurl);
        $userData = json_decode($userResponse, true);

        if (empty($userData) || !isset($userData['data']) || empty($userData['data'])) {
 
            return back()->with('error', 'We don\'t have find any user.');
        }elseif($userData['data']['0']['status'] == 'Active'){
            $existingUser = User::where('username', $request->user_name)->first();
            if ($existingUser && $existingUser->username !== $request->user_name) {
                return back()->with('error', 'Phone number already in use by another user.');
            }
            
            if($existingUser && $existingUser->username == $request->user_name){
                Auth::login($existingUser);

                

                Session::put([
                    'user_name' => $request->user_name,
                    'client_id' => $userData['data']['0']['id'],
                    'name' => $userData['data']['0']['name'],
                    'com_id' => $userData['data']['0']['com_id'],
                    'userpic' => $userData['data']['0']['userpic_1']
                ]);

                $webcareCurl = curl_init();
                curl_setopt_array($webcareCurl, [
                    CURLOPT_URL => 'https://erp.dfnbd.net/API/update_dfn_web_care',
                    CURLOPT_RETURNTRANSFER => true,
                    CURLOPT_POST => true,
                    CURLOPT_HTTPHEADER => [
                        'Authorization: Bearer ' . $bearerToken,
                    ],
                    CURLOPT_POSTFIELDS => [
                        'uid'       => $uid,
                        'id' => $userData['data']['0']['id']
                    ],
                ]);
            
                $webcareResponse = curl_exec($webcareCurl);
                if (curl_errno($webcareCurl)) {
                    Log::error('CURL Error: ' . curl_error($webcareCurl));
                    return back()->with('error', 'Failed to authenticate user.');
                }
                curl_close($webcareCurl);
                $webcare = json_decode($webcareResponse, true);

                                $clientlogCurl = curl_init();
                curl_setopt_array($clientlogCurl, [
                    CURLOPT_URL => 'https://erp.dfnbd.net/API/add_client_use_log',
                    CURLOPT_RETURNTRANSFER => true,
                    CURLOPT_POST => true,
                    CURLOPT_HTTPHEADER => [
                        'Authorization: Bearer ' . $bearerToken,
                    ],
                    CURLOPT_POSTFIELDS => [
                        'uid'       => $uid,
                        'client_id' => $userData['data']['0']['id'],
                        'agent'     => $request->header('User-Agent'),
                        'ip'        => $request->ip(),
                        'type'      => 1,
                    ],
                ]);
            
                $clientlogResponse = curl_exec($clientlogCurl);
                $client = json_decode($clientlogResponse, true);
                if (curl_errno($clientlogCurl)) {
                    throw new \Exception('CURL Error: ' . curl_error($clientlogCurl));
                }
                curl_close($clientlogCurl);

                return redirect()->route('user.dashboard')->with('success', 'Login successful.');
            }else{
                $phone = $userData['data']['0']['mobile'] ?? null;
                $duplicatePhoneUser = User::where('phone', $phone)->first();
                if ($duplicatePhoneUser) {
                    return back()->with('error', 'Phone number already in use. ');
                }
                $user = User::insert([
                    'username' => $request->user_name,
                    'password' => bcrypt($request->password),
                    'name'     => $userData['data']['0']['name'] ?? $request->user_name,
                    'email'    => $userData['data']['0']['email'] ?? null,
                    'phone'    => $userData['data']['0']['mobile'] ?? null,
                ]);

                $clientlogCurl = curl_init();
                curl_setopt_array($clientlogCurl, [
                    CURLOPT_URL => 'https://erp.dfnbd.net/API/add_client_use_log',
                    CURLOPT_RETURNTRANSFER => true,
                    CURLOPT_POST => true,
                    CURLOPT_HTTPHEADER => [
                        'Authorization: Bearer ' . $bearerToken,
                    ],
                    CURLOPT_POSTFIELDS => [
                        'uid'       => $uid,
                        'client_id' => $userData['data']['0']['id'],
                        'agent'     => $request->header('User-Agent'),
                        'ip'        => $request->ip(),
                        'type'      => '1',
                    ],
                ]);
            
                $clientlogResponse = curl_exec($clientlogCurl);
                $client = json_decode($clientlogResponse, true);
                if (curl_errno($clientlogCurl)) {
                    throw new \Exception('CURL Error: ' . curl_error($clientlogCurl));
                }
                curl_close($clientlogCurl);

                $user = User::where('username', $request->user_name)->first();
                ErpUser::insert([
                    'client_id' => $userData['data']['0']['id'],
                    'user_id' => $user->id,
                    'user_name' => $userData['data']['0']['user_name'],
                    'name' => $userData['data']['0']['name'],
                    'package' => $userData['data']['0']['package'],
                    'com_id' => $userData['data']['0']['com_id'],
                    'remember_token' => $bearerToken,
                ]);
                if ($user) {
                    Auth::login($user);
                } else {
                    return back()->withErrors(['login' => 'User not found']);
                }
                $webcareCurl = curl_init();
                curl_setopt_array($webcareCurl, [
                    CURLOPT_URL => 'https://erp.dfnbd.net/API/update_dfn_web_care',
                    CURLOPT_RETURNTRANSFER => true,
                    CURLOPT_POST => true,
                    CURLOPT_HTTPHEADER => [
                        'Authorization: Bearer ' . $bearerToken,
                    ],
                    CURLOPT_POSTFIELDS => [
                        'uid'       => $uid,
                        'id' => $userData['data']['0']['id']
                    ],
                ]);
            
                $webcareResponse = curl_exec($webcareCurl);
                if (curl_errno($webcareCurl)) {
                    Log::error('CURL Error: ' . curl_error($webcareCurl));
                    return back()->with('error', 'Failed to authenticate user.');
                }
                curl_close($webcareCurl);
                $webcare = json_decode($webcareResponse, true);
                Session::put([
                    'user_name' => $request->user_name,
                    'client_id' => $userData['data']['0']['id'],
                    'name' => $userData['data']['0']['name'],
                    'com_id' => $userData['data']['0']['com_id'],
                    'userpic' => $userData['data']['0']['userpic_1']
                ]);
            
                return redirect()->route('user.dashboard')->with('success', 'Login successful.');
            }
        }else{
            return back()->with('error', 'Invalid ERP credentials.');
        }

    }

    

































        
}
    









































