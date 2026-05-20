<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Traits\AdminActionLogger;
use App\Models\Faq;
use App\Models\Service;
use Illuminate\Support\Str;
use Intervention\Image\Laravel\Facades\Image;
use Auth;

class ServiceController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    use AdminActionLogger;
    public function __construct()
    {

        $this->middleware('permission:solution-view,admin', ['only' => ['index']]);
        $this->middleware('permission:solution-create,admin', ['only' => ['create' ,'store']]);
        $this->middleware('permission:solution-edit,admin', ['only' => ['edit','update']]);
        $this->middleware('permission:solution-delete,admin', ['only' => ['destroy']]);
    }

    public function index()
    {
        $get_data = Service::get();
        return view('backend.services.index')->with(compact('get_data'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('backend.services.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        if ($request->isMethod('post')) {
            $data = $request->all();

            $service = new Service;

              if($request->hasFile('image')){

                $image = $request->file('image');
                $filename = time() . '.' . $image->getClientOriginalExtension();
                $image = Image::read($image);
                // Resize image
                $image->resize(740, 390, function ($constraint) {
                    $constraint->aspectRatio();
                })->save(public_path('assets/images/services/' . $filename));
                $service->image = $filename;
                }

             
 
            if(!empty($data['slug'])){
                 
                $slugcreate = Str::slug($data['slug']);

                $checkslug = Service::where('slug', $slugcreate)->count();

                if($checkslug > 0) {
                    $randnumber = random_int(2, 100);  
                    $slug = Str::slug($data['slug'] ."-" .$randnumber  );

                }else{
                    $slug = Str::slug($data['slug']);
                }
            }else{
                $slugcreate = Str::slug($data['title']);
                $checkslug = Service::where('slug', $slugcreate)->count();
                if($checkslug > 0) {
                    $randnumber = random_int(2, 100);  
                    $slug = Str::slug($data['title'] ."-" .$randnumber  );

                }else{
                    $slug = Str::slug($data['title']);
                }

            }




            $service->title                = $data['title'];
            $service->description          = $data['description'];
            $service->slug                 = $slug;
            $service->meta_title           = $data['meta_title'];
            $service->meta_keywords        = $data['meta_keywords'];
            $service->meta_description     = $data['meta_description'];
            $service->save();

            $action = 'Service created';
            $details = Auth::guard('admin')->user()->first_name . ' Service created at ' . now();
            $this->logAdminAction($action, $details);

            toast('Service Page Created successfully.','success');
            return redirect()->route('services.index');

        }
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        $data = Service::where('id',$id)->first();
        return view('backend.services.edit')->with(compact('data'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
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
                    })->save(public_path('assets/images/services/' . $filename));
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
            Service::where('id',$id)->update([
                'title'     => $data['title'],
                'description'     => $data['description'],
                'meta_title'     => $data['meta_title'],
                'meta_keywords'     => $data['meta_keywords'],
                'meta_description'     => $data['meta_description'],
                'slug'     => $slug,
                'image'     => $image
            ]);
            $action = 'Service updated';
            $details = Auth::guard('admin')->user()->first_name . ' Service updated at ' . now();
            $this->logAdminAction($action, $details);
            toast('Page updated successfully.','success');
            return redirect()->route('services.index');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        Service::where('id',$id)->delete();
        $action = 'Service deleted';
        $details = Auth::guard('admin')->user()->first_name . ' Service deleted at ' . now();
        $this->logAdminAction($action, $details);
        toast('Service deleted successfully.','success');
        return redirect()->route('services.index');
    }
}
