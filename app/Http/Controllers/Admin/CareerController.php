<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Career;
use App\Traits\AdminActionLogger;
use Illuminate\Support\Str;
use Intervention\Image\Laravel\Facades\Image;
use Auth;

class CareerController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    use AdminActionLogger;
    public function __construct()
    {
        $this->middleware('permission:jobpost-view,admin', ['only' => ['index']]);
        $this->middleware('permission:jobpost-create,admin', ['only' => ['create']]);
        $this->middleware('permission:jobpost-edit,admin', ['only' => ['edit']]);
        $this->middleware('permission:jobpost-delete,admin', ['only' => ['destroy']]);
    }

    public function index()
    {

        $now = date('Y-m-d');
        $jobs = Career::orderBy('id','desc')->where('deadline', '<' ,$now)->get();
        $recent_jobs = Career::orderBy('id','desc')->where('deadline', '>' ,$now)->get();

        return view('backend.career.index',compact('jobs' , 'recent_jobs'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('backend.career.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        if ($request->isMethod('post')) {
            $data = $request->all();
            
            $job = new Career;

            if($request->hasFile('image')){

                $image = $request->file('image');
                $filename = time() . '.' . $image->getClientOriginalExtension();
                $image = Image::read($image);
                // Resize image
                $image->resize(1200, 628, function ($constraint) {
                    $constraint->aspectRatio();
                })->save(public_path('assets/images/jobs/' . $filename));
                $job->image = $filename;
            }

            $job->title         = $data['title'];
            $job->slug          = random_int(100000, 999999);
            $job->short_desc       = $data['summery'];
            $job->description   = $data['description'];
            $job->job_type      = $data['job_type'];
            $job->experience      = $data['experience'];    
            $job->location      = $data['location'];
            $job->deadline      = $data['deadline'];
            $job->status      = $data['status'];
            $job->save();
            
            $action = 'Career Created';
            $details = Auth::guard('admin')->user()->first_name . ' Career Created at ' . now();
            $this->logAdminAction($action, $details);
            
            toast('Job post created seccessfully.','success');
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
        $job = Career::where('id',$id)->first();
        return view('backend.career.editjob',compact('job'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {

        if(!empty($request->image)){
            $image = $request->file('image');
                $filename = time() . '.' . $image->getClientOriginalExtension();
                $image = Image::read($image);
                // Resize image
                $image->resize(1200, 628, function ($constraint) {
                    $constraint->aspectRatio();
                })->save(public_path('assets/images/jobs/' . $filename));
                $image = $filename;
        }else{
                $image = $request->c_image;
        }

        Career::where('id',$id)->update([
            'title'             => $request->title,
            'short_desc'        => $request->summery,
            'description'       => $request->description,
            'job_type'     => $request->job_type,
            'experience'     => $request->experience,
            'location'     => $request->location,
            'deadline'     => $request->deadline,
            'status'     => $request->status,
            'image'     => $image
        ]);

        $action = 'Career updated';
        $details = Auth::guard('admin')->user()->first_name . ' Career updated at ' . now();
        $this->logAdminAction($action, $details);

        toast('Job post updated successfully.','success');
        return redirect()->route('career.index');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        Career::where('id',$id)->delete();

        $action = 'Career deleted';
        $details = Auth::guard('admin')->user()->first_name . ' Career deleted at ' . now();
        $this->logAdminAction($action, $details);

        toast('Job post updated successfully.','success');
        return redirect()->route('career.index');
    }
}
