<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Admin\LocationController;
use App\Http\Controllers\Api\ApiController;



Route::get('/districts/{id}', [LocationController::class, 'getdistricts'])->name('bd.districts');
Route::get('/upazilas/{id}', [LocationController::class, 'getupazilas'])->name('bd.upazilas');

Route::get('/districts', [ApiController::class, 'districts']);

Route::get('/get-branches', [ApiController::class, 'branches']);


Route::middleware('auth:sanctum')->get('/user', function (Request $request) {
    return $request->user();
});
