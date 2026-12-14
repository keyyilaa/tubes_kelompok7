<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Support\Fitur;

class DashboardController extends Controller
{
    /**
     * Isi dashboard berasal dari tiap fitur:
     * resources/views/admin/dashboard/statistik/*.blade.php (kartu angka di baris atas)
     * resources/views/admin/dashboard/panel/*.blade.php     (panel di bawahnya)
     */
    public function __invoke()
    {
        return view('admin.dashboard', [
            'stats' => Fitur::views('admin.dashboard.statistik'),
            'panels' => Fitur::views('admin.dashboard.panel'),
        ]);
    }
}
