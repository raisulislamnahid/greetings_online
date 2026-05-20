<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;
use Illuminate\Support\Facades\Auth;
use Spatie\Permission\Exceptions\UnauthorizedException;

class IsAdmin 
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        if (!Auth::guard('admin')->check()) {
            return redirect()->route('admin.login');
        }
        // if($request->session()->has('admin_id')){
        //     return redirect()->intended('/admin/dashboard');
        // }else{
        //     if (Auth::guard('admin')->check() ) {
        //         $admin_id = Auth::guard('admin')->user()->id;
        //         Auth::guard('admin')->logout();
    
        //         $request->session()->put('admin_id', $admin_id);
        //         return redirect()->route('2fa.selectOpt');
        //     }
        // }



        return $next($request);
        
    }
}
