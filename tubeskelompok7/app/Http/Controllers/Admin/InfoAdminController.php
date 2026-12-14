<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Announcement;
use App\Models\Setting;
use App\Http\Requests\Informasi\InfoUmumRequest;
use App\Http\Requests\Informasi\PengumumanRequest;

class InfoAdminController extends Controller
{
    public function index()
    {
        $active = Setting::facilities();
        $all = array_values(array_unique(array_merge(json_decode(Setting::DEFAULTS['fasilitas'], true), $active)));

        return view('admin.info', [
            'announcements' => Announcement::query()->orderByDesc('starts_at')->get(),
            'allFacilities' => $all,
            'facilities' => $active,
        ]);
    }

    public function update(InfoUmumRequest $request)
    {
        Setting::put($request->settings());

        return back()->with('toast', 'Perubahan berhasil disimpan');
    }

    public function storeAnnouncement(PengumumanRequest $request)
    {
        Announcement::create($request->validated());

        return back()->with('toast', 'Pengumuman ditambahkan');
    }

    public function updateAnnouncement(PengumumanRequest $request, Announcement $announcement)
    {
        $announcement->update($request->validated());

        return back()->with('toast', 'Pengumuman diperbarui');
    }

    public function destroyAnnouncement(Announcement $announcement)
    {
        $announcement->delete();

        return back()->with('toast', 'Pengumuman dihapus');
    }
}
