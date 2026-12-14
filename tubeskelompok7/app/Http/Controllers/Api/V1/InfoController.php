<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Http\Resources\AnnouncementResource;
use App\Models\Announcement;
use App\Models\Setting;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;

/** FITUR 2: informasi taman untuk umum. */
class InfoController extends Controller
{
    public function show(): JsonResponse
    {
        return response()->json(['data' => [
            'opening_hours' => ['open' => Setting::get('jam_buka'), 'close' => Setting::get('jam_tutup')],
            'ticket_price' => Setting::price(),
            'address' => Setting::get('alamat'),
            'full_address' => Setting::get('alamat_lengkap'),
            'facilities' => Setting::facilities(),
        ]]);
    }

    /** Pengumuman aktif yang belum lewat, urut dari yang terdekat. */
    public function announcements(Request $request): AnonymousResourceCollection
    {
        return AnnouncementResource::collection(
            Announcement::query()->where('status', 'aktif')->where('starts_at', '>=', today())->orderBy('starts_at')
                ->paginate($request->integer('per_page', 10))->withQueryString()
        );
    }
}
