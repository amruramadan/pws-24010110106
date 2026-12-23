<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\CityRequest;
use App\Http\Resources\CityResource;
use App\Models\City;
use App\Models\Province;

class CityController extends Controller
{
    public function index()
    {
        return CityResource::collection(City::orderBy('code')->paginate(10));
    }

    public function indexByProvince(Province $province)
    {
        return CityResource::collection($province->cities()->orderBy('code')->paginate(10));
    }

    public function store(CityRequest $request)
    {
        $city = City::create($request->validated());
        return new CityResource($city);
    }

    public function show(City $city)
    {
        $city->load('province');
        return new CityResource($city);
    }

    public function update(CityRequest $request, City $city)
    {
        $city->update($request->validated());
        return new CityResource($city);
    }
    public function destroy(City $city)
    {
    // Cek apakah masih memiliki District aktif
    if ($city->districts()->exists()) {
        return response()->json([
            'message' => 'City has districts.'
        ], 409);
    }

    $city->delete();

    return response()->noContent();
    }
    public function restore($id)
    {
    $city = City::withTrashed()->find($id);

    // Jika data tidak ditemukan atau belum pernah dihapus
    if (!$city || !$city->trashed()) {
        return response()->json([
            'message' => 'Data not found.'
        ], 404);
    }

    // Periksa apakah provinsi induknya sudah dihapus
    $province = Province::withTrashed()->find($city->province_id);

    if ($province && $province->trashed()) {
        return response()->json([
            'message' => 'Province is deleted.'
        ], 409);
    }

    // Kembalikan data kota
    $city->restore();

    return new CityResource($city);
    }
}