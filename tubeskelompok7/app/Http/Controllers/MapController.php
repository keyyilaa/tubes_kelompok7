<?php

namespace App\Http\Controllers;

use App\Models\MapPoint;

class MapController extends Controller
{
    public function __invoke()
    {
        return view('pages.map', ['points' => MapPoint::query()->orderBy('id')->get()]);
    }
}
