<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\AboutPage;
use App\Models\BoardDirector;
use App\Models\Department;
use App\Models\TeamMember;
use App\Models\Faq;
use App\Models\Patner;
use App\Models\Client;
use Illuminate\Support\Str;
use App\Traits\AdminActionLogger;
use Intervention\Image\Laravel\Facades\Image;
use Spatie\Permission\Models\Role;
use Spatie\Permission\Models\Permission;
use Auth;

class InhouseController extends Controller
{
    
    use AdminActionLogger;
    public function __construct()
    {

        $this->middleware('permission:about-us-view,admin', ['only' => ['aboutList']]);
        $this->middleware('permission:about-us-create,admin', ['only' => ['aboutCreate']]);
        $this->middleware('permission:about-us-edit,admin', ['only' => ['aboutEdit']]);
    }



    public function aboutList(){
        $get_data = AboutPage::get();
        return view('backend.aboutus.index')->with(compact('get_data'));
    }
    public function aboutCreate(){
        
        return view('backend.aboutus.create');
    }    
    public function boarddirectors(){
        
        $get_data = BoardDirector::get();
        return view('backend.aboutus.directors.directorlist')->with(compact('get_data'));
    }
    public function addboarddirector(){
        
        return view('backend.aboutus.directors.adddirector');
    }    
    public function editboarddirector($id){
        $director = BoardDirector::where('id',$id)->first();
        return view('backend.aboutus.directors.editdirector')->with(compact('director'));
    }
    public function saveboarddirector(Request $request){
        if ($request->isMethod('post')) {
            $data = $request->all();

            $director = new BoardDirector;

              if($request->hasFile('image')){

                $image = $request->file('image');
                $filename = time() . '.' . $image->getClientOriginalExtension();
                $image = Image::read($image);
                // Resize image
                $image->resize(265, 310, function ($constraint) {
                    $constraint->aspectRatio();
                })->save(public_path('assets/images/directors/' . $filename));
                    $director->image = $filename;
                }
              if($request->hasFile('qimage')){

                $image = $request->file('qimage');
                $filename = time() . '.' . $image->getClientOriginalExtension();
                $image = Image::read($image);
                // Resize image
                $image->resize(310, 310, function ($constraint) {
                    $constraint->aspectRatio();
                })->save(public_path('assets/images/directors/' . $filename));
                    $director->q_image = $filename;
                }


            $director->name                 = $data['name'];
            $director->slug                 = Str::slug($data['name']);
            $director->designation          = $data['designation'];
            $director->phone                = $data['phone'] ; 
            $director->email                = $data['email'];
            $director->facebook             = $data['facebook'];
            $director->linkedin             = $data['linkedin'];
            $director->twitter              = $data['twitter'];
            $director->quote                = $data['quote'];

            $action = 'Director Created';
            $details = Auth::guard('admin')->user()->first_name . ' Director Created at ' . now();
            $this->logAdminAction($action, $details);

            $director->save();
            toast('Board Member added successfully.','success');
            return redirect()->route('about.director');

        }
    }    
    public function updateboarddirector(Request $request,$id){

            $data = $request->all();


            if(!empty($data['image'])){
                if($request->hasFile('image')){

                    $image = $request->file('image');
                    $filename = time() . '.' . $image->getClientOriginalExtension();
                    $image = Image::read($image);
                    // Resize image
                    $image->resize(265, 310, function ($constraint) {
                        $constraint->aspectRatio();
                    })->save(public_path('assets/images/directors/' . $filename));
                        $image = $filename;
                }
            }else{
                $image = $data['current_image'];
            }

            if(!empty($data['qimage'])){


                    $qimage = $request->file('qimage');
                    $filename = time() . '.' . $qimage->getClientOriginalExtension();
                    $qimage = Image::read($qimage);
                    // Resize image
                    $qimage->resize(310, 310, function ($constraint) {
                        $constraint->aspectRatio();
                    })->save(public_path('assets/images/directors/' . $filename));
                        $q_image = $filename;

            }else{
                $q_image = $data['current_qimage'];
            }

// dd($data);
            BoardDirector::where('id',$id)->update([
                'name'          => $data['name'],
                'designation'   => $data['designation'],
                'phone'         => $data['phone'],
                'qualification' => $data['qualification'],
                'awards'        => $data['awards'],
                'description'   => $data['description'],
                'email'         => $data['email'],
                'facebook'      => $data['facebook'],
                'linkedin'      => $data['linkedin'],
                'twitter'       => $data['twitter'],
                'quote'         => $data['quote'],
                'image'         => $image,
                'q_image'       => $q_image
            ]);

            $action = 'Director Updated';
            $details = Auth::guard('admin')->user()->first_name . ' Director Updated at ' . now();
            $this->logAdminAction($action, $details);

            toast('Board memeber edited successfully.','success');
            return redirect()->route('about.director');


    }
          
    public function ourteams(){
        $get_data = TeamMember::with('department')->get();
        return view('backend.aboutus.teams.teammembers')->with(compact('get_data'));
    }  
    public function addteammember(){
        $departments = Department::orderBy('name')->get();
        return view('backend.aboutus.teams.addteammate')->with(compact('departments'));
    } 
    public function saveteammember(Request $request)
    {

        if ($request->isMethod('post')) {
            $data = $request->all();

            $memeber = new TeamMember;

            if($request->hasFile('image')){

                $image = $request->file('image');
                $filename = time() . '.' . $image->getClientOriginalExtension();
                $image = Image::read($image);
                // Resize image
                $image->resize(260, 305, function ($constraint) {
                    $constraint->aspectRatio();
                })->save(public_path('assets/images/members/' . $filename));
                $memeber->image = $filename;
            }

            $memeber->department_id                = $data['department_id'];  
            $memeber->name                = $data['name'];  
            $memeber->designation                = $data['designation'];  
            $memeber->phone          = $data['phone'];
            $memeber->email           = $data['email'];
            $memeber->facebook        = $data['facebook'];
            $memeber->linkedin     = $data['linkedin'];
            $memeber->twitter     = $data['twitter'];

            $action = 'TeamMember Created';
            $details = Auth::guard('admin')->user()->first_name . ' TeamMember Created at ' . now();
            $this->logAdminAction($action, $details);

            $memeber->save();
            toast('New Member added successfully.','success');
            return redirect()->route('about.ourteam');

        }
    }
    public function editteammember($id){
        $member = TeamMember::where('id',$id)->first();
        $departments = Department::orderBy('name')->get();
        return view('backend.aboutus.teams.editteammate')->with(compact('departments','member'));
    } 

    public function aboutSave(Request $request)
    {

        if ($request->isMethod('post')) {
            $data = $request->all();

            $page = new AboutPage;

              if($request->hasFile('image')){

                $image = $request->file('image');
                $filename = time() . '.' . $image->getClientOriginalExtension();
                $image = Image::read($image);
                // Resize image
                $image->resize(740, 390, function ($constraint) {
                    $constraint->aspectRatio();
                })->save(public_path('assets/images/aboutus/' . $filename));
                $page->image = $filename;
                }

            if(!empty($data['slug'])){
                $slug = Str::slug($data['slug']);
            }else{
                $slug = Str::slug($data['title']);
            }
            $page->title                = $data['title'];
            $page->slug                 = $slug;
            $page->views                = random_int(50, 100);   
            $page->description          = $data['description'];
            $page->meta_title           = $data['meta_title'];
            $page->meta_keywords        = $data['meta_keywords'];
            $page->meta_description     = $data['meta_description'];
            //$page->status               = $data['status'];


            $action = 'About page created';
            $details = Auth::guard('admin')->user()->first_name . ' About page created at ' . now();
            $this->logAdminAction($action, $details);

            $page->save();
            toast('New Page Added successfully.','success');
            return redirect()->route('about.list');

        }
    }
    public function aboutEdit($id){
        $data = AboutPage::where('id',$id)->first();
        return view('backend.aboutus.editpage')->with(compact('data'));
    }
    public function aboutUpdate(Request $request,$id)
    {


            $data = $request->all();

            if(!empty($data['image'])){
                if($request->hasFile('image')){

                    $image = $request->file('image');
                    $filename = time() . '.' . $image->getClientOriginalExtension();
                    $image = Image::read($image);
                    // Resize image
                    $image->resize(740, 390, function ($constraint) {
                        $constraint->aspectRatio();
                    })->save(public_path('assets/images/aboutus/' . $filename));
                    $image = $filename;
                }
            }else{
                $image = $data['current_image'];
            }
                

            if(!empty($data['slug'])){
                $slug = Str::slug($data['slug']);
            }else{
                $slug = Str::slug($data['title']);
            }

            AboutPage::where('id',$id)->update([
                'title'             => $data['title'],
                'slug'              => $slug,
                'description'       => $data['description'],
                'meta_title'        => $data['meta_title'],
                'meta_keywords'     => $data['meta_keywords'],
                'meta_description'       => $data['meta_description'],
                'image'             => $image,
            ]);

            $action = 'About Page Updated';
            $details = Auth::guard('admin')->user()->first_name . ' About Page Updated at ' . now();
            $this->logAdminAction($action, $details);

            toast('New Page Updated successfully.','success');
            return redirect()->route('about.list');


    }

    public function clients ()
    {
        $clients = Client::orderBy('id' ,'desc')->get();
        
        return view('backend.clients')->with(compact('clients'));
    }

    public function saveclient(Request $request)
    {
        if ($request->isMethod('post')) {
            $data = $request->all();

            $client = new Client;
            // dd($data);
            $client->name = $data['title'];
            if($request->hasFile('image')){

            $image = $request->file('image');
            $filename = time() . '.' . $image->getClientOriginalExtension();
            $image = Image::read($image);
            // Resize image
            $image->resize(250, 90, function ($constraint) {
                $constraint->aspectRatio();
            })->save(public_path('assets/images/clients/' . $filename));
                $client->image = $filename;
            }

            $action = 'Client Created';
            $details = Auth::guard('admin')->user()->first_name . ' Client Created at ' . now();
            $this->logAdminAction($action, $details);

            $client->save();
            toast('New Client added successfully.','success');
            return back();
        }
    }

    public function updateclient(Request $request, $id)
    {
        $data = $request->all();

        if(!empty($data['image'])){
            if($request->hasFile('image')){

                $image = $request->file('image');
                $filename = time() . '.' . $image->getClientOriginalExtension();
                $image = Image::read($image);
                // Resize image
                $image->resize(250, 90, function ($constraint) {
                    $constraint->aspectRatio();
                })->save(public_path('assets/images/clients/' . $filename));
                    $image = $filename;
            }
        }else{
            $image = $data['current_image'];
        }

        Client::where('id',$id)->update([
            'name' => $data['title'],
            'image' => $image,
        ]);

        $action = 'Client Updated';
        $details = Auth::guard('admin')->user()->first_name . ' Client Updated at ' . now();
        $this->logAdminAction($action, $details);

        toast('Client updated successfully.','success');
        return back();
    }
    public function deleteclient($id)
    {
        Client::where('id',$id)->delete();
        $action = 'Client Deleted';
        $details = Auth::guard('admin')->user()->first_name . ' Client Deleted at ' . now();
        $this->logAdminAction($action, $details);
        toast('Client deleted successfully.','success');
        return back();
    }


    public function patners()
    {
        $patners = Patner::get();
        
        return view('backend.patners')->with(compact('patners'));
    }

        public function savepatner(Request $request)
    {
        if ($request->isMethod('post')) {
            $data = $request->all();

            $patner = new Patner;
            // dd($data);
            $patner->name = $data['title'];
            if($request->hasFile('image')){

            $image = $request->file('image');
            $filename = time() . '.' . $image->getClientOriginalExtension();
            $image = Image::read($image);
            // Resize image
            $image->resize(250, 90, function ($constraint) {
                $constraint->aspectRatio();
            })->save(public_path('assets/images/patners/' . $filename));
                $patner->image = $filename;
            }

            $action = 'Patner Created';
            $details = Auth::guard('admin')->user()->first_name . ' patner Created at ' . now();
            $this->logAdminAction($action, $details);

            $patner->save();
            toast('New Patner added successfully.','success');
            return back();
        }
    }

    public function updatepatner(Request $request, $id)
    {
        $data = $request->all();

        if(!empty($data['image'])){
            if($request->hasFile('image')){

                $image = $request->file('image');
                $filename = time() . '.' . $image->getClientOriginalExtension();
                $image = Image::read($image);
                // Resize image
                $image->resize(250, 90, function ($constraint) {
                    $constraint->aspectRatio();
                })->save(public_path('assets/images/patners/' . $filename));
                    $image = $filename;
            }
        }else{
            $image = $data['current_image'];
        }

        Patner::where('id',$id)->update([
            'name' => $data['title'],
            'image' => $image,
        ]);

        $action = 'Patner Updated';
        $details = Auth::guard('admin')->user()->first_name . ' Patner Updated at ' . now();
        $this->logAdminAction($action, $details);

        toast('Patner updated successfully.','success');
        return back();
    }

    public function deletepatner($id)
    {
        Patner::where('id',$id)->delete();
        $action = 'Patner Deleted';
        $details = Auth::guard('admin')->user()->first_name . ' Patner Deleted at ' . now();
        $this->logAdminAction($action, $details);
        toast('Patner deleted successfully.','success');
        return back();
    }



























}
