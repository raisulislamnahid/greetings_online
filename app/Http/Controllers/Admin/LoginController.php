<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Admin;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\ServiceProvider;
use Brian2694\Toastr\Facades\Toastr;
use App\Mail\AdminPassReset;
use App\Traits\AdminActionLogger;
use App\Mail\ActivationThanks;
use Auth;
use Session;
use RealRashid\SweetAlert\Facades\Alert;
use Mail;

class LoginController extends Controller
{

    use AdminActionLogger;

    public function login(){
      if (Auth::guard('admin')->check()) {
        return redirect()->route('admin.dashboard');
      }else{
        if(Session::has('admin_id')){
          Session::flash('admin_id');
        }
        return view('backend.login');
      }
        
    }
    public function signin(Request $request){
        if ($request->isMethod('post')) {
            $request->validate([
                'email'   => 'required',
                'password' => 'required',
            ]);
            $messages = [
                'email' => 'Email is required.',
                'password' => 'Password is required.',
            ];
            $data = $request->all();
            
            $login = $data['email'];
            $type = filter_var($login , FILTER_VALIDATE_EMAIL) ? 'email' : 'username' ;
            $request->merge([
                $type => $login,
                'password' => $request->password,
                'status' => 1
            ]);

            if (Auth::guard('admin')->attempt($request->only($type, 'password','status'))) {
              
              if (Auth::guard('admin')->user()->role == 'super-admin' ||  Auth::guard('admin')->user()->enable_2fa == 1) {
                  $admin_id = Auth::guard('admin')->user()->id;
                  //Auth::guard('admin')->logout();
                  toast('Welcome! Successfully Login.','success');
                  $request->session()->put('admin_id', $admin_id);
                  return redirect()->route('admin.dashboard');
              }

              $action = 'Admin Login';
              $details = Auth::guard('admin')->user()->first_name . ' logged into the panel at ' . now();
              $this->logAdminAction($action, $details);

              toast('Welcome! Successfully Login.','success');
              return redirect()->route('admin.dashboard');
            }else {
              toast('Login Failed.','error');
              return redirect()->route('admin.login');
            }
          }
    }


    public function forgotpassword(){
      return view('backend.forgetpassword');
    }
    public function setpassword(){
      return view('backend.setpassword');
    }
    public function activeaccount($code){
      $admin = Admin::where('verification_code',$code)->first();
      if(!empty($admin->verification_code) && $admin->status == 0){
        return view('backend.setpassword')->with(compact('admin'));
      }else{
        Toastr::success('warning', 'Please login your account');
        return redirect()->route('admin.login');
      }
      
    }
    public function confirmacc(Request $request, $id){

      Admin::where('id',$id)->update([
        'password' => Hash::make($request->password),
        'verification_code' => null,
        'status' => 1,
      ]);
      $admin = Admin::where('id',$id)->first();
      $mailData = [

        'name' => $admin->first_name .' ' .$admin->last_name,
        'username' => $admin->username

      ];

      Mail::to($admin->email)->send(new ActivationThanks($mailData));
      Alert::success('Successfully actived your account!. ', 'Please Login');

      return redirect()->route('admin.login');
    }


    public function requestPass(Request $request){

      $email = $request->input("email");
      $admin = Admin::where('email' ,$email)->first();

      if($admin){
          $verification_code = str()->random(60);
          Admin::where('email' ,$email)->update([
            'verification_code' => $verification_code,
            'validate_time'     => now()->addMinutes(120)
          ]);
          $mailData = [

              'name' => $admin->first_name .' ' .$admin->last_name,
              'username' => $admin->username,
              'email' => $email,
              'verification_code' => $verification_code 

          ];

      Mail::to($email)->send(new AdminPassReset($mailData));
      toast('Reset Password link Send successfully.','success');
      return redirect()->route('admin.login');
      }else{
          $request->session()->flash('error', 'Email Not found!');
          return back();
      }
      
      return back();
  }

  public function resetPass($code){
    $admin = Admin::where('verification_code',$code)->first();
    if(!empty($admin->verification_code) && $admin->validate_time >= now()){
      return view('backend.resetpassword')->with(compact('admin'));
    }else{
      Toastr::success('warning', 'Issue in your account');
      return redirect()->route('admin.login');
    }
    
  }

  public function confirmPass(Request $request, $id){

    Admin::where('id',$id)->update([
      'password' => Hash::make($request->password),
      'verification_code' => null,
      'validate_time' => null
    ]);
    Toastr::success('success', 'Successfully actived your account!.');
    return redirect()->route('admin.login');
  }

























}
