<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Spatie\Permission\Models\Permission;
use App\Models\MenuPermission;
use Str;
use Session;

class PermissionController extends Controller
{

    public function __construct()
    {

        $this->middleware('permission:permission-view,admin', ['only' => ['index']]);
        $this->middleware('permission:permission-create,admin', ['only' => ['create','store']]);
        $this->middleware('permission:permission-edit,admin', ['only' => ['edit' ,'update']]);
        $this->middleware('permission:permission-delete,admin', ['only' => ['destroy']]);
    }
    public function index()
    {
        $permissions = Permission::orderBy('id' ,'desc')->get();
        return view('backend.roles.permissions.index', compact('permissions'));
    }

    public function create()
    {
        $menus = MenuPermission::get();
        return view('backend.roles.permissions.create',compact('menus'));
    }

    public function store(Request $request)
    {
        $request->validate(['name' => 'required|unique:permissions']);
        $name = Str::slug($request->name);
        Session::put('menu_id' , $request->menu_id);

        Permission::create(['name' =>  $name, 'guard_name' => 'admin','menu_id' => $request->menu_id]);



        toast('Permission created successfully.','success');
        return back()->with('success', 'Permission created successfully.');
    }

    public function edit(Permission $permission)
    {
        $menus = MenuPermission::get();
        return view('backend.roles.permissions.edit', compact('permission','menus'));
    }

    public function update(Request $request, Permission $permission)
    {
        $request->validate(['name' => 'required|unique:permissions,name,' . $permission->id]);
        $permission->update(['name' => $request->name , 'menu_id' => $request->menu_id]);
        return redirect()->route('permissions.index')->with('success', 'Permission updated successfully.');
    }

    public function destroy(Permission $permission)
    {
        $permission->delete();
        return redirect()->route('permissions.index')->with('success', 'Permission deleted successfully.');
    }
}
