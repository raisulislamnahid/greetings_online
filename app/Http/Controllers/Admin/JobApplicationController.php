<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\ApplyJob;

class JobApplicationController extends Controller
{


    public function applications(){
        $applications = ApplyJob::latest()->get();
        return view('backend.career.applications.recentjobs',compact('applications'));
    }
    public function allapplications(){
        $applications = ApplyJob::latest()->get();
        return view('backend.career.applications.allapplications',compact('applications'));
    }
    public function applicationByjob($id){
        $applications = ApplyJob::where('job_id',$id)->get();
        return view('backend.career.applications.appbyjob',compact('applications'));
    }
















}
