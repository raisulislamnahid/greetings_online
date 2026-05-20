<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Traits\AdminActionLogger;
use App\Models\Admin;
use Mail;
use App\Mail\TwoFaOtp;
use Auth;

class TwoFactorController extends Controller
{
    use AdminActionLogger;
    public function selectOpt(Request $request){

        if(Auth::guard('admin')->check()){
            return back();
        }
        if(empty($request->session()->get('admin_id'))){
            return redirect('admin/login');
        }

        $admin_id = $request->session()->get('admin_id');
        $admin = Admin::where('id' , $admin_id)->first();

        $email = $admin->email;
        $phone = $admin->phone;
        $emailParts = explode('@', $admin->email);
        $emailName = $emailParts[0];
        $domain = $emailParts[1];

        $maskedName = substr($emailName, 0, 1) . str_repeat('*', strlen($emailName) - 3) . substr($emailName, -2);
        $email = $maskedName . '@' . $domain;
        $phone = substr($phone, 0, 3) . str_repeat('*', strlen($phone) - 5) . substr($phone, -2);


        return view('backend.2fa.selectOpt')->with(compact('email' ,'phone'));
    }

    public function twofaOtp(Request $request){

        if(Auth::guard('admin')->check()){
            return back();
        }
        if(empty($request->session()->get('admin_id'))){
            return redirect('admin/login');
        }

        $email = $request->email;
        $mobile = $request->phone;
        $admin_id = $request->session()->get('admin_id');
        $admin = Admin::where('id' ,$admin_id)->first();

        if(!empty($email)){

        if($admin->email != $email){
            session()->flash('error', 'The provided email does not match the admin email.');
            return back();
        }
        $otp = rand(111111,999999);
        Admin::where('id' ,$admin_id)->update([
            'verification_code' => $otp,
            'validate_time'     => now()->addMinutes(5)
        ]);
        $mailData = [

            'name' => $admin->first_name .' ' .$admin->last_name,
            'username' => $admin->username,
            'email' => $email,
            'otp' => $otp

        ];

        Mail::to($email)->send(new TwoFaOtp($mailData));

        return redirect()->route('2fa.verifyOpt')->with('email', $email);
        }elseif(!empty($mobile)){


        if($admin->phone != $mobile){
            session()->flash('error', 'The provided Phone nunber does not match.!');
            return back();
        }


        $code = rand(111111,999999);
        $uid = rand(1111111,9999999);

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

        // Step 2: Use the Bearer Token to get service info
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
                'body'  => 'Use OTP: ' . $code . ' to proceed with Login in DFN Care. This OTP will be valid for 1 minutes. Please do not share it with anyone',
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
        $admin_id = $request->session()->get('admin_id');

        Admin::where('id' ,$admin_id)->update([
            'verification_code' => $code,
            'validate_time'     => now()->addMinutes(5)
        ]);
        $request->session()->put('phone', $mobile);
        $request->session()->put('otp', $code);

        return redirect()->route('2fa.verifyOpt')->with('phone', $mobile);
        }else{

            return back();
        }
    }

    public function verifyOpt(Request $request){
        if(Auth::guard('admin')->check()){
            return back();
        }
        if(empty($request->session()->get('admin_id'))){
            return redirect('admin/login');
        }
        return view('backend.2fa.verifyOtp');
    }


    public function confirmOtp(Request $request){
        if(Auth::guard('admin')->check()){
            return back();
        }
        if(empty($request->session()->get('admin_id'))){
            return redirect('admin/login');
        }
        $admin_id = $request->session()->get('admin_id');
        $admin = Admin::where('id' , $admin_id)->first();

        //$request->validate(['otp' => 'required|digits:6']);

        $otp = $request->otp1 . $request->otp2 . $request->otp3 . $request->otp4 . $request->otp5. $request->otp6;

        if (!$admin_id) {
            session()->flash('error', 'Session expired. Please login again.');
            return redirect()->route('admin.login');
        }

        $user = Admin::find($admin_id);


        if (!$user || $user->verification_code !== $otp) {
            session()->flash('error', 'Invalid 2FA code.');
            return back();
        }

        // if (now()->greaterThan($user->validate_time)) {
        //     return back()->withErrors(['otp' => 'The code has expired.']);
        // }

        $user->verification_code = null;
        $user->validate_time = null;
        $user->save();
        $action = 'Admin Login';
        $details = $user->first_name . ' logged into the panel at ' . now();
        $this->logAdminAction($action, $details);
        Auth::guard('admin')->login($user);
        toast('Welcome! Successfully Login.','success');
        return redirect()->intended('/admin/dashboard');
    }

















}
