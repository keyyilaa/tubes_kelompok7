<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Http\Resources\MapPointResource;
use App\Models\MapPoint;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;

/** FITUR 4: peta denah untuk umum. */
class MapPointController extends Controller
{
    /** Semua titik; filter kategori (wahana / fasilitas) dan kata kunci nama. */
    public function index(Request $request): AnonymousResourceCollection
    {
        return MapPointResource::collection(
            MapPoint::query()
                ->when($request->filled('category'), fn ($q) => $q->where('category', $request->input('category')))
                ->when($request->filled('q'), fn ($q) => $q->where('name', 'like', '%'.$request->string('q').'%'))
                ->orderBy('id')
                ->get()
        )->additional(['meta' => [
            'map_image' => asset('images/peta-kemambang.jpg'),
            'categories' => MapPoint::CATEGORIES,
            'icons' => MapPoint::ICONS,
        ]]);
    }

    public function show(MapPoint $point): MapPointResource
    {
        return new MapPointResource($point);
    }
}
