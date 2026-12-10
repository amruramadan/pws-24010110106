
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

// Province: wajib login
Route::middleware('auth:api')->group(function () {

    // Semua user yang login boleh membaca
    Route::apiResource('provinces', ProvinceController::class)
        ->only(['index', 'show']);

    // Hanya admin yang boleh menambah, mengubah, dan menghapus
    Route::apiResource('provinces', ProvinceController::class)
        ->except(['index', 'show'])
        ->middleware('can:manage-provinces');

    // Endpoint dari Pertemuan 10 tetap dipertahankan
    Route::get(
        'provinces/{province}/cities',
        [CityController::class, 'indexByProvince']
    );

    Route::apiResource('cities', CityController::class);
    Route::apiResource('districts', DistrictController::class);
});
// TEST SEMENTARA
Route::get('/ping', function () {
    return 'TES LARAVEL BERHASIL';
});