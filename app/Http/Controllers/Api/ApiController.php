<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;



class ApiController extends Controller
{
    public function districts()

    {
        $districts = Http::withHeaders([

            'Authorization' => 'token' 

        ])->get('https://dfninternet.com/api/districts/5');

        $districtData = $districts->json();

    }

    public function branches(){
        //$branches = Http::get('https://erp.dfnbd.net/API/get_com_info');
        $response = Http::get('https://erp.dfnbd.net/API/get_com_info');

        $response->json();

        // return response()->json([
        //     'success'       => true,
        //     'branches'       => $branches
        // ]);

    }






















}
