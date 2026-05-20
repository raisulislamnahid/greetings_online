<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Carbon\Carbon;
use App\Models\Admin;
use App\Models\ContactMessage;
use App\Models\Quotation;
use App\Models\ConRequestRemark;
use App\Models\ConnectionRequest;
use App\Traits\AdminActionLogger;
use App\Models\Package;
use App\Models\Branch;
use App\Models\Product;
use App\Models\Faq;
use App\Models\Order;
use Spatie\Permission\Models\Role;
use Spatie\Permission\Models\Permission;
use Auth;
use Illuminate\Support\Facades\Hash;
use Intervention\Image\Laravel\Facades\Image;

class DashboardController extends Controller
{
    use AdminActionLogger;

    public function __construct()
    {
        $this->middleware('admin');
    }
    public function dashboard(){


    
        $package_count = Package::count();
        $branches = Branch::orderBy('id' ,'desc')->limit(5)->get();
        $products = Product::orderBy('id' ,'desc')->limit(5)->get();
        $orders = Order::orderBy('id' ,'desc')->limit(5)->get();
        $pack_requests = ConnectionRequest::where('view' , 0)->orderBy('id' ,'desc')->limit(5)->get();

        return view('backend.dashboard',compact('pack_requests','package_count','products','branches','orders'));
    }


    public function profile($id){
        $admin = Auth::guard('admin')->user()->find($id);
        return view('backend.profiles.profile')->with(compact('admin'));
    }
    public function profilesecurity($id){
        $admin = Auth::guard('admin')->user()->find($id);

        return view('backend.profiles.security')->with(compact('admin'));
    }
    
    public function updateprofile(Request $request,$id){

            $data = $request->all();


            if(!empty($data['image'])){
                $image = $request->file('image');
                $filename = time() . '.' . $image->getClientOriginalExtension();
                $image = Image::read($image);
                // Resize image
                $image->resize(215, 215, function ($constraint) {
                    $constraint->aspectRatio();
                })->save(public_path('assets/images/adminimage/' . $filename));
                $profileimage = $filename;

            }else{
                $profileimage = $data['current_image'];
            }

            $userid = Admin::where('id',$id)->first();

            Admin::where('id',$id)->update([
                'first_name'        => $data['first_name'],
                'last_name'        => $data['last_name'],
                'address'        => $data['address'],
                'facebook'        => $data['facebook'],
                'linkedin'        => $data['linkedin'],
                'twiteer'        => $data['twiteer'],
                'image'        => $profileimage,
            ]);

            toast('Your Profile Updated Successfully.','success');
            return redirect()->route('admin.profile',$userid);

    }
    public function messages(){
        $messages = ContactMessage::orderBy('id','desc')->get();
        return view('backend.message.messages',compact('messages'));
    }  
          
    public function readmessage($id){
        $message = ContactMessage::where('id',$id)->first();
        return view('backend.message.readmessage',compact('message'));
    }  
      
    public function checkpass($id){
        $admin = Auth::guard('admin')->user()->find($id);
        $password = Hash::check($admin->password);
        return response()->json([
            'status' => 'success',
            'password' => $password,
        ]);

    }

    public function changepass(Request $request){

        $request->validate([

            'current_password' => ['required'],
            'password' => ['required'],

        ]);
        $profile = Admin::where('id',$request->id)->first();
        if (Hash::check($request->current_password, $profile->password)) { 
            $profile->fill([
             'password' => Hash::make($request->password)
             ])->save();
         
             Auth::guard('admin')->logout();
             

             return redirect()->route('admin.login');
         
         } else {
            toast('Current password do not matched !','error');
             return redirect()->route('admin.profilesecurity',$profile->id);
         }


        //$profile->update(['password'=> Hash::make($request->password)]);
        

    }

    public function faqreorder(Request $request)
    {
        if ($request->ajax()) {
            $order = $request->order;
    
            foreach ($order as $index => $data) {
                $faq = Faq::find($data['id']);
                if ($faq) {
                    $faq->sl_by = $data['position']; 
                    $faq->save();
                }
            }
    
            return response()->json(['status' => 'success', 'message' => 'Reordering completed']);
        }

    }

    public function quotationreqs(){
        $quotations = Quotation::orderBy('id','desc')->get();
        return view('backend.message.quotations',compact('quotations'));
    }
    public function qreqsdetails($id){
        $data = Quotation::where('id',$id)->first();
        return view('backend.message.qreqsdetails',compact('data'));
    }
    public function packagereqs(Request $request) {
        $pack_requests = ConnectionRequest::orderBy('id', 'desc')->where('category_id', 1);
        
        $currentMonthStart = now()->startOfMonth()->toDateString();
        $currentMonthEnd = now()->endOfMonth()->toDateString();
    
        // if (!$request->has('start_date') || !$request->has('end_date') || empty($request->start_date) || empty($request->end_date)) {
        //     $pack_requests->whereBetween('created_at', [$currentMonthStart, $currentMonthEnd]);
        // }
    
        if ($request->filled('status')) {
            $pack_requests->where('status', $request->status);
        }
    
        if ($request->filled('start_date') && $request->filled('end_date')) {
            $pack_requests->whereBetween('created_at', [$request->start_date, $request->end_date]);
        }
    
        $data['pack_requests'] = $pack_requests->get();
    
        return view('backend.message.packagereqs', $data);
    }
    public function filterBydatepackage(Request $request){

        $query = ConnectionRequest::query();

        switch ($request->filter) {
            case 'today':
                $query->whereDate('created_at', Carbon::today());
                break;
            case 'yesterday':
                $query->whereDate('created_at', Carbon::yesterday());
                break;
            case 'this_week':
                $query->whereBetween('created_at', [Carbon::now()->startOfWeek(), Carbon::now()->endOfWeek()]);
                break;
            case 'this_month':
                $query->whereBetween('created_at', [Carbon::now()->startOfMonth(), Carbon::now()->endOfMonth()]);
                break;
            case 'this_year':
                $query->whereYear('created_at', Carbon::now()->year);
                break;
        }
        if(!empty($request->status)){
            $query->where('status' , $request->status);
        }

        $pack_requests = $query->get();

        return view('backend.message.packagereqs',compact('pack_requests'));
    }
    public function packagereqdetail($id){
        ConnectionRequest::where('id',$id)->update([
            'view' => 1
        ]);
        $data = ConnectionRequest::where('id',$id)->first();

        $remarks = ConRequestRemark::where('request_id',$data->id)->orderBy('id','desc')->get();

        return view('backend.message.packdetails',compact('data' , 'remarks'));
    }

    public function corporatereqs(){

        $pack_requests = ConnectionRequest::orderBy('id','desc')->where('category_id',2)->get();
        return view('backend.message.corporatereqs',compact('pack_requests'));
    }



    public function packageremark(Request $request,$id){
        if($request->isMethod('post')){
            $data = $request->all();

            $remark = new ConRequestRemark;

            $remark->request_id = $id;
            $remark->user_name  = Auth::guard('admin')->user()->first_name ;
            $remark->remarks = $data['remark'];
            ConnectionRequest::where('id',$id)->update([
                'view'      => 1
            ]);
            $remark->save();
            toast('Remark added successfully','success');
            return back();
        }
    }

    public function chngremark($id){
        $data =  ConnectionRequest::where('id',$id)->first();
        if($data->view == 0){
            $data->view = 1;
            $data->update();
            toast('Updated as read successfully','success');
            return back();

        }else{
            $data->view = 0;
            $data->update();
            toast('Updated as unread successfully','success');
            return back();
        }


    }

    public function packagestatus(Request $request , $id){
        $admin = Auth::guard('admin')->user();
        ConnectionRequest::where('id',$id)->update([
            'status'    => $request->status,
            'admin_id'    => $admin->id
        ]);
        if($request->status == 1){
            $remark = "Connection request is Processing";
        }elseif($request->status == 2){
            $remark = "Connection request has Confirmed";
        }elseif($request->status == 5){
            $remark = "Connection request has Out Of Covarage";
        }elseif($request->status == 10){
            $remark = "Connection request has Cancled";
        }else{
            $remark = "No remarks updated by " .$admin->first_name;
        }

        ConRequestRemark::insert([
            'request_id'    => $id,
            'user_name'     => $admin->first_name,
            'remarks'       => $remark
        ]);
        toast('Package Request status updated','success');
        return back();
    }

    public function sendCode(Request $request){
        $mobile = $request->mobile;

        if($request->session()->has('phone')){
            $mobile = $request->session()->get('phone');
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
        $admin = Auth::guard('admin')->user()->id;
        Admin::where('id' ,$admin)->update([
            'phone'                 => $mobile,
            'verification_code'     => $code
        ]);
        $request->session()->put('phone', $mobile);
        $request->session()->put('otp', $code);
        return redirect()->route('admin.verifyCode')->with('success','Please Confirm your code');

    }

    public function verifyCide(){
        if(Auth::guard('admin')->user()->phone_verify == 1){
            return back();
        }else{
            $admin = Auth::guard('admin')->user();
            return view('backend.profiles.verify_phone')->with(compact('admin'));
        }
        
    }


    public function confirmVerifyCode(Request $request){
        $request->validate([
            'code' => 'required|numeric',
        ]);
        
        $otp = $request->code;



        $admin = Auth::guard('admin')->user();
        if($admin->verification_code == $otp){
            Admin::where('id' , $admin->id)->update([
                'phone_verify'      => 1,
                'verification_code' => null
            ]);
            toast('Phone verified successfully','success');
            return redirect()->route('admin.profilesecurity',$admin->id);
        }else{
            toast('OTP Not matched','success');
            return back();
        }

    }


    public function update2fa(Request $request)
    {
        // $admin = Auth::guard('admin')->user()->first(); 
        // dd($admin);
        // $status = $request->status; 
        
        // $user->enable_2fa = $status;
        // $user->save();

        $request->validate([
            'admin_id' => 'required|exists:admins,id',
            'enable_2fa' => 'required|boolean',
        ]);

        $admin_id = $request->admin_id;
        $enable_2fa = $request->enable_2fa;
        Admin::where('id' , $admin_id)->update([
            'enable_2fa'    => $enable_2fa
        ]);

        return response()->json(['status' => 'success']);
    }

    

    public function logout(Request $request){
        $action = 'Admin Logout';
        $details = Auth::guard('admin')->user()->first_name . ' logged out at ' . now();
        $this->logAdminAction($action, $details);
        Auth::guard('admin')->logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        $request->session()->flash('admin_id');
        return redirect()->route('admin.login')->with('success', 'Admin Logout successfully!');
    }
  









































}
