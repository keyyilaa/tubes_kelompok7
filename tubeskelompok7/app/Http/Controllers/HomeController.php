<?php

namespace App\Http\Controllers;

use App\Models\Setting;

class HomeController extends Controller
{
    public function __invoke()
    {
        return view('pages.home', ['price' => Setting::price()]);
    }
}
