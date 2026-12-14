<?php

namespace App\Http\Controllers\Api\V1\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Tiket\PengaturanTiketRequest;
use App\Http\Resources\TicketOrderResource;
use App\Models\Setting;
use App\Models\TicketOrder;
use App\Services\Tiket\PemesananTiket;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;

/** FITUR 1: pengelolaan tiket oleh admin lewat REST API. */
class TicketController extends Controller
{
    /** Daftar pesanan; filter status, tanggal kunjungan, dan kata kunci (kode / nama). */
    public function index(Request $request): AnonymousResourceCollection
    {
        $orders = TicketOrder::query()
            ->when($request->filled('status'), fn ($q) => $q->where('payment_status', $request->input('status')))
            ->when($request->filled('date'), fn ($q) => $q->whereDate('visit_date', $request->input('date')))
            ->when($request->filled('q'), function ($q) use ($request) {
                $keyword = $request->string('q')->toString();
                $q->where(fn ($sub) => $sub->where('ticket_code', 'like', "%{$keyword}%")
                    ->orWhere('order_code', 'like', "%{$keyword}%")
                    ->orWhere('name', 'like', "%{$keyword}%"));
            })
            ->latest()
            ->paginate($request->integer('per_page', 15))
            ->withQueryString();

        return TicketOrderResource::collection($orders);
    }

    /** Cari tiket dengan kode yang ditunjukkan pengunjung di gerbang ("4821" atau "KMB-4821"). */
    public function findByCode(string $code): TicketOrderResource
    {
        return new TicketOrderResource(
            TicketOrder::query()->where('ticket_code', PemesananTiket::normalizeCode($code))->firstOrFail()
        );
    }

    /** Check-in: 409 bila belum lunas, sudah dipakai, atau bukan tanggal kunjungannya. */
    public function checkIn(TicketOrder $order, PemesananTiket $tiket): JsonResponse
    {
        if ($error = $tiket->checkIn($order)) {
            return response()->json(['message' => $error, 'data' => new TicketOrderResource($order)], 409);
        }

        return response()->json(['message' => "Check-in berhasil — {$order->ticket_code} masuk.", 'data' => new TicketOrderResource($order)]);
    }

    public function settings(PengaturanTiketRequest $request): JsonResponse
    {
        Setting::put($request->validated());

        return response()->json(['message' => 'Harga dan kuota disimpan.', 'data' => [
            'price' => Setting::price(),
            'daily_quota' => (int) Setting::get('kuota_harian'),
        ]]);
    }
}
