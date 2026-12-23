<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\Api\CityController;
use App\Http\Controllers\Api\ProvinceController;
use App\Http\Controllers\Api\DistrictController;

// Autentikasi
Route::prefix('auth')->group(function () {
    Route::post('login', [AuthController::class, 'login'])
        ->middleware('throttle:5,1');

    Route::post('refresh', [AuthController::class, 'refresh']);

    Route::middleware('auth:api')->group(function () {
        Route::get('me', [AuthController::class, 'me']);
        Route::post('logout', [AuthController::class, 'logout']);
    });
});

// Semua endpoint wilayah wajib login
Route::middleware('auth:api')->group(function () {

    // Province
    Route::apiResource('provinces', ProvinceController::class)
        ->only(['index', 'show']);

    Route::apiResource('provinces', ProvinceController::class)
        ->except(['index', 'show'])
        ->middleware('can:manage-provinces');

    // City: semua user login boleh membaca
    Route::apiResource('cities', CityController::class)
        ->only(['index', 'show']);

    // City: admin dan operator boleh mengelola
    Route::apiResource('cities', CityController::class)
        ->except(['index', 'show'])
        ->middleware('can:manage-regions');

    // District: semua user login boleh membaca
    Route::apiResource('districts', DistrictController::class)
        ->only(['index', 'show']);

    // District: admin dan operator boleh mengelola
    Route::apiResource('districts', DistrictController::class)
        ->except(['index', 'show'])
        ->middleware('can:manage-regions');

    // Route kota berdasarkan provinsi
    Route::get(
        'provinces/{province}/cities',
        [CityController::class, 'indexByProvince']
    );
    // Route district berdasarkan city
    Route::get(
    'cities/{city}/districts',
    [DistrictController::class, 'indexByCity']
    );
    

    // Restore City: khusus admin
    Route::post(
        'cities/{id}/restore',
        [CityController::class, 'restore']
    )->middleware('can:restore-regions');

    // Restore District: khusus admin
    Route::post(
        'districts/{id}/restore',
        [DistrictController::class, 'restore']
    )->middleware('can:restore-regions');
});

// TEST SEMENTARA
Route::get('/ping', function () {
    return 'TES LARAVEL BERHASIL';
});
