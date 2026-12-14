<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\MapPoint;
use App\Http\Requests\Peta\TitikPetaRequest;

class MapAdminController extends Controller
{
    public function index()
    {
        return view('admin.map', ['points' => MapPoint::query()->orderBy('id')->get()]);
    }

    public function store(TitikPetaRequest $request)
    {
        MapPoint::create($request->validated());

        return back()->with('toast', 'Titik lokasi ditambahkan');
    }

    public function update(TitikPetaRequest $request, MapPoint $point)
    {
        $point->update($request->validated());

        return back()->with('toast', 'Titik lokasi diperbarui');
    }

    public function destroy(MapPoint $point)
    {
        $point->delete();

        return back()->with('toast', 'Titik lokasi dihapus');
    }
}
