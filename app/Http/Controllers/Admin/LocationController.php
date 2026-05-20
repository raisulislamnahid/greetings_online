<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Devfaysal\BangladeshGeocode\Models\Division;
use Devfaysal\BangladeshGeocode\Models\District;
use Devfaysal\BangladeshGeocode\Models\Upazila;
use Devfaysal\BangladeshGeocode\Models\Union;
use Illuminate\Http\Request;
use App\Models\BlogCategory;

class LocationController extends Controller
{
    
    public function countries(){
        $get_data = BlogCategory::get();
        return view('backend.location.country.countries')->with(compact('get_data'));
    }
    public function divisions(){
        $get_data = Division::get();
        return view('backend.location.divisions')->with(compact('get_data'));
    }
    public function districts(){
        $get_data = District::get();
        return view('backend.location.districts')->with(compact('get_data'));
    }
    public function upazilas(){
        $get_data = Upazila::get();
        return view('backend.location.upazilas')->with(compact('get_data'));
    }    
    public function getdistricts(Request $request ,$id){
        $districts = District::where('division_id',$id)->orderBy('name')->get();
        return response()->json([
            'status' => 'success',
            'districts' => $districts,
        ]);
    }    
    public function getupazilas(Request $request ,$id){
        $upazilas = Upazila::where('district_id',$id)->orderBy('name')->get();
        return response()->json([
            'status' => 'success',
            'upazilas' => $upazilas,
        ]);
    }


































}
