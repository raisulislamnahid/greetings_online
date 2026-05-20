<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Admin;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\ServiceProvider;
use Brian2694\Toastr\Facades\Toastr;
use Illuminate\Support\Facades\DB;
use Spatie\Permission\Models\Role;
use Spatie\Permission\Models\Permission;
use Illuminate\Support\Str;
use App\Traits\CreateSlug;
use App\Traits\AdminActionLogger;
use Mail;
use Auth;
use App\Mail\AdminSetPass;
use App\Mail\AdminPassReset;

class AdminController extends Controller
{
    use CreateSlug;
    use AdminActionLogger;
    public function __construct()
    {

        $this->middleware('permission:admin-view,admin', ['only' => ['adminusers']]);
        $this->middleware('permission:admin-create,admin', ['only' => ['usercreate' ,'usersave']]);
        $this->middleware('permission:admin-edit,admin', ['only' => ['useredit']]);
        $this->middleware('permission:admin-delete,admin', ['only' => ['destroy']]);
    }

    public function adminusers(){

        $users = Admin::all()->groupBy('role');

        return view('backend.admins.users')->with(compact('users'));
    }

    public function usercreate(){
        $roles = Role::pluck('name','name')->all();
        return view('backend.admins.create',['roles' => $roles]);
    }
    public function usersave(Request $request){
        $validatedData = $request->validate([

            // 'username' => 'unique:admins,username',
            'phone' => 'unique:admins,phone',
            'email' => 'unique:admins,email',
            'username' => 'unique:admins,username',

        ], [

            'phone.unique' => 'already has a phone number.',
            'email.unique' => 'already has a email.',
            'username.unique' => 'already has a username.',

        ]);
        if ($request->isMethod('post')) {
            $data = $request->all();

            $user = new Admin;

            $randnumber = random_int(2, 4);
            $user->first_name       = $data['first_name'];
            $user->last_name        = $data['last_name'];

            $username               = $this->createUsername('admins', $data['first_name'] .$data['last_name']);
            $user->username         = $username;

            $user->password      = Hash::make('password');
            $user->calling_code      = $data['calling_code'];
            $user->role      = $data['roles'];
            $user->phone      = $data['phone'];
            $user->email      = $data['email'];
            $user->gender      = $data['gender'];
            $user->role      = $data['roles'];
            $user->status      = 0;
            if($data['gender'] == 1){
                $user->image      = 'men.jpg';
            }elseif($data['gender'] == 0){
                $user->image      = 'girl.png';
            }else{
                $user->image      = 'profile.png';
            }
            

            $verification_code = str()->random(40);
            $user->verification_code = $verification_code ;

            $user->assignRole($data['roles']);
            // $user->syncRoles($data['roles']);
            // dd($user);
            $user->save();
            $mailData = [

                'name' => $data['first_name'] .' ' .$data['last_name'],
                'username' => $username,
                'email' => $data['email'],
                'verification_code' => $verification_code 
    
            ];

            $action = 'Admin Created';
            $details = Auth::guard('admin')->user()->first_name . ' Admin Created at ' . now();
            $this->logAdminAction($action, $details);

            Mail::to($data['email'])->send(new AdminSetPass($mailData));
            toast('User added successfully.','success');
            return redirect()->route('user.users');

        }
        
    }

    public function useredit(Admin $admin, $id)
    {
        $roles = Role::pluck('name', 'name')->all();
    
        $userRoles = $admin->roles->pluck('name')->first();  


        $user = Admin::findOrFail($id);
        return view('backend.admins.edituser')->with(compact('user', 'roles', 'userRoles'));
    }
    
    public function userupdate(Request $request,$id){
        $data = $request->all();

        DB::transaction(function () use ($id, $data) {
            // Update Admin details
            Admin::where('id', $id)->update([
                'first_name' => $data['first_name'],
                'last_name'  => $data['last_name'],
                'email'  => $data['email'],
                'phone'      => $data['phone'],
                'role'      => $data['roles'],
            ]);

            // Retrieve the admin user
            $user = Admin::findOrFail($id);
            $user->assignRole($data['roles']);
            $user->syncRoles($data['roles']);
        });
        $verification_code = str()->random(40);
        $mailData = [

            'name' => $data['first_name'] .' ' .$data['last_name'],
            'username' => Admin::where('id', $id)->first()->username,
            'email' => $data['email'],
            'verification_code' => $verification_code 

        ];
        Mail::to($data['email'])->send(new AdminSetPass($mailData));

        $action = 'Admin updated';
        $details = Auth::guard('admin')->user()->first_name . ' Admin updated at ' . now();
        $this->logAdminAction($action, $details);
        // Show success message
        toast('User updated successfully.', 'success');
        return redirect()->route('user.users');
    }    
    public function adminviews($id){
        $user = Admin::where('id',$id)->first();
        return view('backend.admins.viewuser')->with(compact('user'));
    }

    public function resetPassword($email){

        
        $admin = Admin::where('email' ,$email)->first();

        $verification_code = str()->random(60);
        Admin::where('email' ,$email)->update([
            'verification_code' => $verification_code,
            'validate_time'     => now()->addMinutes(120)
        ]);
        $mailData = [

            'name' => $admin->first_name .' ' .$admin->last_name,
            'username' => $admin->username,
            'email' => $email,
            'verification_code' => $verification_code 

        ];

        Mail::to($email)->send(new AdminPassReset($mailData));
        toast('Password Send successfully.','success');
        return back();
    }
    public function adminSecretLogin($id)
    {
        
        $admin = Admin::findOrFail(decrypt($id));
        auth()->guard('admin')->login($admin, true);
        toast('Admin panel login success.','success');
        return redirect()->route('admin.dashboard');
    }






















}
