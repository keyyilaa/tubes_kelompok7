<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\MapPoint;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class MapAdminController extends Controller
{
    public function index()
    {
        return view('admin.map', ['points' => MapPoint::query()->orderBy('id')->get()]);
    }

    private function validated(Request $request): array
    {
        return $request->validate([
            'name' => ['required', 'string', 'max:80'],
            'label' => ['nullable', 'string', 'max:30'],
            'category' => ['required', Rule::in(array_keys(MapPoint::CATEGORIES))],
            'icon' => ['required', Rule::in(array_keys(MapPoint::ICONS))],
            'note' => ['nullable', 'string', 'max:80'],
            'x' => ['required', 'numeric', 'between:0,100'],
            'y' => ['required', 'numeric', 'between:0,100'],
        ], [], ['name' => 'nama lokasi', 'x' => 'posisi', 'y' => 'posisi']);
    }

    public function store(Request $request)
    {
        MapPoint::create($this->validated($request));

        return back()->with('toast', 'Titik lokasi ditambahkan');
    }

    public function update(Request $request, MapPoint $point)
    {
        $point->update($this->validated($request));

        return back()->with('toast', 'Titik lokasi diperbarui');
    }

    public function destroy(MapPoint $point)
    {
        $point->delete();

        return back()->with('toast', 'Titik lokasi dihapus');
    }
}
