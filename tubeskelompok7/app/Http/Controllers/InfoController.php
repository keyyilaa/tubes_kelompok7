<?php

namespace App\Http\Controllers;

use App\Models\Announcement;
use App\Models\Setting;

class InfoController extends Controller
{
    public function __invoke()
    {
        return view('pages.info', [
            'announcements' => Announcement::query()->where('status', 'aktif')->where('starts_at', '>=', today())->orderBy('starts_at')->take(4)->get(),
            'facilities' => Setting::facilities(),
        ]);
    }
}
