<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Log;

use Illuminate\Http\Request;
use App\Models\Admin;
use App\Models\Package;
use App\Models\Branch;
use App\Traits\AdminActionLogger;
use App\Models\PackageCategory;
use App\Models\PackageAvailable;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\DB;
use Intervention\Image\Laravel\Facades\Image;
use Auth;

class PackageController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    use AdminActionLogger;
    public function __construct()
    {

        $this->middleware('permission:home-view-packages,admin', ['only' => ['homeInternet','index' ]]);
        $this->middleware('permission:corporate-view-packages,admin', ['only' => ['corporateInternet','index' ]]);
        // $this->middleware('permission:home-create-packages,admin', ['only' => ['create' ,'store']]);
        $this->middleware('permission:home-edit-packages,admin', ['only' => ['edit' ,'update']]);
        $this->middleware('permission:home-delete-packages,admin', ['only' => ['destroy']]);
    }


    public function index()
    {
       
        $packages = Package::orderBy('id' , 'desc')->get();
        return view('backend.packages.packindex')->with(compact('packages'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $branches = Branch::orderBy('name')->get();
        $categories = PackageCategory::get();
        return view('backend.packages.packcreate')->with(compact('branches','categories'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        if ($request->isMethod('post')) {
            $data = $request->all();

            $pack = new Package;

            if($request->hasFile('image')){

            $image = $request->file('image');
            $filename = time() . '.' . $image->getClientOriginalExtension();
            $image = Image::read($image);
            // Resize image
            $image->resize(40, 39, function ($constraint) {
                $constraint->aspectRatio();
            })->save(public_path('assets/images/packages/' . $filename));
            $pack->image = $filename;
            }
            // if(!empty($data['availablity'])){
            //     $availablity = implode(',', $data['availablity']);
            // }else{
            //     $availablity = null;
            // }
            

            $pack->erp_id                 = 0;
            $pack->srvname                 = 0;
            $pack->descr                 = 0;
            $pack->baseprice                 = 0;
            $pack->name                 = $data['name'];
            $pack->type             = $data['type'];
            $pack->speed          = $data['speed'];
            $pack->price           = $data['price'];
            $pack->speed_mode        = $data['speed_mode'];
            $pack->connection_media     = $data['connection_media'];
            $pack->connection_charge     = $data['connection_charge'];

            // $pack->availablity               = $availablity;
            // $pack->image               = '<i class="flaticon-connection"></i>';

            $pack->save();

            if(!empty($data['availablity'])){
                $pack_id = $pack->id;
                $availables = $data['availablity'];
                foreach($availables as $available){
                    $packavailable[] = [                
                        'package_id'   => $pack_id,
                        'branche_id'        => $available
                    ]; 
                }
                PackageAvailable::insert($packavailable);
    
            }

            toast('New Package Created successfully.','success');
            return redirect()->route('packages.index');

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

        $branches = Branch::orderBy('name')->get();
        $data = Package::where('id',$id)->first();
        $categories = PackageCategory::get();
        $types = DB::table('package_types')->get();
        $otts =  DB::table('ott_platforms')->get();
        return view('backend.packages.packedit')->with(compact('data','branches','categories','types','otts'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $data = $request->all();
        if(!empty($data['availablity'])){
            $availablity = implode(',', $data['availablity']);
        }else{
            $availablity = Package::where('id',$id)->first()->availablity;
        }
        if(!empty($data['ottes'])){
            $ottes = implode(',', $data['ottes']);
        }else{
            $ottes = null;
        }
        
        Package::where('id',$id)->update([
            'name'                  => $data['name'],
            'type'                  => $data['type'],
            'speed'          => $data['speed'],
            'price'           => $data['price'],
            'speed_mode'        => $data['speed_mode'],
            'connection_media'     => $data['connection_media'],
            'connection_charge'     => $data['connection_charge'],  
            'additional_info'     => $data['additional_info'] ?? null,  
            'ottes'               => $ottes,
            'availablity'               => $availablity
        ]);
        
        $action = 'Package updated';
        $details = Auth::guard('admin')->user()->first_name . ' Package updated at ' . now();
        $this->logAdminAction($action, $details);
        
        toast('Package updated successfully.','success');
        return redirect()->route('packages.homeInternet');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        //
    }

    public function homeInternet(){

        $homepackages = Package::where('type' , 1)->get();

        return view('backend.packages.homeinternet',compact('homepackages'));
    }
    public function corporateInternet(){

        $corporatepackages = Package::where('type' , 2)->get();

        return view('backend.packages.corporateInternet',compact('corporatepackages'));
    }






}
