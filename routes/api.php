<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
|
| Here is where you can register API routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| is assigned the "api" middleware group. Enjoy building your API!
|
*/

Route::middleware('auth:sanctum')->get('/user', function (Request $request) {
    return $request->user();
});

// Address API routes
Route::prefix('address')->group(function () {
    Route::get('/provinces', [App\Http\Controllers\Api\AddressController::class, 'getProvinces']);
    Route::get('/districts', [App\Http\Controllers\Api\AddressController::class, 'getDistrictsByProvince']);
    Route::get('/wards', [App\Http\Controllers\Api\AddressController::class, 'getWardsByDistrict']);
});
