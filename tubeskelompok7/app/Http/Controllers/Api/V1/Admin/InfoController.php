<?php

namespace App\Http\Controllers\Api\V1\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Informasi\InfoUmumRequest;
use App\Http\Requests\Informasi\PengumumanRequest;
use App\Http\Resources\AnnouncementResource;
use App\Models\Announcement;
use App\Models\Setting;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;

/** FITUR 2: admin mengelola informasi umum dan pengumuman. */
class InfoController extends Controller
{
    public function update(InfoUmumRequest $request): JsonResponse
    {
        Setting::put($request->settings());

        return response()->json(['message' => 'Informasi taman disimpan.', 'data' => [
            'opening_hours' => ['open' => Setting::get('jam_buka'), 'close' => Setting::get('jam_tutup')],
            'ticket_price' => Setting::price(),
            'address' => Setting::get('alamat'),
            'facilities' => Setting::facilities(),
        ]]);
    }

    /** Semua pengumuman termasuk draf; filter status opsional. */
    public function announcements(Request $request): AnonymousResourceCollection
    {
        return AnnouncementResource::collection(
            Announcement::query()->when($request->filled('status'), fn ($q) => $q->where('status', $request->input('status')))
                ->orderByDesc('starts_at')->paginate($request->integer('per_page', 15))->withQueryString()
        );
    }

    public function store(PengumumanRequest $request): JsonResponse
    {
        $announcement = Announcement::create($request->validated());

        return (new AnnouncementResource($announcement))->additional(['message' => 'Pengumuman ditambahkan.'])->response()->setStatusCode(201);
    }

    public function updateAnnouncement(PengumumanRequest $request, Announcement $announcement): JsonResponse
    {
        $announcement->update($request->validated());

        return response()->json(['message' => 'Pengumuman diperbarui.', 'data' => new AnnouncementResource($announcement)]);
    }

    public function destroy(Announcement $announcement): JsonResponse
    {
        $announcement->delete();

        return response()->json(['message' => 'Pengumuman dihapus.']);
    }
}
