<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\MenuPermission;

class PermissionMenuController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function __construct()
    {

        $this->middleware('permission:permission-view,admin', ['only' => ['index']]);
        $this->middleware('permission:permission-create,admin', ['only' => ['create','store']]);
        $this->middleware('permission:permission-edit,admin', ['only' => ['edit' ,'update']]);
        $this->middleware('permission:permission-delete,admin', ['only' => ['destroy']]);
    }
    public function index()
    {
        $menus = MenuPermission::get();
        return view('backend.roles.menus.index',compact('menus'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('backend.roles.menus.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        if($request->isMethod('post')){
            $data = $request->all();

            $menu = new MenuPermission;
            $menu->name = $data['name'];
            $menu->save();

            return back();
        };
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
        $data = MenuPermission::find($id);
        return view('backend.roles.menus.edit',compact('data'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        MenuPermission::where('id' ,$id)->update([
            'name'  => $request->name
        ]);

        return redirect()->route('menus.index');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        //
    }
}
