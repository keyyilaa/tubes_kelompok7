<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Http\Requests\Api\PesanTiketApiRequest;
use App\Http\Resources\TicketOrderResource;
use App\Models\Setting;
use App\Models\TicketOrder;
use App\Services\Payment\PaymentMethods;
use App\Services\Tiket\PemesananTiket;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;
use Illuminate\Validation\Rule;
use Throwable;

/** FITUR 1: pemesanan dan pembayaran tiket oleh pengunjung lewat REST API. */
class TicketController extends Controller
{
    public function __construct(private PemesananTiket $tiket) {}

    /** Publik: harga, kuota, dan sisa kuota per tanggal yang bisa dipesan. */
    public function availability(): JsonResponse
    {
        return response()->json(['data' => [
            'price' => Setting::price(),
            'daily_quota' => (int) Setting::get('kuota_harian'),
            'payment_minutes' => TicketOrder::PAYMENT_MINUTES,
            'dates' => PemesananTiket::dates()->map(fn ($d) => [
                'date' => $d->toDateString(),
                'remaining' => PemesananTiket::remaining($d->toDateString()),
            ])->values(),
        ]]);
    }

    /** Publik: metode pembayaran yang tersedia. */
    public function paymentMethods(): JsonResponse
    {
        return response()->json(['data' => collect(PaymentMethods::all())->map(fn ($m, $key) => [
            'key' => $key,
            'group' => $m['group'],
            'name' => $m['name'],
        ])->values()]);
    }

    /** Riwayat pesanan milik pengunjung yang login. */
    public function index(Request $request): AnonymousResourceCollection
    {
        $orders = TicketOrder::query()
            ->where('user_id', $request->user()->id)
            ->when($request->filled('status'), fn ($q) => $q->where('payment_status', $request->input('status')))
            ->latest()
            ->paginate($request->integer('per_page', 10))
            ->withQueryString();

        $orders->getCollection()->each->expireIfOverdue();

        return TicketOrderResource::collection($orders);
    }

    /** Buat pesanan. Harga dan total dihitung server, bukan dari body request. */
    public function store(PesanTiketApiRequest $request): JsonResponse
    {
        $order = $this->tiket->create($request->validated(), ['user_id' => $request->user()->id]);

        return (new TicketOrderResource($order->refresh()))
            ->additional(['message' => 'Pesanan dibuat. Pilih metode pembayaran dalam '.TicketOrder::PAYMENT_MINUTES.' menit.'])
            ->response()
            ->setStatusCode(201);
    }

    public function show(Request $request, TicketOrder $order): TicketOrderResource
    {
        $this->ensureOwner($request, $order);

        return new TicketOrderResource($this->tiket->refresh($order));
    }

    /** Pilih / ganti metode bayar dan buat tagihan. */
    public function pay(Request $request, TicketOrder $order): JsonResponse
    {
        $this->ensureOwner($request, $order);
        $data = $request->validate(['method' => ['required', Rule::in(PaymentMethods::keys())]]);

        $this->tiket->refresh($order);
        if ($conflict = $this->notPayable($order)) {
            return $conflict;
        }

        try {
            $this->tiket->choosePayment($order, $data['method']);
        } catch (Throwable $e) {
            report($e);

            return response()->json(['message' => 'Tagihan belum bisa dibuat: '.$e->getMessage()], 502);
        }

        return response()->json([
            'message' => 'Tagihan dibuat. Selesaikan pembayaran sebelum '.$order->expires_at->format('H.i').'.',
            'data' => new TicketOrderResource($order->refresh()),
        ]);
    }

    /** Mode simulasi: tandai lunas tanpa uang sungguhan (hanya bila Midtrans tidak dipakai). */
    public function simulate(Request $request, TicketOrder $order): JsonResponse
    {
        $this->ensureOwner($request, $order);
        abort_unless($this->tiket->isSimulator(), 404);

        $this->tiket->simulatePaid($order);
        if (! $order->isPaid()) {
            return response()->json(['message' => 'Pesanan belum memilih metode bayar atau sudah ditutup.', 'data' => new TicketOrderResource($order)], 409);
        }

        return response()->json(['message' => 'Pembayaran berhasil. Kode tiket: '.$order->ticket_code, 'data' => new TicketOrderResource($order)]);
    }

    public function cancel(Request $request, TicketOrder $order): JsonResponse
    {
        $this->ensureOwner($request, $order);
        $this->tiket->refresh($order);
        if ($conflict = $this->notPayable($order)) {
            return $conflict;
        }

        $this->tiket->cancel($order);

        return response()->json(['message' => 'Pesanan dibatalkan.', 'data' => new TicketOrderResource($order)]);
    }

    /** Pesanan milik orang lain dijawab 404 agar keberadaannya tidak bocor. */
    private function ensureOwner(Request $request, TicketOrder $order): void
    {
        abort_unless($order->user_id === $request->user()->id, 404);
    }

    private function notPayable(TicketOrder $order): ?JsonResponse
    {
        return match (true) {
            $order->isPaid() => response()->json(['message' => 'Pesanan sudah lunas.'], 409),
            $order->isClosed() => response()->json(['message' => 'Pesanan sudah kedaluwarsa atau dibatalkan. Buat pesanan baru.'], 409),
            default => null,
        };
    }
}
