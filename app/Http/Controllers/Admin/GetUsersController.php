<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\User;
use App\Models\Order;

class GetUsersController extends Controller
{
    public function all_users(){
        $users = User::orderBy('id' , 'desc')->get();
        return view('backend.users.all_users',compact('users'));
    }

    public function user_profile($id){
        $orders = Order::orderBy('id','desc')->where('customer_id' , $id)->get();
        $user = User::where('id' , $id)->first();
        return view('backend.users.user_profile',compact('user','orders'));
    }



    public function customerSecretLogin($id)
    {
        $user = User::findOrFail(decrypt($id));
        auth()->guard('web')->login($user, true);
        toast('Customer panel login success.','success');
        return redirect()->route('user.dashboard');

    }


















}
