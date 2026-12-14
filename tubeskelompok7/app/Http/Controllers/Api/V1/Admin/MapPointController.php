<?php

namespace App\Http\Controllers\Api\V1\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Peta\TitikPetaRequest;
use App\Http\Resources\MapPointResource;
use App\Models\MapPoint;
use Illuminate\Http\JsonResponse;

/** FITUR 4: admin mengelola titik di peta. */
class MapPointController extends Controller
{
    public function store(TitikPetaRequest $request): JsonResponse
    {
        $point = MapPoint::create($request->validated());

        return (new MapPointResource($point))->additional(['message' => 'Titik lokasi ditambahkan.'])->response()->setStatusCode(201);
    }

    public function update(TitikPetaRequest $request, MapPoint $point): JsonResponse
    {
        $point->update($request->validated());

        return response()->json(['message' => 'Titik lokasi diperbarui.', 'data' => new MapPointResource($point)]);
    }

    public function destroy(MapPoint $point): JsonResponse
    {
        $point->delete();

        return response()->json(['message' => 'Titik lokasi dihapus.']);
    }
}
