<?php

namespace App\Http\Controllers;

use App\Models\Announcement;
use App\Models\MapPoint;
use App\Models\Setting;

class PageController extends Controller
{
    public function home()
    {
        return view('pages.home', ['price' => Setting::price()]);
    }

    public function info()
    {
        return view('pages.info', [
            'announcements' => Announcement::query()->where('status', 'aktif')->where('starts_at', '>=', today())->orderBy('starts_at')->take(4)->get(),
            'facilities' => Setting::facilities(),
        ]);
    }

    public function map()
    {
        return view('pages.map', ['points' => MapPoint::query()->orderBy('id')->get()]);
    }
}
