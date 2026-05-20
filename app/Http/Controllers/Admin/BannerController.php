<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Banner;
use App\Traits\AdminActionLogger;
use Intervention\Image\Laravel\Facades\Image;
use Auth;
class BannerController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    use AdminActionLogger;
    public function __construct()
    {

        $this->middleware('permission:banner-view,admin', ['only' => ['index']]);
        $this->middleware('permission:banner-create,admin', ['only' => ['create']]);
        $this->middleware('permission:banner-edit,admin', ['only' => ['edit']]);
        $this->middleware('permission:banner-delete,admin', ['only' => ['destroy']]);
    }


    public function index()
    {
        $get_data = Banner::orderBy('id' , 'desc')->get();
        return view('backend.banners.bannerlist')->with(compact('get_data'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('backend.banners.createbanner');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        if ($request->isMethod('post')) {
            $data = $request->all();
            $banner = new Banner;
            if($request->hasFile('image')){

                $image = $request->file('image');
                $filename = time() . '.' . $image->getClientOriginalExtension();
                $image = Image::read($image);
                // Resize image
                $image->resize(1060, 1000, function ($constraint) {
                    $constraint->aspectRatio();
                })->save(public_path('assets/images/banners/' . $filename));
                $banner->image = $filename;
            }


            $banner->title      = $data['title'];
            $banner->subtitle   = $data['subtitle'];
            $banner->price      = $data['price'];
            $banner->link      = $data['link'];

            $action = 'Banner Created';
            $details = Auth::guard('admin')->user()->first_name . ' Banner Created at ' . now();
            $this->logAdminAction($action, $details);

            $banner->save();
            toast('Banner Created successfully.','success');
            return redirect()->route('banner.index');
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
        $data = Banner::where('id',$id)->first();
        return view('backend.banners.editbanner',compact('data'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {

        $data = $request->all();
        if(!empty($data['image'])){

            $image = $request->file('image');
            $filename = time() . '.' . $image->getClientOriginalExtension();
            $image = Image::read($image);
            // Resize image
            $image->resize(1060, 1000, function ($constraint) {
                $constraint->aspectRatio();
            })->save(public_path('assets/images/banners/' . $filename));
            $image = $filename;
        }else{
            $image =  $data['c_image'];
        }

        Banner::where('id',$id)->update([
            'title'     => $data['title'],
            'subtitle'     => $data['subtitle'],
            'price'     => $data['price'],
            'link'     => $data['link'],
            'image'     => $image,
            'status'    => $data['status']
        ]);

        $action = 'Banner updated';
        $details = Auth::guard('admin')->user()->first_name . ' Banner updated at ' . now();
        $this->logAdminAction($action, $details);

        toast('Banner updated successfully.','success');
        return redirect()->route('banner.index');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        Banner::where('id',$id)->delete();

        $action = 'Banner deleted';
        $details = Auth::guard('admin')->user()->first_name . ' Blog deleted at ' . now();
        $this->logAdminAction($action, $details);

        toast('Banner deleted successfully.','success');
        return back();
    }

    public function updateStatus(Request $request,$id){
        $request->validate([
            'id' => 'required|integer',
            'status' => 'required|string|in:active,inactive',
        ]);
    
        $item = Banner::find($request->id);
    
        if (!$item) {
            return response()->json(['message' => 'Item not found'], 404);
        }
    
        $item->status = $request->status;
        $item->save();

        $action = 'Banner status update';
        $details = Auth::guard('admin')->user()->first_name . ' Banner status update at ' . now();
        $this->logAdminAction($action, $details);

        return response()->json(['message' => 'Status updated successfully']);
    }




}
