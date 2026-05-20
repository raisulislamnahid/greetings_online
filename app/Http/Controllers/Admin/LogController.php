<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\File;
use App\Models\Log;

class LogController extends Controller
{

    // public function __construct()
    // {
    //     $this->middleware('role:super-admin')->only(['showLogs']);
    // }

    public function showLogs(Request $request)
    {

        // $logPath = storage_path('logs/laravel.log');
        // if (File::exists($logPath)) {
        //     $logs = File::get($logPath);
        // } else {
        //     $logs = 'Log file not found.';
        // }
        $logs = Log::orderBy('created_at' ,'DESC');

        $startDate = $request->input('start_date');
        $endDate = $request->input('end_date');
        $name = $request->input('name');
        if (!empty($request->name)) {
            $logs->where('admin_name', 'LIKE', '%' . $name . '%');
        }
        if (!empty($request->start_date) && !empty($request->end_date)) {
            $logs->whereBetween('created_at', [
                $request->start_date,
                $request->end_date,
            ]);
        }
        

        $data['logs'] = $logs->get();


        return view('backend.system.logs.show', $data);
    }






}
