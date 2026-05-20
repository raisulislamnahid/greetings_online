<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\PackageCategory;
use App\Models\ContactNumber;
use App\Traits\AdminActionLogger;
use Auth;

class NumberController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    use AdminActionLogger;
    public function index()
    {
        $get_data = ContactNumber::orderBy('id','desc')->get();
        $categories = PackageCategory::get();

        $action = 'Number View';
        $details = Auth::guard('admin')->user()->first_name . ' Number view at ' . now();
        $this->logAdminAction($action, $details);

        return view('backend.contactnumbers.numberlist',compact('get_data','categories'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $package_cats = PackageCategory::get();
        return view('backend.contactnumbers.createnum',compact('package_cats'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        if ($request->isMethod('post')) {
            $data = $request->all();


            $number = new ContactNumber;

            $number->name               = $data['name'];
            $number->phone              = $data['phone'];
            $number->category_id        = $data['category_id'];
            $number->save();

            $action = 'Number Created';
            $details = Auth::guard('admin')->user()->first_name . ' Number Created at ' . now();
            $this->logAdminAction($action, $details);

            toast('Number added successfully.','success');
            return redirect()->back();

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
        $package_cats = PackageCategory::get();
        $number = ContactNumber::where('id',$id)->first();
        return view('backend.contactnumbers.editnum',compact('number','package_cats'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        ContactNumber::where('id',$id)->update([
            'category_id' => $request->category_id,
            'name' => $request->name,
            'phone' => $request->phone
        ]);

        $action = 'Number Updated';
        $details = Auth::guard('admin')->user()->first_name . ' Number Updated at ' . now();
        $this->logAdminAction($action, $details);
        toast('Number updated successfully.','success');
        return redirect()->back();
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        ContactNumber::where('id',$id)->delete();
        $action = 'Number Deleted';
        $details = Auth::guard('admin')->user()->first_name . ' Number Deleted at ' . now();
        $this->logAdminAction($action, $details);

        toast('Number Deleted successfully.','success');
        return redirect()->back();
    }
}
