<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Faq;
use App\Models\BlogCategory;
use App\Models\FaqCategory;
use App\Models\Department;
use App\Models\PackageCategory;
use Brian2694\Toastr\Facades\Toastr;
use Illuminate\Support\Str;
use App\Traits\AdminActionLogger;
use Illuminate\Support\Facades\DB;
use Intervention\Image\Laravel\Facades\Image;
use Auth;

class CategoryController extends Controller
{
    use AdminActionLogger;
    // public function __construct()
    // {

    //     $this->middleware('permission:page-view,admin', ['only' => ['index']]);
    //     $this->middleware('permission:page-create,admin', ['only' => ['create']]);
    //     $this->middleware('permission:page-edit,admin', ['only' => ['edit']]);
    //     $this->middleware('permission:page-delete,admin', ['only' => ['destroy']]);
    // }


//Blog category section    
    public function blogcats(){
        $get_data = BlogCategory::get();
        return view('backend.blog.cats.catindex')->with(compact('get_data'));
    }    
    public function blogcatcreate(){
        return view('backend.blog.cats.catcreate');
    }
    public function blogcatsave(Request $request){
        if ($request->isMethod('post')) {
            $data = $request->all();

            $blogcategory = new BlogCategory;

            
            if(!empty($data['slug'])){
                $slug = Str::slug($data['slug']);
            }else{
                $slug = Str::slug($data['name']);
            }
            $blogcategory->name      = $data['name'];
            $blogcategory->slug      = $slug ;

            $blogcategory->save();
            
            $action = 'Blog Category Created';
            $details = Auth::guard('admin')->user()->first_name . ' Blog Category Created Category id= ' . $data['name'] . ' at ' . now();
            $this->logAdminAction($action, $details);

            Toastr::success('success', 'Blog Category added successfully.');
            return redirect()->route('blog.cathome');

        }
        
    }
    public function blogcatedit($id){
        $blogcat = BlogCategory::where('id',$id)->first();
        return view('backend.blog.cats.catedit')->with(compact('blogcat'));
    }
    public function blogcatupdate(Request $request,$id){

            $data = $request->all();
            if(!empty($data['slug'])){
                $slug = Str::slug($data['slug']);
            }else{
                $slug = Str::slug($data['name']);
            }
            BlogCategory::where('id',$id)->update([
                'name'      => $data['name'],
                'slug'      => $slug
            ]);

            $action = 'Blog category Updated';
            $details = Auth::guard('admin')->user()->first_name . ' Blog category Updated . Category id= ' . $id . ' at ' . now();
            $this->logAdminAction($action, $details);
            
            toast('Blog Category updated successfully.','success');
            return redirect()->route('blog.cathome');
        
    }
    public function blogcatdelete(string $id)
    {
        BlogCategory::where('id',$id)->delete();

        $action = 'Blog category Deleted';
        $details = Auth::guard('admin')->user()->first_name . ' Blog category Deleted . Category id= ' . $id . ' at ' . now();
        $this->logAdminAction($action, $details);

        toast('Blog category deleted successfully.','success');
        return redirect()->route('blog.cathome');
    }
//Faq category section    
    public function faqcats(){
        $get_data = FaqCategory::get();
        return view('backend.faq.cats.catindex')->with(compact('get_data'));
    }
    public function faqcatcreate(){
        return view('backend.faq.cats.catcreate');
    }

    public function faqcatsave(Request $request){
        if ($request->isMethod('post')) {
            $data = $request->all();

            $faqcat = new FaqCategory;

            
            if(!empty($data['slug'])){
                $slug = Str::slug($data['slug']);
            }else{
                $slug = Str::slug($data['name']);
            }
            $faqcat->name      = $data['name'];
            $faqcat->slug      = $slug ;

            $faqcat->save();

            $action = 'Faq Category Created';
            $details = Auth::guard('admin')->user()->first_name . ' Faq Category Created at ' . now();
            $this->logAdminAction($action, $details);

            Toastr::success('success', 'Faq Category added successfully.');
            return redirect()->route('faq.cathome');

        }
        
    }
    public function faqcatedit($id){
        $data = FaqCategory::where('id',$id)->first();
        return view('backend.faq.cats.catedit')->with(compact('data'));
    }
    
    public function faqcatdelete(Request $request ,string $id)
    {
        FaqCategory::where('id',$id)->delete();

        $action = 'Faq category deleted';
        $details = Auth::guard('admin')->user()->first_name . ' Faq category deleted category id= ' . $id . ' at ' . now();
        $this->logAdminAction($action, $details); 
    
        toast('Faq category deleted successfully.','success');
        return redirect()->route('faq.cathome');
    }
    public function faqbycats($slug){
        $category = FaqCategory::where('slug',$slug)->first();
        $get_data = Faq::where('category_id',$category->id)->get();
        
        return view('backend.faq.serialbycat')->with(compact('get_data'));
    }
// Packages categories Section


    public function packcats(){
        $get_data = PackageCategory::get();
        return view('backend.packages.cats.catindex')->with(compact('get_data'));
    }     
    public function packcatcreate(){
        $get_data = PackageCategory::get();
        $action = 'Category Created';
        $details = Auth::guard('admin')->user()->first_name . 'has Created Package Category at ' . now();
        $this->logAdminAction($action, $details);
        return view('backend.packages.cats.catcreate')->with(compact('get_data'));
    }   

    public function packcatsave(Request $request){
        if ($request->isMethod('post')) {
            $data = $request->all();

            $faqcat = new PackageCategory;

            
            if(!empty($data['slug'])){
                $slug = Str::slug($data['slug']);
            }else{
                $slug = Str::slug($data['name']);
            }
            $faqcat->name      = $data['name'];
            $faqcat->slug      = $slug ;

            $faqcat->save();

            $action = 'Category Store';
            $details = Auth::guard('admin')->user()->first_name . 'has stored Package category at ' . now();
            $this->logAdminAction($action, $details);

            Toastr::success('success', 'Faq Category added successfully.');
            return redirect()->route('packages.cathome');

        }
        
    }

    public function packcatedit($id){
        $packcat = PackageCategory::where('id',$id)->first();
        return view('backend.packages.cats..catedit')->with(compact('packcat'));
    }

    public function packcatupdate(Request $request,$id){

        $data = $request->all();
        if(!empty($data['slug'])){
            $slug = Str::slug($data['slug']);
        }else{
            $slug = Str::slug($data['name']);
        }
        PackageCategory::where('id',$id)->update([
            'name'      => $data['name'],
            'slug'      => $slug
        ]);

        $action = 'Category updated';
        $details = Auth::guard('admin')->user()->first_name . ' Package category updated at ' . now();
        $this->logAdminAction($action, $details);

        toast('Package Category updated successfully.','success');
        return redirect()->route('packages.cathome');
    
    }
    public function packcatdelete(string $id)
    {
        PackageCategory::where('id',$id)->delete();

        $action = 'Category deleted';
        $details = Auth::guard('admin')->user()->first_name . ' Package category deleted at ' . now();
        $this->logAdminAction($action, $details);

        toast('Package category deleted successfully.','success');
        return redirect()->route('packages.cathome');
    }
//Department category here 
    public function departments(){
        $get_data = Department::get();
        return view('backend.aboutus.department.departments')->with(compact('get_data'));
    }      
    public function departmentadd(){
        $action = 'Department Created';
        $details = Auth::guard('admin')->user()->first_name . ' has category department at ' . now();
        $this->logAdminAction($action, $details);
        return view('backend.aboutus.department.departmentcreate');
    }   
    public function departmentsave(Request $request){
        if ($request->isMethod('post')) {
            $data = $request->all();

            $department = new Department;

            
            if(!empty($data['slug'])){
                $slug = Str::slug($data['slug']);
            }else{
                $slug = Str::slug($data['name']);
            }
            $department->name      = $data['name'];
            $department->slug      = $slug ;

            $department->save();

            $action = 'Department Created';
            $details = Auth::guard('admin')->user()->first_name . ' Department Created at ' . now();
            $this->logAdminAction($action, $details);

            Toastr::success('success', 'Department added successfully.');
            return redirect()->route('about.departments');

        }
        
    }
    public function departmentedit($id){
        $department = Department::where('id',$id)->first();
        return view('backend.aboutus.department.departmentedit')->with(compact('department'));
    } 
    public function departmentdelete(string $id)
    {
        Department::where('id',$id)->delete();

        $action = 'Department Deleted';
        $details = Auth::guard('admin')->user()->first_name . ' Departiment deleted at ' . now();
        $this->logAdminAction($action, $details);

        toast('Department category deleted successfully.','success');
        return redirect()->route('about.departments');
    }  
//Department category here 


    public function otthome(){
        $get_data = DB::table('ott_platforms')->get();
        return view('backend.packages.ott.ottindex',compact('get_data'));
    }

    public function ottstore(Request $request){
        if($request->hasFile('image')){

        $image = $request->file('image');
        $filename = time() . '.' . $image->getClientOriginalExtension();
        $image = Image::read($image);
        // Resize image
        $image->resize(120, 120, function ($constraint) {
            $constraint->aspectRatio();
        })->save(public_path('assets/images/otts/' . $filename));

        }

        DB::table('ott_platforms')->insert([
            'name' => $request->name,
            'logo' => $filename,
            'status' => 1,
            'created_at' => now(),
            'updated_at' => now(),
        ]);
        toast('OTT created successfully.','success');
        return back();
    }

    public function ottedit(Request $request,$id){

        if(!empty($request->image)){

        $image = $request->file('image');
        $filename = time() . '.' . $image->getClientOriginalExtension();
        $image = Image::read($image);
        // Resize image
        $image->resize(120, 120, function ($constraint) {
            $constraint->aspectRatio();
        })->save(public_path('assets/images/otts/' . $filename));

        }else{
            $filename = $request->current_image;
        }

        DB::table('ott_platforms')->where('id',$id)->update([
            'name' => $request->name,
            'logo' => $filename,
            'status' => 1,
            'updated_at' => now(),
        ]);
        toast('OTT updated successfully.','success');
        return back();
    }

    public function ottdelete($id){
        DB::table('ott_platforms')->where('id',$id)->delete();
                toast('OTT deleted successfully.','success');
        return back();
    }

    public function grouphome(){
        $get_data = DB::table('package_types')->get();
        return view('backend.packages.packagetype.ottindex',compact('get_data'));
    }

    public function groupstore(Request $request){


        DB::table('package_types')->insert([
            'name' => $request->name,
            'status' => 1,
            'created_at' => now(),
            'updated_at' => now(),
        ]);
        toast('Package group created successfully.','success');
        return back();
    }

    public function groupedit(Request $request, $id)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'status' => 'boolean'
        ]);
        
        DB::table('package_types')->where('id', $id)->update([
            'name' => $request->name,
            'status' => $request->status ?? 0,
            'updated_at' => now(),
        ]);
        
        toast('Package group edited successfully.', 'success');
        return back();
    }

    public function groupdelete($id){
        DB::table('package_types')->where('id',$id)->delete();
        toast('Package group deleted successfully.','success');
        return back();
    }




















}
