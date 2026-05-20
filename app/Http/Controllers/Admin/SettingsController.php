<?php

namespace App\Http\Controllers\Admin;

use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use App\Http\Controllers\Controller;
use App\Traits\AdminActionLogger;
use Illuminate\Http\Request;
use App\Models\SiteSeo;
use App\Models\SiteSetting;
use App\Models\Package;
use App\Models\Branch;
use Intervention\Image\Laravel\Facades\Image;
use Str;
use Auth;

class SettingsController extends Controller
{
    use AdminActionLogger;

    public function __construct()
    {

        $this->middleware('permission:branch-sync,admin', ['only' => ['syncBranch']]);
        $this->middleware('permission:home-sync-packages,admin', ['only' => ['syncPackages']]);
    }
    
    public function seosettings(){
        $homeseo        = SiteSeo::where('page','home')->first();
        $contactseo     = SiteSeo::where('page','contact')->first();
        $faqseo         = SiteSeo::where('page','faq')->first();
        $branchseo      = SiteSeo::where('page','branch')->first();

        return view('backend.settings.seosettings')->with(compact('homeseo','contactseo','faqseo','branchseo'));
    }

    public function homeseo(Request $request){
        if ($request->isMethod('post')) {
            $data = $request->all();

            if(!empty($data['image'])){

                if($request->hasFile('image')){
                    $image = $request->file('image');
                    $filename = time() . '.' . $image->getClientOriginalExtension();
                    $image = Image::read($image);
                    // Resize image
                    $image->resize(1200, 628, function ($constraint) {
                        $constraint->aspectRatio();
                    })->save(public_path('assets/images/seo/' . $filename));
                    $image = $filename;
                }
            }else{
                $image = $data['homeImage'];
            }

            SiteSeo::where('page','home')->update([
                'title'     => $data['title'],
                'keywords'     => $data['keywords'],
                'description'     => $data['description'],
                'image'     => $image
            ]);

            $action = 'Home Seo';
            $details = Auth::guard('admin')->user()->first_name . ' Home Seo updated at ' . now();
            $this->logAdminAction($action, $details);
            toast('Home Seo updated successfully.','success');
            return back();
        }
    }
    public function contactseo(Request $request){
        if ($request->isMethod('post')) {
            $data = $request->all();
            
            if(!empty($data['image'])){

                if($request->hasFile('image')){
                    $image = $request->file('image');
                    $filename = time() . '.' . $image->getClientOriginalExtension();
                    $image = Image::read($image);
                    // Resize image
                    $image->resize(1200, 628, function ($constraint) {
                        $constraint->aspectRatio();
                    })->save(public_path('assets/images/seo/' . $filename));
                    $image = $filename;
                }
            }else{
                $image = $data['homeImage'];
            }

            SiteSeo::where('page','contact')->update([
                'title'     => $data['title'],
                'keywords'     => $data['keywords'],
                'description'     => $data['description'],
                'image'     => $image
            ]);

            $action = 'Contact Seo';
            $details = Auth::guard('admin')->user()->first_name . ' Contact Seo Updated at ' . now();
            $this->logAdminAction($action, $details);
            toast('Contact Seo updated successfully.','success');
            return back();
        }
    }
    public function faqseo(Request $request){
        if ($request->isMethod('post')) {
            $data = $request->all();
            
            if(!empty($data['image'])){

                if($request->hasFile('image')){
                    $image = $request->file('image');
                    $filename = time() . '.' . $image->getClientOriginalExtension();
                    $image = Image::read($image);
                    // Resize image
                    $image->resize(1200, 628, function ($constraint) {
                        $constraint->aspectRatio();
                    })->save(public_path('assets/images/seo/' . $filename));
                    $image = $filename;
                }
            }else{
                $image = $data['homeImage'];
            }

            SiteSeo::where('page','faq')->update([
                'title'     => $data['title'],
                'keywords'     => $data['keywords'],
                'description'     => $data['description'],
                'image'     => $image
            ]);
            $action = 'Faq Seo';
            $details = Auth::guard('admin')->user()->first_name . ' Faq Seo Updated at ' . now();
            $this->logAdminAction($action, $details);
            toast('FAQ Seo updated successfully.','success');
            return back();
        }
    }
    public function branchseo(Request $request){
        if ($request->isMethod('post')) {
            $data = $request->all();
            
            if(!empty($data['image'])){

                if($request->hasFile('image')){
                    $image = $request->file('image');
                    $filename = time() . '.' . $image->getClientOriginalExtension();
                    $image = Image::read($image);
                    // Resize image
                    $image->resize(1200, 628, function ($constraint) {
                        $constraint->aspectRatio();
                    })->save(public_path('assets/images/seo/' . $filename));
                    $image = $filename;
                }
            }else{
                $image = $data['homeImage'];
            }

            SiteSeo::where('page','branch')->update([
                'title'     => $data['title'],
                'keywords'     => $data['keywords'],
                'description'     => $data['description'],
                'image'     => $image
            ]);
            $action = 'Branch Seo';
            $details = Auth::guard('admin')->user()->first_name . ' Branch Seo Updated at ' . now();
            $this->logAdminAction($action, $details);
            toast('Branch seo set successfully. Please check Branch Page','success');
            return back();
        }
    }
    

    public function generalsettings(){
        $data = SiteSetting::where('id',1)->first();
        return view('backend.settings.generalsettings',compact('data'));
    }

    public function generalUpdate(Request $request){

        if(!empty($request->logo)){

            $image = $request->file('logo');
            $filename = time() . '.' . $image->getClientOriginalExtension();
            $image = Image::read($image);
            // Resize image
            $image->resize(375, 295, function ($constraint) {
                $constraint->aspectRatio();
            })->save(public_path('assets/images/logo/' . $filename));
            $logo = $filename;

        }else{
            $logo = $request->old_image;
        }
        if(!empty($request->fav)){

            $image = $request->file('fav');
            $filename = time() . '.' . $image->getClientOriginalExtension();
            $image = Image::read($image);
            // Resize image
            $image->resize(32, 32, function ($constraint) {
                $constraint->aspectRatio();
            })->save(public_path('assets/images/logo/' . $filename));
            $fav = $filename;

        }else{
            $fav = $request->old_fav;
        }


        SiteSetting::where('id',1)->update([
            'name'      => $request->name,
            'email'      => $request->email,
            'phone'      => $request->phone,
            'ip_phone'      => $request->ip_phone,
            'mobile'      => $request->mobile,
            'header_number'      => $request->header_number,
            'footer_number'      => $request->footer_number,
            'addess'      => $request->addess,
            'logo'      => $logo,
            'fav'      => $fav
        ]);
        $action = 'Site Settings';
        $details = Auth::guard('admin')->user()->first_name . ' Site Settings Updated at ' . now();
        $this->logAdminAction($action, $details);
        toast('Site information updated successfully!','success');
        return back();
    }

    
    public function syncBranch(){
        $uid = rand(111111,999999);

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
            CURLOPT_URL => 'https://erp.dfnbd.net/API/get_com_info',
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
                'id' => 'All',
                'web_view' => '1',
                'status' => 'Enable',
                'limit' => '500',
            ),
        ]);

        $serviceResponse = curl_exec($serviceCurl);
        if (curl_errno($serviceCurl)) {
            throw new \Exception('CURL Error: ' . curl_error($serviceCurl));
        }
        curl_close($serviceCurl);

        $serviceData = json_decode($serviceResponse, true);

        if (!isset($serviceData['data'])) {
            throw new \Exception('Failed to get service info: ' . $serviceResponse);
        }

        //$branchIds = collect($serviceData['data'])->pluck('id')->toArray();

        foreach($serviceData['data'] as $branche){
            $branch =  Branch::where('erp_id' ,$branche['id'])->first();

            if(!$branch){
                Branch::insert([
                    'erp_id'            => $branche['id'],
                    'company_name'      => $branche['company_name'],
                    'name'              => $branche['company_name'],
                    'address'           => $branche['address'],
                    'phone'             => $branche['mobile'],
                    'email'             => $branche['email'],
                    'lat'               => $branche['lat'],
                    'lon'               => $branche['lon'],
                ]);
            }elseif($branch->erp_id == $branche['id']){
                
                Branch::where('erp_id' ,$branche['id'])->update([
                    'erp_id'            => $branche['id'],
                    'company_name'      => $branche['company_name'],
                    'name'              => $branche['company_name'],
                    'address'           => $branche['address'],
                    'phone'             => $branche['mobile'],
                    'email'             => $branche['email'],
                    'lat'               => $branche['lat'],
                    'lon'               => $branche['lon'],
                ]);
            }

        }
        //Branch::whereNotIn('erp_id', $branchIds)->delete();

        $action = 'Branch Sync';
        $details = Auth::guard('admin')->user()->first_name . ' Branch Sync Updated at ' . now();
        $this->logAdminAction($action, $details);

        toast('Branch data added to web database.','success');
        return back();
    
    }


    public function syncPackages()
    {

        $uid = rand(111111,999999);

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
                'id' => 'All',
                'web_view' => '1',
                'status' => 'Enable',
                'limit' => '100',
                'com_id' => '1'),
        ]);

        $serviceResponse = curl_exec($serviceCurl);
        if (curl_errno($serviceCurl)) {
            throw new \Exception('CURL Error: ' . curl_error($serviceCurl));
        }
        curl_close($serviceCurl);

        $serviceData = json_decode($serviceResponse, true);
        // dd($serviceData);

        if (!isset($serviceData['data'])) {
            throw new \Exception('Failed to get service info: ' . $serviceResponse);
        }

        // foreach($serviceData['data'] as $package){
        //     Package::updateOrInsert([
        //         'erp_id'            => $package['id'],
        //         'srvname'           => $package['srvname'],
        //         'descr'             => $package['descr'],
        //         'baseprice'         => $package['baseprice'],
        //         'price'             => $package['baseprice'],
        //         'name'              => $package['srvname'],
        //         'speed'             => $package['descr']
        //     ]);
        // }

        foreach ($serviceData['data'] as $package) {
            Package::updateOrCreate(

                ['erp_id' => $package['id']], 

                [
                    'srvname'   => $package['srvname'],
                    'descr'     => $package['descr'],
                    'baseprice' => $package['baseprice'],
                    'price'     => $package['baseprice'],
                    'name'      => $package['srvname'],
                    'speed'     => $package['descr'],
                ]
            );
}


        $action = 'Package Sync';
        $details = Auth::guard('admin')->user()->first_name . ' Package Sync Updated at ' . now();
        $this->logAdminAction($action, $details);

        toast('Package Added or Update to web database.','success');
        return back();
    }
    
    
























}
