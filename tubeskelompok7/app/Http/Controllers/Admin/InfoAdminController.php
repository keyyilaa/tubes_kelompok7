<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Announcement;
use App\Models\Setting;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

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

    public function update(Request $request)
    {
        $data = $request->validate([
            'jam_buka' => ['required', 'regex:/^\d{2}[.:]\d{2}$/'],
            'jam_tutup' => ['required', 'regex:/^\d{2}[.:]\d{2}$/'],
            'harga_tiket' => ['required', 'integer', 'min:0', 'max:1000000'],
            'alamat' => ['required', 'string', 'max:200'],
            'fasilitas' => ['array'],
            'fasilitas.*' => ['string', 'max:50'],
            'fasilitas_baru' => ['nullable', 'string', 'max:50'],
        ], [], ['jam_buka' => 'jam buka', 'jam_tutup' => 'jam tutup', 'harga_tiket' => 'harga tiket']);

        $facilities = $data['fasilitas'] ?? [];
        if (! empty($data['fasilitas_baru'])) {
            $facilities[] = trim($data['fasilitas_baru']);
        }
        Setting::put([
            'jam_buka' => str_replace(':', '.', $data['jam_buka']),
            'jam_tutup' => str_replace(':', '.', $data['jam_tutup']),
            'harga_tiket' => $data['harga_tiket'],
            'alamat' => $data['alamat'],
            'fasilitas' => json_encode(array_values(array_unique($facilities))),
        ]);

        return back()->with('toast', 'Perubahan berhasil disimpan');
    }

    private function validated(Request $request): array
    {
        return $request->validate([
            'title' => ['required', 'string', 'max:120'],
            'detail' => ['nullable', 'string', 'max:160'],
            'starts_at' => ['required', 'date'],
            'status' => ['required', Rule::in(['aktif', 'draf'])],
        ], [], ['title' => 'judul', 'starts_at' => 'tanggal & jam']);
    }

    public function storeAnnouncement(Request $request)
    {
        Announcement::create($this->validated($request));

        return back()->with('toast', 'Pengumuman ditambahkan');
    }

    public function updateAnnouncement(Request $request, Announcement $announcement)
    {
        $announcement->update($this->validated($request));

        return back()->with('toast', 'Pengumuman diperbarui');
    }

    public function destroyAnnouncement(Announcement $announcement)
    {
        $announcement->delete();

        return back()->with('toast', 'Pengumuman dihapus');
    }
}
