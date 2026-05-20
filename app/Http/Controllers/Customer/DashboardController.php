<?php

namespace App\Http\Controllers\Customer;

use App\Http\Controllers\Controller;
use Illuminate\Pagination\LengthAwarePaginator;
use Intervention\Image\Laravel\Facades\Image;
use Illuminate\Http\Request;

use App\Models\Order;
use App\Models\ErpUser;
use App\Models\ConnectionRequest;
use App\Models\OrderDetail;
use Devfaysal\BangladeshGeocode\Models\District;
use Devfaysal\BangladeshGeocode\Models\Upazila;
use Illuminate\Support\Facades\Session;
use App\Models\User;
use App\Models\Package;
use Http;
use Auth;
use Alert;
use Log;
use Cache;


class DashboardController extends Controller
{
    public function dashboard(Request $request){
        
        return view('users.dashboard');
    }

    public function orders(){
        $user       = Auth::user();
        $orders     = Order::where('customer_id',$user->id)->orderBy('id','desc')->get();

        return view('users.orders',compact('orders'));
        
        
    }

    public function orderDetails($invoice){
        $user       = Auth::user();
        $order      = Order::where('invoice_id',$invoice)->first();

        $orderDetails = OrderDetail::where('order_id' , $order->id)->get();


        return view('users.ordersDetails',compact('order' ,'orderDetails'));
    }

    public function profile(){
        $user_id = Auth::user()->id;
        $user = User::where('id' , $user_id)->first();
        $districts = District::orderBy('name')->get();
        $upazilas = Upazila::orderBy('name')->get();
        return view('users.profile',compact('districts' , 'user' , 'upazilas'));
    }

    public function updateProfile(Request $request){
        $user_id = Auth::user()->id;

        //dd($request->all());

        $user = User::find(Auth::id());

        if($request->hasFile('picture')){

            $image = $request->file('picture');
            $filename = time() . '.' . $image->getClientOriginalExtension();
            $image = Image::read($image);
            // Resize image
            $image->resize(60, 60, function ($constraint) {
                $constraint->aspectRatio();
            })->save(public_path('assets/images/user/' . $filename));
            $user->picture = $filename;
        }
    
        $user->name = $request->name;
        $user->email = $request->email;
        $user->district = $request->district;
        $user->upazila = $request->upazila;
        $user->address = $request->address;
    
        $user->save();
    
        toast('User profile updated successfully!', 'success');
        return back();
    }
    

    public function changepass(){
         $user_id = Auth::user()->id;

        return view('users.changepass',compact('user_id'));
    }




    public function orderInvoice($invoice){
        $order = Order::where('invoice_id',$invoice)->first();

        $cartItems = OrderDetail::where('order_id' , $order->id)->get();
        return view('fontend.checkout.invoice',compact('order' ,'cartItems'));
    }


    public function addisp(Request $request){
        if ($request->session()->has('user_name')) {
            $userInfo = $request->session()->get('user_name');
        } else {
            $userInfo = 'Guest'; // Default value
        }
        $wifiusers = ErpUser::where('user_id',Auth::user()->id)->orderBy('id' ,'DESC')->get();
        $deleted_ids = ErpUser::onlyTrashed()->where('user_id',Auth::user()->id)->get();

        return view('users.wifiusers.addisp',compact('userInfo','wifiusers','deleted_ids'));
    }

    public function removeisp($client_id , $user_id){

        ErpUser::where(['client_id' => $client_id , 'user_id' => $user_id])->delete();

        return back();
    }

    public function restoreisp($client_id){
        $user_id = Auth::user()->id;
        ErpUser::withTrashed()->where(['client_id' => $client_id , 'user_id' => $user_id])->restore();
        return back();
    }

    public function forcedelisp($client_id){
        $user_id = Auth::user()->id;
        ErpUser::withTrashed()->where(['client_id' => $client_id , 'user_id' => $user_id])->forceDelete();
        toast('Delete this account permanently successfully!', 'success');
        return back();
    }

    public function saveisp(Request $request){
        $request->validate([
            'user_name' => 'required|string',
            'password'  => 'required|string',
        ]);
    
        $uid = rand(111111, 999999);
    
        // Step 1: Get the Bearer Token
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
    
        // Step 2: Authenticate User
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
            toast('Failed to authenticate user.','success');    
            return back();
        }
        curl_close($userCurl);
    
        $userData = json_decode($userResponse, true);
        if (empty($userData) || !isset($userData['data']) || empty($userData['data'])) {
            Alert::error('Invalid ERP credentials.','Please check your username and password.');
            return back()->with('error', 'Invalid ERP credentials.');
        }
        // if ($userData['status'] !== 'active') {
        //     Alert::error('Invalid ERP credentials.','Please check your username and password.');    
        //     return back()->with('error', 'Invalid ERP credentials.');
        // }
        $clientId = $userData['data'][0]['id'];

        $checkuser = ErpUser::where('client_id', $clientId)
            ->where('user_id', Auth::user()->id)
            ->first();
        
        if ($checkuser) {
            // Already exists, don't insert again
            Alert::success('Thank you for your Patience','ID "'. $request->user_name .'" already added. Please try with another ID' )    
            ->autoClose(2000)
            ->timerProgressBar() 
            ->showConfirmButton(false); 
            return back()->with('info', 'ERP user already exists.');
        }
        
        // Create new entry since it doesn't exist
        $internetinfo = new ErpUser;
        $internetinfo->client_id = $clientId;
        $internetinfo->user_id = Auth::user()->id;
        $internetinfo->user_name = $userData['data'][0]['user_name'] ?? null;
        $internetinfo->name = $userData['data'][0]['name'] ?? null;
        $internetinfo->package = $userData['data'][0]['package'] ?? null;
        $internetinfo->com_id = $userData['data'][0]['com_id'] ?? null;
        $internetinfo->remember_token = $bearerToken;
        $internetinfo->save();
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
            'client_id' => $clientId,
            'com_id' => $userData['data'][0]['com_id'] ?? null,
            'name' => $userData['data'][0]['name'] ?? null,
            'mobile' => $userData['data'][0]['mobile'] ?? null
        ]);
        
        //toast('Your information was added successfully!', 'success');
        Alert::success($request->user_name.' added successfully!.')->autoClose(2000);
        return back();

        
    }

    public function viewisp(Request $request){
        $user_id = Auth::user()->id;
        $wifiuser = ErpUser::where('user_id',Auth::user()->id)->first();

        $uid = rand(111111, 999999);
        $client_id = $request->session()->get('client_id');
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
            toast('Failed to connect ! please wait.','success'); 
            return back()->with('error', 'Failed to get Bearer Token.');
                        
            
        }
        curl_close($tokenCurl);
    
        $tokenData = json_decode($tokenResponse, true);
        $bearerToken = $tokenData['data']['token'] ?? null;

        if (!$bearerToken) {
            Log::error('Bearer Token Error: ' . $tokenResponse);
            return back()->with('error', 'Invalid Bearer Token response.');
        }
    
        // Step 2: Authenticate User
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
                'client_id' => $client_id
            ],
        ]);
    
        $userResponse = curl_exec($userCurl);

        if (curl_errno($userCurl)) {
            Log::error('CURL Error: ' . curl_error($userCurl));
            toast('Failed to authenticate user.','success');    
            return back();
        }
        curl_close($userCurl);
        $userData = json_decode($userResponse, true);
        // dd($userData);

        // graph 
        $graphCurl = curl_init();
        curl_setopt_array($graphCurl, [
            CURLOPT_URL => 'https://erp.dfnbd.net/API/get_client_graphs',
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_POST => true,
            CURLOPT_HTTPHEADER => [
                'Authorization: Bearer ' . $bearerToken,
            ],
            CURLOPT_POSTFIELDS => [
                'uid'       => $uid,
                'client_id' => $client_id
            ],
        ]);
    
        $graphResponse = curl_exec($graphCurl);

        if (curl_errno($graphCurl)) {
            Log::error('CURL Error: ' . curl_error($graphCurl));
            toast('Failed to authenticate graph.','success');    
            return back();
        }
        curl_close($graphCurl);
        $graphData = json_decode($graphResponse, true);
        // dd($graphData);
        // graph 

        // radious data
        $radiousCurl = curl_init();
        curl_setopt_array($radiousCurl, [
            CURLOPT_URL => 'https://erp.dfnbd.net/API/get_traffic_data',
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_POST => true,
            CURLOPT_HTTPHEADER => [
                'Authorization: Bearer ' . $bearerToken,
            ],
            CURLOPT_POSTFIELDS => [
                'uid'       => $uid,
                'username' => $userData['data']['0']['user_name'] ?? null,
                // 'com_id'    => $userData['data']['0']['com_id'] ?? null,
            ],
        ]);
    
        $radiousResponse = curl_exec($radiousCurl);

        if (curl_errno($radiousCurl)) {
            Log::error('CURL Error: ' . curl_error($radiousCurl));
            toast('Failed to authenticate radiousData.','success');    
            return back();
        }
        curl_close($radiousCurl);
        $radiousData = json_decode($radiousResponse, true);
        //  dd($radiousData);
        // radious data

            // Fetch payment history
    $paidbillCurl = curl_init();
    curl_setopt_array($paidbillCurl, [
        CURLOPT_URL => 'https://erp.dfnbd.net/API/get_paid_bill',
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

    $billResponse = curl_exec($paidbillCurl);
    if (curl_errno($paidbillCurl)) {
        throw new \Exception('CURL Error: ' . curl_error($paidbillCurl));
    }
    curl_close($paidbillCurl);

    $billData = json_decode($billResponse, true);
    $bills = $billData['data'] ?? [];
    
// dd($billData);
    
    // Get last 5 bills
    $lastFiveBills = array_slice($bills, -3);
    $packages = Package::all();

        return view('users.wifiusers.isplist',compact('userData','client_id' ,'lastFiveBills','packages','graphData','radiousData'));
    }




    public function paymentHistory(Request $request)
    {
        $uid = rand(111111, 999999);
        $client_id = $request->session()->get('client_id');
    
        // Generate a unique cache key based on the client ID
        $cacheKey = 'payment_history_' . $client_id;
    
        // Check if the data is already in the cache
        if (Cache::has($cacheKey)) {
            // Retrieve the data from the cache
            $bills = Cache::get($cacheKey);
        } else {
            // Fetch bearer token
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
                 toast('Failed to connect ! please wait.','success'); 
                return back()->with('error', 'Failed to get Bearer Token.');
            }
            curl_close($tokenCurl);
    
            $tokenData = json_decode($tokenResponse, true);
            $bearerToken = $tokenData['data']['token'] ?? null;
    
            if (!$bearerToken) {
                Log::error('Bearer Token Error: ' . $tokenResponse);
                return back()->with('error', 'Invalid Bearer Token response.');
            }
    
            // Fetch payment history
            $paidbillCurl = curl_init();
            curl_setopt_array($paidbillCurl, [
                CURLOPT_URL => 'https://erp.dfnbd.net/API/get_paid_bill',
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
    
            $billResponse = curl_exec($paidbillCurl);
            if (curl_errno($paidbillCurl)) {
                throw new \Exception('CURL Error: ' . curl_error($paidbillCurl));
            }
            curl_close($paidbillCurl);
    
            $billData = json_decode($billResponse, true);
            $bills = $billData['data'] ?? [];

            // Store the data in the cache for 60 minutes (you can adjust the time as needed)
            Cache::put($cacheKey, $bills, 60);
        }
    
        // Paginate the bills
        $page = $request->get('page', 1); // Get the current page from the request
        $perPage = 10; // Number of items per page
        $offset = ($page - 1) * $perPage;
    
        $paginatedBills = new LengthAwarePaginator(
            array_slice($bills, $offset, $perPage), // Items for the current page
            count($bills), // Total number of items
            $perPage, // Items per page
            $page, // Current page
            ['path' => $request->url(), 'query' => $request->query()] // Additional options
        );
    
        return view('users.paymentHistory')->with(compact('bills', 'paginatedBills'));
    }
    

    public function changeInternet(Request $request , $id){

        Session::flash('previous_session', Session::all());
        $setUser = ErpUser::where('client_id',$id)->first();
        $uid = rand(111111, 999999);
        $client_id = $setUser->client_id;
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

        $clientCurl = curl_init();
        curl_setopt_array($clientCurl, [
            CURLOPT_URL => 'https://erp.dfnbd.net/API/add_client_use_log',
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_POST => true,
            CURLOPT_HTTPHEADER => [
                'Authorization: Bearer ' . $bearerToken,
            ],
            CURLOPT_POSTFIELDS => [
                'uid'       => $uid,
                'client_id' => $client_id,
                'agent'     => $request->header('User-Agent'),
                'ip'        => $request->ip(),
                'type'        => 1,
            ],
        ]);
    
        $clientResponse = curl_exec($clientCurl);
        $client = json_decode($clientResponse, true);
        if (curl_errno($clientCurl)) {
            throw new \Exception('CURL Error: ' . curl_error($clientCurl));
        }
        curl_close($clientCurl);

        Session::put([
            'user_name' => $setUser->user_name,
            'client_id' => $setUser->client_id,
            'name' => $setUser->name,
            'com_id' =>  $setUser->com_id,
            // 'userpic' =>  $client['data']['0']['userpic_1'] ?? null,
        ]);
        Alert::success('Success',' Account '.$setUser->user_name .' switched as Default');

        //toast('Now you are using '.$setUser->user_name,' success');    

        return back();
    }

        
    public function instantR(Request $request , $id){

        Session::flash('previous_session', Session::all());
        $setUser = ErpUser::where('client_id',$id)->first();
        Session::put([
            'user_name' => $setUser->user_name,
            'client_id' => $setUser->client_id,
            'name' => $setUser->name,
            'com_id' =>  $setUser->com_id
        ]);
        Session::flash('show_payment', true);

        return redirect()->route('user.viewisp')->with([
            'show_payment' => true,
            'success' => 'Your ticket has been closed successfully'
        ]);
    }

    



    // public function billpay(Request $request)
    // {
    //     $uid = rand(111111, 999999);
    //     $client_id = $request->session()->get('client_id');
    
    //     $tokenCurl = curl_init();
    //     curl_setopt_array($tokenCurl, [
    //         CURLOPT_URL => 'https://erp.dfnbd.net/API/getBearerToken',
    //         CURLOPT_RETURNTRANSFER => true,
    //         CURLOPT_POST => true,
    //         CURLOPT_HTTPHEADER => [
    //             'username: DHAKAFIBERNET',
    //             'password: D@1ha9KfB5eRm3',
    //         ],
    //         CURLOPT_POSTFIELDS => http_build_query([
    //             'app_key'    => '2je9aum2gscng80lpur07me6v2',
    //             'app_secret' => '35r36iil5nm6q5m9hiad4dv12hb1roj3qdj6pe6rostbf8p9rfc',
    //             'com_id'     => '1',
    //             'uid'        => $uid,
    //         ]),
    //     ]);
    
    //     $tokenResponse = curl_exec($tokenCurl);
    //     if (curl_errno($tokenCurl)) {
    //         Log::error('CURL Error: ' . curl_error($tokenCurl));
    //         curl_close($tokenCurl);
    //         return back()->with('error', 'Failed to get Bearer Token.');
    //     }
    //     curl_close($tokenCurl);
    
    //     $tokenData = json_decode($tokenResponse, true);
    //     $bearerToken = $tokenData['data']['token'] ?? null;
    
    //     if (!$bearerToken) {
    //         Log::error('Bearer Token Error: ' . $tokenResponse);
    //         return back()->with('error', 'Invalid Bearer Token response.');
    //     }
    
    //     $bkashpayCurl = curl_init();
    //     curl_setopt_array($bkashpayCurl, [
    //         CURLOPT_URL => 'https://erp.dfnbd.net/API/bkash_pay',
    //         CURLOPT_RETURNTRANSFER => true,
    //         CURLOPT_POST => true,
    //         CURLOPT_HTTPHEADER => [
    //             'Authorization: Bearer ' . $bearerToken,
    //         ],
    //         CURLOPT_POSTFIELDS => http_build_query([
    //             'uid'       => $uid,
    //             'com_id'    => 1,
    //             'client_id' => $client_id,
    //         ]),
    //     ]);
    
    //     $bkashpayResponse = curl_exec($bkashpayCurl);
    //     if (curl_errno($bkashpayCurl)) {
    //         Log::error('CURL Error: ' . curl_error($bkashpayCurl));
    //         curl_close($bkashpayCurl);
    //         return back()->with('error', 'bKash payment request failed.');
    //     }
    //     curl_close($bkashpayCurl);
    
    //     $bkashData = json_decode($bkashpayResponse, true);
        
    //     if (!isset($bkashData['status']) || $bkashData['status'] !== 'success') {
    //         Log::error('bKash Payment Error: ' . $bkashpayResponse);
    //         return back()->with('error', 'bKash payment failed.');
    //     }
    
    //     return back()->with('success', 'bKash payment successful.');
    // }
     



    public function billpay(Request $request)
    {
        $response = Http::post('https://erp.dfnbd.net/API/bkash_pay', $request->client_id);
    
        if ($response->successful()) {
            return view('users.payment.success')->with('data', $response->json());
        } else {
            return view('users.payment.error')->with([
                'message' => 'Payment request failed',
                'error' => $response->body(),
            ]);
        }
    }
    
    public function get_traffic_data(Request $request){
        $uid = rand(111111, 999999);
        $username = $request->session()->get('user_name');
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
             toast('Failed to connect ! please wait.','success'); 
            return back()->with('error', 'Failed to get Bearer Token.');
        }
        curl_close($tokenCurl);
    
        $tokenData = json_decode($tokenResponse, true);
        $bearerToken = $tokenData['data']['token'] ?? null;

        if (!$bearerToken) {
            Log::error('Bearer Token Error: ' . $tokenResponse);
            return back()->with('error', 'Invalid Bearer Token response.');
        }
    
        $trafficCurl = curl_init();
        curl_setopt_array($trafficCurl, [
            CURLOPT_URL => 'https://erp.dfnbd.net/API/get_traffic_data',
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_POST => true,
            CURLOPT_HTTPHEADER => [
                'Authorization: Bearer ' . $bearerToken,
            ],
            CURLOPT_POSTFIELDS => [
                'uid'       => $uid,
                'username' => $username
            ],
        ]);
    
        $trafficResponse = curl_exec($trafficCurl);

        if (curl_errno($trafficCurl)) {
            Log::error('CURL Error: ' . curl_error($trafficCurl));
            toast('Failed to get traffic data.','success');    
            return back();
        }
        curl_close($trafficCurl);
    
        return $trafficData = json_decode($trafficResponse, true);


    }


    public function getPaymentHistoryData(Request $request){
        $uid = rand(111111, 999999);
        $client_id = $request->session()->get('client_id');
    
        // Fetch bearer token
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
             toast('Failed to connect ! please wait.','success'); 
            return back()->with('error', 'Failed to get Bearer Token.');
        }
        curl_close($tokenCurl);
    
        $tokenData = json_decode($tokenResponse, true);
        $bearerToken = $tokenData['data']['token'] ?? null;
    
        if (!$bearerToken) {
            Log::error('Bearer Token Error: ' . $tokenResponse);
            return back()->with('error', 'Invalid Bearer Token response.');
        }
    
        // Fetch payment history
        $paidbillCurl = curl_init();
        curl_setopt_array($paidbillCurl, [
            CURLOPT_URL => 'https://erp.dfnbd.net/API/get_paid_bill',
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
    
        $billResponse = curl_exec($paidbillCurl);
        if (curl_errno($paidbillCurl)) {
            throw new \Exception('CURL Error: ' . curl_error($paidbillCurl));
        }
        curl_close($paidbillCurl);
    
        $billData = json_decode($billResponse, true);
        $bills = $billData['data'] ?? []; 
    
        // Paginate the bills
        $page = $request->get('page', 1); // Get the current page from the request
        $perPage = 10; // Number of items per page
        $offset = ($page - 1) * $perPage;

        $paginatedBills = new LengthAwarePaginator(
            array_slice($bills, $offset, $perPage), // Items for the current page
            count($bills), // Total number of items
            $perPage, // Items per page
            $page, // Current page
            ['path' => $request->url(), 'query' => $request->query()] // Additional options
        );

        // Return JSON response for AJAX
        return response()->json([
            'billData' => $paginatedBills->items(),
            'pagination' => (string) $paginatedBills->links(),
        ]);
    }
    

    public function feedback(Request $request,$id){
        $uid = rand(111111, 999999);
        $client_id = $request->session()->get('client_id');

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
             toast('Failed to connect ! please wait.','success'); 
            return back()->with('error', 'Failed to get Bearer Token.');
        }
        curl_close($tokenCurl);
    
        $tokenData = json_decode($tokenResponse, true);
        $bearerToken = $tokenData['data']['token'] ?? null;

        if (!$bearerToken) {
            Log::error('Bearer Token Error: ' . $tokenResponse);
            return back()->with('error', 'Invalid Bearer Token response.');
        }

        $ticketsCurl = curl_init();
        curl_setopt_array($ticketsCurl, [
            CURLOPT_URL => 'https://erp.dfnbd.net/API/get_client_complains',
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_POST => true,
            CURLOPT_HTTPHEADER => [
                'Authorization: Bearer ' . $bearerToken,
            ],
            CURLOPT_POSTFIELDS => [
                'uid'       => $uid,
                'client_id' => $client_id,
                'id' => $id,
            ],
        ]);
    
        $ticketsResponse = curl_exec($ticketsCurl);

        if (curl_errno($ticketsCurl)) {
            throw new \Exception('CURL Error: ' . curl_error($ticketsCurl));
        }
        curl_close($ticketsCurl);

        $ticketsData =  json_decode($ticketsResponse, true);
        // dd($ticketsData);
        $replyCurl = curl_init();
        curl_setopt_array($replyCurl, [
            CURLOPT_URL => 'https://erp.dfnbd.net/API/get_notes_by_client_id',
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_POST => true,
            CURLOPT_HTTPHEADER => [
                'Authorization: Bearer ' . $bearerToken,
            ],
            CURLOPT_POSTFIELDS => [
                'uid'       => $uid,
                'ticket_id' => $id
            ],
        ]);
    
        $replyResponse = curl_exec($replyCurl);

        if (curl_errno($replyCurl)) {
            throw new \Exception('CURL Error: ' . curl_error($replyCurl));
        }
        curl_close($replyCurl);

        $replyData =  json_decode($replyResponse, true);
        return view('fontend.feedback',compact('ticketsData','replyData'));
    }

    public function paymentInvoice($bill_id , $paid , $pay_date , $receipt = null , $expiration = null , $sys_date ){

        return view('users.paymentInvoice',compact('sys_date' , 'bill_id' , 'paid' , 'pay_date' ,'receipt' , 'expiration' ));
    }
       

    public function mystatement(Request $request){

        $uid = rand(111111, 999999);
        $client_id = $request->session()->get('client_id');
    
        // Fetch bearer token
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
             toast('Failed to connect ! please wait.','success'); 
            return back()->with('error', 'Failed to get Bearer Token.');
        }
        curl_close($tokenCurl);
    
        $tokenData = json_decode($tokenResponse, true);
        $bearerToken = $tokenData['data']['token'] ?? null;
    
        if (!$bearerToken) {
            Log::error('Bearer Token Error: ' . $tokenResponse);
            return back()->with('error', 'Invalid Bearer Token response.');
        }
    
        // Fetch payment history
        $statementCurl = curl_init();
        curl_setopt_array($statementCurl, [
            CURLOPT_URL => 'https://erp.dfnbd.net/API/get_client_bill_statement',
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_POST => true,
            CURLOPT_HTTPHEADER => [
                'Authorization: Bearer ' . $bearerToken,
            ],
            CURLOPT_POSTFIELDS => [
                'uid'       => $uid,
                'client_id' => $client_id,
                'start_date' => $request->start_date,
                'end_date' => $request->end_date
            ],
        ]);
    
        $statementResponse = curl_exec($statementCurl);
        if (curl_errno($statementCurl)) {
            throw new \Exception('CURL Error: ' . curl_error($statementCurl));
        }
        curl_close($statementCurl);
        $statementData = json_decode($statementResponse, true);
        $statements = $statementData['data'] ?? [];

        $user_id = Auth::user()->id;
        $user = User::where('id' , $user_id)->first();
        return view('users.payment.mystatement',compact('user' , 'statements' , 'statementData'));   
    }


    public function viewprofile(Request $request, $id)
    {
        $user = Auth::user();
        if (!$user) {
            return redirect()->back()->with('error', 'User not authenticated.');
        }
    
        $wifiusers = ErpUser::where('user_id', $user->id)->where('client_id', $id)->get();
        // Check if user is not found (empty collection)
        if (count($wifiusers) == 0) {
            return back()->with('error', 'Invalid ERP Profile.');
            
        } else {
            $uid = rand(111111, 999999);
            $client_id = $id;
    
            // Get Bearer Token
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
                toast('Failed to connect ! please wait.','success'); 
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
                    'client_id' => $client_id
                ],
            ]);
    
            $userResponse = curl_exec($userCurl);
    
            if (curl_errno($userCurl)) {
                Log::error('CURL Error: ' . curl_error($userCurl));
                return back()->with('error', 'Failed to authenticate user.');
            }
            curl_close($userCurl);
            $userData = json_decode($userResponse, true);
    
            if (!isset($userData['data']) || !is_array($userData['data']) || count($userData['data']) == 0) {
                return back()->with('error', 'Invalid ERP credentials.');
            } else {
                return view('users.wifiusers.viewprofile', compact('user', 'userData'));
            }
        }
    }
    
    public function murequests(){

        $myrequests = ConnectionRequest::where('user_id',Auth::user()->id)->orderBy('id' ,'DESC')->get();
        // dd($myrequests);
        return view('users.wifiusers.myrequests')->with(compact('myrequests'));
    }


    public function myoffers(){
        $myoffers = ConnectionRequest::where('user_id',Auth::user()->id)->where('status' , 1)->orderBy('id' ,'DESC')->get();
        return redirect()->route('user.viewisp')->with([
            'show_offers' => true,
        ]); 
    }

    public function referral(){
        return view('users.referral');
    }



    public function send_mail_otp(Request $request){

        $uid = rand(111111, 999999);


        // Get Bearer Token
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
            toast('Failed to connect ! please wait.','success'); 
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
        $mailotpCurl = curl_init();
        curl_setopt_array($mailotpCurl, [
            CURLOPT_URL => 'https://erp.dfnbd.net/API/send_mail_verifiction_otp',
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_POST => true,
            CURLOPT_HTTPHEADER => [
                'Authorization: Bearer ' . $bearerToken,
            ],
            CURLOPT_POSTFIELDS => [
                'uid'       => $uid,
                'id' => $request->client_id,
                'email' => $request->email,
                'com_id' => $request->com_id
            ],
        ]);

        $userResponse = curl_exec($mailotpCurl);

        if (curl_errno($mailotpCurl)) {
            Log::error('CURL Error: ' . curl_error($mailotpCurl));
            return back()->with('error', 'Failed to authenticate user.');
        }
        curl_close($mailotpCurl);

        return response()->json([
            'status' => true,
            'message' => 'OTP sent successfully'
        ]);
    }


  public function verify_mail_otp(Request $request){
    
    $uid = rand(111111, 999999);
    
    $client_id = $request->client_id;
    $otp = $request->otp;




    // Get Bearer Token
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
        return back()->with('error', 'Failed to connect! Please wait.');
    }
    curl_close($tokenCurl);

    $tokenData = json_decode($tokenResponse, true);
    $bearerToken = $tokenData['data']['token'] ?? null;

    if (!$bearerToken) {
        Log::error('Bearer Token Error: ' . $tokenResponse);
        return back()->with('error', 'Invalid Bearer Token response.');
    }

    $mailotpCurl = curl_init();
    curl_setopt_array($mailotpCurl, [
        CURLOPT_URL => 'https://erp.dfnbd.net/API/get_mail_verifiction_otp',
        CURLOPT_RETURNTRANSFER => true,
        CURLOPT_POST => true,
        CURLOPT_HTTPHEADER => [
            'Authorization: Bearer ' . $bearerToken,
        ],
        CURLOPT_POSTFIELDS => [
            'uid' => $uid,
            'id' => $client_id,
        ],
    ]);

    $mailResponse = curl_exec($mailotpCurl);

    if (curl_errno($mailotpCurl)) {
        Log::error('CURL Error: ' . curl_error($mailotpCurl));
        return back()->with('error', 'Failed to verify OTP.');
    }
    curl_close($mailotpCurl);

    $otpData = json_decode($mailResponse, true);

    if (!$otpData || !isset($otpData['status']) || $otpData['status'] != 200) {
        return response()->json([
            'status' => false,
            'message' => 'Invalid response from OTP verification service.'
        ]);
    }

    $apiOtp = $otpData['data'] ?? null;



    if ($apiOtp == $otp) {

        $updateotpCurl = curl_init();
        curl_setopt_array($updateotpCurl, [
            CURLOPT_URL => 'https://erp.dfnbd.net/API/mail_verified',
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_POST => true,
            CURLOPT_HTTPHEADER => [
                'Authorization: Bearer ' . $bearerToken,
            ],
            CURLOPT_POSTFIELDS => [
                'uid' => $uid,
                'id' => $client_id,
            ],
        ]);

        $updateResponse = curl_exec($updateotpCurl);

        if (curl_errno($updateotpCurl)) {
            Log::error('CURL Error: ' . curl_error($updateotpCurl));
            return response()->json([
                'status' => false,
                'message' => 'OTP verified but failed to update verification status.'
            ]);
        }
        curl_close($updateotpCurl);

        $updateData = json_decode($updateResponse, true);

        return response()->json([
            'status' => true,
            'message' => 'OTP verified successfully',
            'data' => $otpData
        ]);
        
    } else {
        return response()->json([
            'status' => false,
            'message' => 'Invalid OTP OTP',
            'data' => $otpData
        ]);
    }
}









    public function logout(Request $request){
        Auth::guard('web')->logout();
        //Session::flush();
        return redirect('/')->with('success', 'Logout successfully!');
    }



}
