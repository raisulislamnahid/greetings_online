<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\Http;
use App\Notifications\OrderCreatedNotification;
use Illuminate\Support\Facades\Notification;
use App\Notifications\ConnectionReqNotification;
use App\Notifications\QuotationRequest;
use App\Rules\Recaptcha;
use Illuminate\Http\Request;
use App\Models\Faq;
use App\Models\Blog;
use App\Models\BlogCategory;
use App\Models\FaqCategory;
use App\Models\Package;
use App\Models\PackageCategory;
use App\Models\BoardDirector;
use App\Models\ConnectionRequest;
use App\Models\Quotation;
use App\Models\ContactNumber;
use App\Models\ContactMessage;
use App\Models\ApplyJob;
use App\Models\Service;
use App\Models\Branch;
use App\Models\Admin;
use App\Models\Page;
use App\Models\Career;
use App\Models\Banner;
use App\Models\Client;
use Illuminate\Support\Facades\DB;
use Devfaysal\BangladeshGeocode\Models\District;
use Cache;
use Alert;

class IndexController extends Controller
{
    
    public function index_old()
    {

        $packageCacheKey = 'home_packages_type_';
        $bannerCacheKey = 'home_banners_status_';
    
        if (Cache::has($packageCacheKey)) {
            $get_data = Cache::get($packageCacheKey);
        } else {
            $get_data = Package::where('type', 1)->paginate(4);
            Cache::put($packageCacheKey, $get_data, 60);
        }

        if (Cache::has($bannerCacheKey)) {
            $banners = Cache::get($bannerCacheKey);
        } else {
            $banners = Banner::where('status', 1)->get();
            Cache::put($bannerCacheKey, $banners, 60);
        }
        $latestBlog = Blog::latest()->first(); 
        $nextTwoBlogs = Blog::latest()->skip(1)->take(2)->get();
        $anotherBlog = Blog::latest()->skip(3)->take(1)->first(); 
        $faqs = Faq::limit(4)->get();

        return view('fontend.index')->with(compact('get_data', 'banners','latestBlog', 'nextTwoBlogs' , 'anotherBlog','faqs'));
    }

    public function index()
{

    $packageCacheKey = 'home_packages_type_1';
    $bannerCacheKey = 'home_banners_status_1';
    
    // Use remember() for cleaner caching
    $get_data = Cache::remember($packageCacheKey, 60, function () {
        return Package::where('type', 1)
            ->select('id', 'name', 'speed_mode', 'connection_media', 'connection_charge', 'speed', 'price')
            ->limit(3) // Use limit instead of paginate for homepage
            ->get();
    });

    $banners = Cache::remember($bannerCacheKey, 60, function () {
        return Banner::where('status', 1)
            ->select('id', 'title', 'image')
            ->get();
    });

    // Optimize blog queries
    $latestBlog = Cache::remember('latest_blog', 300, function () {
        return Blog::where('status', 1)->latest()
            ->select('id', 'title', 'slug', 'image', 'published_at', 'views')
            ->first();
    });

    $nextTwoBlogs = Cache::remember('next_two_blogs', 300, function () {
        return Blog::where('status', 1)->latest()
            ->skip(1)
            ->take(2)
            ->select('id', 'title', 'slug', 'image', 'published_at', 'views')
            ->get();
    });

    $anotherBlog = Cache::remember('another_blog', 300, function () {
        return Blog::where('status', 1)->latest()
            ->skip(3)
            ->take(1)
            ->select('id', 'title', 'slug', 'image', 'published_at', 'views')
            ->first();
    });

    $faqs = Cache::remember('faqs_home', 300, function () {
        return Faq::where('status', 1)->limit(4)
            ->select('question', 'answer')
            ->get();
    });

    return view('fontend.index', compact(
        'get_data', 
        'banners', 
        'latestBlog', 
        'nextTwoBlogs', 
        'anotherBlog', 
        'faqs'
    ));
}

    public function faqlist() {
        $questions = Faq::where('status', 1)->get();

        $questions->transform(function ($faq) {
            $faq->translation = $faq->translations->where('locale', app()->getLocale())->first();
            return $faq;
        });
        $categories = FaqCategory::orderBy('id', 'desc')->get();
        return view('fontend.faq.faqlist')->with(compact('questions', 'categories'));
    }
    
    public function faqdetails($slug) {
        $question = Faq::where('slug', $slug)->first();
        if (!$question) {
            abort(404);  
        }
    
        $question->translation = $question->translations->where('locale', app()->getLocale())->first();
        $categories = FaqCategory::orderBy('id', 'desc')->get();
        $related_ques = Faq::where('category_id', $question->category_id)
                   ->where('id', '!=', $question->id)
                   ->get();

        return view('fontend.faq.faqdetails')->with(compact('question', 'categories','related_ques'));
    }
       
    public function blogs()
    {

        $categories = BlogCategory::get();

        $blogs = Blog::orderBy('id', 'desc')
            ->where('status', 1)
            ->where('published_at', '<', now())
            ->paginate(6);
        $blogs->getCollection()->transform(function ($blog) {
            $blog->translation = $blog->translations->where('locale', app()->getLocale())->first();
            return $blog;
        });
        $selected_blogs = Blog::orderBy('id', 'desc')
            ->where('status', 1)
            ->where('published_at', '<', now())
            ->where('featured', 1)
            ->paginate(4);

        $selected_blogs->getCollection()->transform(function ($blog) {
            $blog->translation = $blog->translations->where('locale', app()->getLocale())->first();
            return $blog;
        });
    
        return view('fontend.blog.blogs', compact('blogs', 'categories', 'selected_blogs'));
    }
    public function catblog($slug){
        $category       = BlogCategory::where('slug',$slug)->first();
        $categories     = BlogCategory::get();
        $blogs          = Blog::orderBy('id','desc')
        ->where('category' ,$category->id)
        ->where('status' ,1)
        ->where('published_at' ,'<', now())
        ->paginate(8);
        $blogs->getCollection()->transform(function ($blog) {
            $blog->translation = $blog->translations->where('locale', app()->getLocale())->first();
            return $blog;
        });
        $selected_blogs = Blog::orderBy('id','desc')->where('status' ,1)
        ->where('published_at' ,'<', now())
        ->where('featured' , 1)
        ->paginate(2);
        $selected_blogs->getCollection()->transform(function ($blog) {
            $blog->translation = $blog->translations->where('locale', app()->getLocale())->first();
            return $blog;
        });
        return view('fontend.blog.catblogs')->with(compact('blogs','categories','selected_blogs','category'));
    }  
    public function blogdetails($slug){

        $catrgories = BlogCategory::get();
        $data = Blog::where('slug',$slug)->firstOrFail();

        $translation = $data->translations->where('locale', app()->getLocale())->first();

        if (!$translation) {
            abort(404, 'Translation not found');
        }

        $blogs = Blog::where('id' , '!=' ,$data->id)->where('category' , $data->category)->paginate(2);
        Blog::where('id',$data->id)->update([
            'views' => $data->views +1
        ]);

        $selected_blogs = Blog::orderBy('id','desc')->where('status' ,1)
        ->where('published_at' ,'<', now())
        ->where('featured' , 1)
        ->paginate(2);

        // $selected_blogs->getCollection()->transform(function ($blog) {
        //     $blog->translation = $blog->translations->where('locale', app()->getLocale())->first();
        //     return $blog;
        // });

        return view('fontend.blog.blogdetails')->with(compact('data','catrgories','selected_blogs','blogs','translation'));
    }  

    public function boarddirector(){
        $directors = BoardDirector::get();
        $chairman_message = BoardDirector::where('designation','Chairman')->first();
        return view('fontend.inhouse.boarddirector')->with(compact('directors','chairman_message'));
    }
    public function directorDetails($slug){
        $director = BoardDirector::where('slug',$slug)->first();
        $chairman_message = BoardDirector::where('designation','Chairman')->first();
        return view('fontend.inhouse.directorDetails')->with(compact('director','chairman_message'));
    }
    public function chairmanLetter(){

        $chairman_message = BoardDirector::where('designation','Chairman')->first();
        return view('fontend.inhouse.chairmanLetter')->with(compact('chairman_message'));
    }
    
    public function packages($slug)
    {
        // Generate cache keys
        $typeCacheKey = 'package_category_' . $slug;
        $packagesCacheKey = 'packages_type_' . $slug;
        $categoriesCacheKey = 'package_categories';
        $numbersCacheKey = 'contact_numbers_' . $slug;
    
        // Step 1: Fetch package category data (with caching)
        if (Cache::has($typeCacheKey)) {
            // Retrieve the package category from the cache
            $type = Cache::get($typeCacheKey);
        } else {
            // Fetch the package category from the database
            $type = PackageCategory::where('slug', $slug)->first();
            if (!$type) {
                return redirect()->route('home.index');
            }
            // Cache the package category for 60 minutes (adjust as needed)
            Cache::put($typeCacheKey, $type, 60);
        }
    
        // Step 2: Fetch packages data (with caching)
        if (Cache::has($packagesCacheKey)) {
            // Retrieve the packages data from the cache
            $get_data = Cache::get($packagesCacheKey);
        } else {
            // Fetch the packages data from the database
            $get_data = Package::where('type', $type->id)->where('status', 1)->orderBy(DB::raw('CAST(speed AS UNSIGNED)'), 'ASC')->get();
            // dd($get_data);
            // Cache the packages data for 60 minutes (adjust as needed)
            Cache::put($packagesCacheKey, $get_data, 60);
        }
    
        // Step 3: Fetch categories data (with caching)
        if (Cache::has($categoriesCacheKey)) {
            // Retrieve the categories data from the cache
            $categories = Cache::get($categoriesCacheKey);
        } else {
            // Fetch the categories data from the database
            $categories = PackageCategory::orderBy('id', 'asc')->get();
            // Cache the categories data for 60 minutes (adjust as needed)
            Cache::put($categoriesCacheKey, $categories, 60);
        }

        // Step 4: Fetch contact numbers data (with caching)
        if (Cache::has($numbersCacheKey)) {
            // Retrieve the contact numbers data from the cache
            $numbers = Cache::get($numbersCacheKey);
        } else {
            // Fetch the contact numbers data from the database
            $numbers = ContactNumber::where('category_id', $type->id)->get();
            // Cache the contact numbers data for 60 minutes (adjust as needed)
            Cache::put($numbersCacheKey, $numbers, 60);
        }
    
        // Determine the view based on the package category slug
        if ($type->slug == 'home-internet') {
            return view('fontend.packages.packages')->with(compact('get_data', 'categories', 'type', 'numbers'));
        } elseif ($type->slug == 'corporate-services') {
            return view('fontend.packages.corporate')->with(compact('get_data', 'categories', 'type', 'numbers'));
        } elseif ($type->slug == 'dedicated-internet') {
            return view('fontend.packages.dedicated', compact('numbers'));
        } else {
            return redirect()->route('home.index');
        }
    }
    public function servicedetails($slug){
        $get_data = Service::where('slug',$slug)->first();
        $services = Service::orderBy('title')->get();
        return view('fontend.services.servicedetails')->with(compact('get_data','services'));
    }
            
    public function contact(){
        return view('fontend.contact.contact');
    }    

    public function branches(){
        $response = Http::get('https://erp.dfnbd.net/API/get_com_info/All/Enable/1/500');
        $dbCacheKey = 'branches_db_data';
        if (Cache::has($dbCacheKey)) {
            $branches = Cache::get($dbCacheKey);
        } else {
            $branches = Branch::orderBy('name')->get();
            Cache::put($dbCacheKey, $branches, 60);
        }

        return view('fontend.contact.branches',compact('branches'));
    }

    public function brancheView($id){
        $branch  =   Branch::where('id',$id)->first(); 

        return view('fontend.contact.branchView',compact('branch'));
    }

    public function about(){
        return view('fontend.inhouse.about');
    }

    public function rconnect(Request $request){
        $id = $request->query('package');

        $districts  = District::orderBy('name')->get();
        $packages   = Package::orderBy('type','asc')->get();
        if(!empty($id)){
            $package   = Package::where('id',$id)->first();
            $pack_id = $package->id;
            return view('fontend.request.connection',compact('districts','pack_id','packages'));
        }else{
            return view('fontend.request.connection',compact('districts','packages'));
        }

    }    
    public function sendmessage(Request $request){
        
        if ($request->isMethod('post')) {
            $request->validate([
                'g-recaptcha-response' => ['required', new ReCaptcha]
            ]);
            $data = $request->all();

            $message = New ContactMessage;
            $message->name = $data['name'];
            $message->email = $data['email'];
            $message->phone = $data['phone'];
            $message->message = $data['message'];

            $message->save();

            Alert::success('Thank You', 'Your message send successfully.');
            return redirect()->back();

        }

        // $data = $request->all();
        // ContactMessage::insert([
        //     'name'  => $data['name'],
        //     'email'  => $data['email'],
        //     'phone'  => $data['phone'],
        //     'message'  => $data['message']
        // ]);
        // toast('Your message send successfully.','success');
        // return response()->json([
        //     'status' => 'success',
        // ]);

        
    }
    public function packagededicated(){
        return view('fontend.packages.dedicated');
    }

    public function quotationr(Request $request){
        if ($request->isMethod('post')) {
            $data = $request->all();

            $quotation = New Quotation;
            $quotation->name        = $data['name'];
            $quotation->email       = $data['email'];
            $quotation->phone       = $data['phone'];
            $quotation->quotation_for = 1;
            $quotation->company = $data['company'];
            $quotation->requirement = $data['requirement'];
            $quotation->address = $data['address'];

            $admins = Admin::where('status', 1)->get();

            foreach ($admins as $admin) {
                $admin->notify(new QuotationRequest($quotation));
            }

            $quotation->save();
            Alert::success('Thank You', 'Your Requirements Submit successfully. We will call you soon');
            return redirect()->back();

        }
    }

    public function submitrconnect(Request $request){


        if ($request->isMethod('post')) {
            $data = $request->all();
            $package = $data['package_id'];
            $package = Package::where('id',$package)->first();
            $pack_reqs = New ConnectionRequest;


            $pack_reqs->erp_code = $package->erp_id;
            $pack_reqs->package_id = $package->id;
            $pack_reqs->package_name = $package->name;
            $pack_reqs->category_id = $package->type;
            $pack_reqs->package_price = $package->price;
            $pack_reqs->package_speed = $package->speed;
            $pack_reqs->connection_fee = $package->connection_charge;
            $pack_reqs->name = $data['name'];
            $pack_reqs->email = $data['email'];
            $pack_reqs->phone = $data['phone'];
            $pack_reqs->district =  District::where('id',$data['district'])->first()->name;
            $pack_reqs->thana = $data['upazila'];
            $pack_reqs->address = $data['address'];

            Alert::success('Thank You', ' We will call you soon');
            
            $pack_reqs->save();
            $admins = Admin::where('status', 1)->get();

            foreach ($admins as $admin) {
                $admin->notify(new ConnectionReqNotification($pack_reqs));
            }
            return redirect()->back();
        }
    }


    public function organogram(){
        return view('fontend.inhouse.organogram');
    }    
    public function teammember(){
        return view('fontend.inhouse.teammember');
    }


    public function branchsearch(Request $request){
        $query = $request->get('search');
        $branches = Branch::where('name', 'like', "%{$query}%")
                          ->orWhere('coverage', 'like', "%{$query}%")
                          ->get();
        return view('fontend.contact.searchbranches' , compact('branches'));
    }
   

    public function dataconnectivity(){
        return view('fontend.services.dataconnectivity');
    }
    public function hosting(){
        return view('fontend.services.hosting');
    }
    public function ntsolutions(){
        return view('fontend.services.ntsolutions');
    }


    public function pageDetails($slug){
        $data = Page::where('slug',$slug)->first();
        return view('fontend.pages.details',compact('data'));
    }

    public function jobs(){
        $jobs = Career::where('status', 1)->get();
        return view('fontend.jobs.jobs',compact('jobs'));
    }

    public function jobdetails($slug = null){
        $data = Career::where('slug', $slug)->first();
        return view('fontend.jobs.details',compact('data'));
    }
        
    public function jobapply($slug = null){
        $data = Career::where('slug', $slug)->first();

        return view('fontend.jobs.apply',compact('data'));
    }
    
    public function applythisjob(Request $request){
        if($request->isMethod('post')){
            $data = $request->all();
            $apply = new ApplyJob;

            $filenameWithExt = $request->file('cv')->getClientOriginalName();

            $filename = pathinfo($filenameWithExt, PATHINFO_FILENAME);
    
            $extension = $request->file('cv')->getClientOriginalExtension();
    
            $fileNameToStore = $filename.'-'.time().'.'.$extension;
    
            $request->file('cv')->move(
                base_path() . '/public/assets/cv/', $fileNameToStore
            );
    

            $apply->job_id = $data['job_id'];
            $apply->first_name = $data['first_name'];
            $apply->last_name = $data['last_name'];
            $apply->email = $data['email'];
            $apply->phone = $data['phone'];
            $apply->cover_letter = $data['cover_letter'];
            $apply->cv = $fileNameToStore;

            $apply->save();

            Alert::success('Thanks to apply', ' We will call you soon');
            return back();

        };
    }


    public function wifispeed(){
        return view('fontend.wifispeed');
    }

    public function searchfaq(Request $request)
    {
        // Get the search query from the request
        $query = $request->input('query');

        // Perform the search query
        $results = Faq::where('question', 'like', '%' . $query . '%')
                      ->orWhere('answer', 'like', '%' . $query . '%')
                      ->get();

        // Generate HTML for the search results
        $html = '';
        if ($results->isEmpty()) {
            $html = '<div class="search-result-item pt-5" style="color:red;">No results found.</div>';
        } else {
            foreach ($results as $result) {
                $html .= '<div class="search-result-item pt-4">';
                $html .= '<h4><a href="' . url('/answer/' . $result->slug) . '">' . $result->question . '</a></h4>';
                $html .= '</div>';
            }
        }

        // Return the HTML response
        return $html;
    }


    public function corporateClients(){
        $clients = Client::where('status', 1)->orderBy('id','desc')->get();
        return view('fontend.corporateclients', compact('clients'));
    }

    public function paybill()
    {
        return view('fontend.paybill');
    }
        
    public function selfcarepay()
    {
        return view('fontend.billpay.selfcare');
    } 

    public function bkashpay()
    {
        return view('fontend.billpay.bkash');
    }
        
    public function nagadpay()
    {
        return view('fontend.billpay.nagad');
    }
        
    public function sslcommerzpay()
    {
        return view('fontend.billpay.bkash');
    }
    
    // public function services($slug)
    // {
    //     $service = Service::where('slug', $slug)->first();
    //     return view('fontend.services.servicedetails');
    // }

































































































































































    public function construction() 
    { 
        return view('fontend.construction'); 
    }
    public function notfound() 
    { 
        return view('fontend.404'); 
    }





}
