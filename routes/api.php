<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\CityController;
use App\Http\Controllers\Api\ProvinceController;
use App\Http\Controllers\Api\DistrictController;

Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:sanctum');

Route::apiResource('provinces', ProvinceController::class);
Route::get('provinces/{province}/cities', [CityController::class, 'indexByProvince']);
Route::apiResource('cities', CityController::class);
Route::apiResource('districts', DistrictController::class);