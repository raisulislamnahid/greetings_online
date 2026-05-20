<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use App\Traits\AdminActionLogger;
use Intervention\Image\Laravel\Facades\Image;
use App\Models\Page;
use Auth;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\File;

class PageController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    use AdminActionLogger;
    public function __construct()
    {

        $this->middleware('permission:page-view,admin', ['only' => ['index']]);
        $this->middleware('permission:page-create,admin', ['only' => ['create']]);
        $this->middleware('permission:page-edit,admin', ['only' => ['edit']]);
        $this->middleware('permission:page-delete,admin', ['only' => ['destroy']]);
    }

    public function index()
    {
        $get_data = Page::get();
        return view('backend.pages.pagelist')->with(compact('get_data'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('backend.pages.createpage');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        if ($request->isMethod('post')) {
            $data = $request->all();
            $page = new Page;
            if($request->hasFile('image')){

                $image = $request->file('image');
                $filename = time() . '.' . $image->getClientOriginalExtension();
                $image = Image::read($image);
                // Resize image
                $image->resize(1200, 628, function ($constraint) {
                    $constraint->aspectRatio();
                })->save(public_path('assets/images/pages/' . $filename));
                $page->image = $filename;
            }

            $page->title    = $data['title'];
            $page->slug    = Str::slug($data['title']);    
            $page->description    = $data['description'];
            $page->meta_title    = $data['meta_title'];
            $page->meta_keywords    = $data['meta_keywords'];
            $page->meta_description    = $data['meta_description'];

            $page->save();

            $action = 'Page Created';
            $details = Auth::guard('admin')->user()->first_name . ' Page Created at ' . now();
            $this->logAdminAction($action, $details);

            toast('Page Data created successfully.','success');
            return back();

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
        $data = Page::where('id',$id)->first();

        return view('backend.pages.editpage')->with(compact('data'));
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
                    $image->resize(1200, 628, function ($constraint) {
                        $constraint->aspectRatio();
                    })->save(public_path('assets/images/pages/' . $filename));
                    $image = $filename;
                }
            }else{
                $image = $data['c_image'];
            }




            Page::where('id',$id)->update([
                'title'     => $data['title'],
                'description'     => $data['description'],
                'meta_title'     => $data['meta_title'],
                'meta_keywords'     => $data['meta_keywords'],
                'meta_description'     => $data['meta_description'],
                'image'     => $image
            ]);

            $action = 'Page updated';
            $details = Auth::guard('admin')->user()->first_name . ' Page updated at ' . now();
            $this->logAdminAction($action, $details);

            toast('Page Data updated successfully.','success');
            return redirect()->route('pages.index');
  
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        Page::where('id',$id)->delete();
        $action = 'Page Delete';
        $details = Auth::guard('admin')->user()->first_name . ' Page Delete at ' . now();
        $this->logAdminAction($action, $details);

        toast('Page Data updated successfully.','success');
        return redirect()->route('pages.index');
    }
}
