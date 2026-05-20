<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Devfaysal\BangladeshGeocode\Models\Division;
use Devfaysal\BangladeshGeocode\Models\District;
use Devfaysal\BangladeshGeocode\Models\Upazila;
use App\Traits\AdminActionLogger;
use App\Models\Admin;
use App\Models\Branch;
use Intervention\Image\Laravel\Facades\Image;
use Auth;

class BranchOfficeController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    use AdminActionLogger;
    public function __construct()
    {

        $this->middleware('permission:branch-view,admin', ['only' => ['index']]);
        $this->middleware('permission:branch-create,admin', ['only' => ['create']]);
        $this->middleware('permission:branch-edit,admin', ['only' => ['edit']]);
        $this->middleware('permission:branch-delete,admin', ['only' => ['destroy']]);
    }

    public function index()
    {
        $get_data = Branch::orderBy('id','desc')->get();
        return view('backend.branches.branchindex')->with(compact('get_data'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $divisions = Division::orderBy('name')->get();
        $districts = District::orderBy('name')->get();
        return view('backend.branches.createbranch')->with(compact('divisions','districts'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {

        if ($request->isMethod('post')) {
            $data = $request->all();

            $branch = new Branch;

            $branch->name               = $data['name'];
            $branch->phone              = $data['phone'];
            $branch->email              = $data['email'];
            $branch->region             = $data['division'];
            $branch->ciity              = $data['district'];
            $branch->zone               = $data['upazila'];
            $branch->ward               = $data['ward'];
            $branch->coverage           = $data['coverage'];
            $branch->address            = $data['address'];
            $branch->google_map         = $data['giolink'];


            $branch->save();

            $action = 'Branch Created';
            $details = Auth::guard('admin')->user()->first_name . ' Branch Created at ' . now();
            $this->logAdminAction($action, $details);
            
            toast('Branch added successfully.','success');
            return redirect()->route('branches.index');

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
        $branch = Branch::where('id',$id)->first();
        return view('backend.branches.editbranch')->with(compact('branch'));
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
            $image->resize(740, 350, function ($constraint) {
                $constraint->aspectRatio();
            })->save(public_path('assets/images/branches/' . $filename));
            $image = $filename;
        }else{
            $image =  $data['c_image'];
        }


        Branch::where('id',$id)->update([
            'name'          => $data['name'],
            'coverage'      => $data['coverage'],
            'image'         => $image,
            'google_map'    => $data['giolink']
        ]);

        $action = 'Branch updated';
        $details = Auth::guard('admin')->user()->first_name . ' Branch updated at ' . now();
        $this->logAdminAction($action, $details);

        toast('Branch Updated successfully.','success');
        return redirect()->route('branches.index');

    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        Branch::where('id',$id)->delete();

        $action = 'Branch delete';
        $details = Auth::guard('admin')->user()->first_name . ' Branch delete at ' . now();
        $this->logAdminAction($action, $details);

        toast('Branch deleted successfully.','success');
        return redirect()->route('branches.index');
    }
}
