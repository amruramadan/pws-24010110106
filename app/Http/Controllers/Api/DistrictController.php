<?php

namespace App\Http\Controllers\Api;

use App\Models\City;
use App\Http\Controllers\Controller;
use App\Http\Requests\DistrictRequest;
use App\Http\Resources\DistrictResource;
use App\Models\District;
class DistrictController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        return DistrictResource::collection(District::with('city')->orderBy('code')->paginate(10));
    }
    public function indexByCity(City $city)
    {
    return DistrictResource::collection(
        $city->districts()
            ->with('city')
            ->orderBy('code')
            ->paginate(10)
    );
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(DistrictRequest $request)
    {
        $district = District::create($request->validated());
        $district->load('city');
        return new DistrictResource($district);
    }

    /**
     * Display the specified resource.
     */
    public function show(District $district)
    {
        $district->load('city');
        return new DistrictResource($district);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(DistrictRequest $request, District $district)
    {
        $district->update($request->validated());
        $district->load('city');
        return new DistrictResource($district);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(District $district)
    {
        $district->delete();
        return response()->noContent();
    }
    public function restore($id)
    {
    $district = District::withTrashed()->find($id);

    // Jika data tidak ditemukan atau belum dihapus
    if (!$district || !$district->trashed()) {
        return response()->json([
            'message' => 'Data not found.'
        ], 404);
    }

    // Periksa apakah city induknya sudah dihapus
    $city = City::withTrashed()->find($district->city_id);

    if ($city && $city->trashed()) {
        return response()->json([
            'message' => 'City is deleted.'
        ], 409);
    }

    // Kembalikan data district
    $district->restore();

    return new DistrictResource($district->load('city'));
    }
}
