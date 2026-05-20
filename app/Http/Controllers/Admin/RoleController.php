<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Traits\AdminActionLogger;
use Illuminate\Support\Str;
use Spatie\Permission\Models\Role;
use App\Models\MenuPermission;
use Spatie\Permission\Models\Permission;
use DB;

class RoleController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    use AdminActionLogger;
    public function __construct()
    {

        $this->middleware('permission:role-view,admin', ['only' => ['index']]);
        $this->middleware('permission:role-create,admin', ['only' => ['create','store']]);
        $this->middleware('permission:role-edit,admin', ['only' => ['edit' ,'update']]);
        $this->middleware('permission:role-delete,admin', ['only' => ['destroy']]);
    }
    public function index()
    {
        $data['roles'] = Role::orderBy('id' , 'desc')->get();
        return view('backend.roles.index',$data);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('backend.roles.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        if($request->isMethod('post')){
            $data = $request->all();

            $role = new Role;

            $role->name = $data['name'];
            $role->guard_name  = 'admin';

            $role->save();
            $action = 'Role created';
            $details = Auth::guard('admin')->user()->first_name . ' Role created at ' . now();
            $this->logAdminAction($action, $details);
            $role->syncPermissions($request->input('permission'));
            toast('Role created successfully.','success');
            return redirect()->route('roles.index');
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
        $data = Role::where('id' ,$id)->first();
        return view('backend.roles.editrole',compact('data'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        Role::where('id' ,$id)->update([
            'name'  => $request->name
        ]);
        $action = 'Role updated';
        $details = Auth::guard('admin')->user()->first_name . ' Role updated at ' . now();
        $this->logAdminAction($action, $details);

        toast('Role Updated successfully.','success');
        return redirect()->route('roles.index');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        Role::where('id' ,$id)->delete();
        $action = 'Role delete';
        $details = Auth::guard('admin')->user()->first_name . ' Role delete at ' . now();
        $this->logAdminAction($action, $details);

        toast('Role Deleted successfully.','success');
        return redirect()->route('roles.index');
    }



    // public function permissions($id){
    //     $data = Role::where('id' ,$id)->first();
    //     return view('backend.roles.permissions',compact('data'));
    // }

    public function addPermissionToRole($roleId)
    {
        $menus= MenuPermission::get();
        $permissions = Permission::get();
        $role = Role::findOrFail($roleId);
        $rolePermissions = DB::table('role_has_permissions')
                                ->where('role_has_permissions.role_id', $role->id)
                                ->pluck('role_has_permissions.permission_id','role_has_permissions.permission_id')
                                ->all();

        return view('backend.roles.permissions', [
            'role' => $role,
            'permissions' => $permissions,
            'menus' => $menus,
            'rolePermissions' => $rolePermissions
        ]);
    }

    public function givePermissionToRole(Request $request, $roleId)
    {
        $request->validate([
            'permission' => 'required'
        ]);

        $role = Role::findOrFail($roleId);
        $role->givePermissionTo($request->permission);
        $role->syncPermissions($request->permission);
        toast('Permissions set successfully.','success');
        return redirect()->back()->with('status','Permissions added to role');
    }







}
