<?php

namespace App\Services\Tiket;

use App\Models\Setting;
use App\Models\TicketOrder;
use App\Services\Payment\PaymentGateway;
use Illuminate\Support\Carbon;
use Illuminate\Support\Collection;
use Illuminate\Validation\ValidationException;
use Throwable;

/**
 * FITUR 1: aturan bisnis penjualan tiket.
 * Dipakai bersama oleh website (Blade) dan REST API supaya hasilnya selalu sama.
 */
class PemesananTiket
{
    /** Tiket bisa dipesan untuk hari ini sampai 6 hari ke depan. */
    public const BOOKING_DAYS = 7;

    public function __construct(private PaymentGateway $gateway) {}

    /** Tanggal yang bisa dipilih. */
    public static function dates(): Collection
    {
        return collect(range(0, self::BOOKING_DAYS - 1))->map(fn ($i) => today()->addDays($i));
    }

    /** Jumlah tiket yang sudah terpakai pada sebuah tanggal (lunas, atau belum lunas tapi masih dalam batas waktu bayar). */
    public static function booked(string $date): int
    {
        return (int) TicketOrder::query()->whereDate('visit_date', $date)->whereIn('payment_status', ['paid', 'pending', 'unpaid'])
            ->where(fn ($q) => $q->where('payment_status', 'paid')->orWhere('expires_at', '>', now()))
            ->selectRaw('COALESCE(SUM(adult_qty + child_qty), 0) as total')->value('total');
    }

    public static function remaining(string $date): int
    {
        return max(0, (int) Setting::get('kuota_harian') - self::booked($date));
    }

    /**
     * Buat pesanan baru. Harga selalu diambil dari pengaturan server, bukan dari pengirim.
     *
     * @param  array  $data  hasil validasi PesanTiketRequest
     * @param  array  $extra  kolom tambahan, misalnya user_id dari API
     *
     * @throws ValidationException jumlah tiket 0 atau kuota tidak cukup
     */
    public function create(array $data, array $extra = []): TicketOrder
    {
        $qty = (int) $data['adult_qty'] + (int) $data['child_qty'];
        if ($qty < 1) {
            throw ValidationException::withMessages(['adult_qty' => 'Pilih minimal 1 tiket.']);
        }

        $date = Carbon::parse($data['visit_date'])->toDateString();
        $left = self::remaining($date);
        if ($qty > $left) {
            throw ValidationException::withMessages(['visit_date' => "Kuota tiket untuk tanggal ini tinggal {$left}. Pilih tanggal lain atau kurangi jumlah tiket."]);
        }

        $price = Setting::price();
        $order = new TicketOrder([
            'name' => $data['name'],
            'contact' => $data['contact'],
            'adult_qty' => (int) $data['adult_qty'],
            'child_qty' => (int) $data['child_qty'],
            'visit_date' => $date,
            'unit_price' => $price,
            'total' => $price * $qty,
            'payment_status' => 'unpaid',
            'expires_at' => now()->addMinutes(TicketOrder::PAYMENT_MINUTES),
        ]);
        $order->forceFill($extra)->save();

        return $order;
    }

    /**
     * Pilih atau ganti metode bayar, lalu buat tagihan di gateway.
     *
     * @throws \RuntimeException gateway gagal membuat tagihan
     */
    public function choosePayment(TicketOrder $order, string $method): TicketOrder
    {
        if ($order->gateway_ref) {
            $this->gateway->cancel($order); // ganti metode: batalkan tagihan lama
        }
        $order->payment_method = $method;
        $charge = $this->gateway->charge($order);

        $order->update([
            'payment_method' => $method,
            'payment_status' => 'pending',
            'payment_data' => $charge['data'],
            'gateway_ref' => $charge['ref'],
        ]);

        return $order;
    }

    /** Perbarui status: kedaluwarsa bila lewat batas waktu, lalu tanyakan ke gateway bila masih menunggu. */
    public function refresh(TicketOrder $order): TicketOrder
    {
        $order->expireIfOverdue();
        if ($order->payment_status !== 'pending') {
            return $order;
        }
        try {
            $status = $this->gateway->status($order);
        } catch (Throwable $e) {
            report($e);

            return $order;
        }
        match ($status) {
            'paid' => $order->markPaid(),
            'expired', 'cancelled' => $order->update(['payment_status' => $status]),
            default => null,
        };

        return $order;
    }

    public function cancel(TicketOrder $order): TicketOrder
    {
        if (! $order->isPaid() && ! $order->isClosed()) {
            try {
                $this->gateway->cancel($order);
            } catch (Throwable $e) {
                report($e);
            }
            $order->update(['payment_status' => 'cancelled']);
        }

        return $order;
    }

    public function isSimulator(): bool
    {
        return $this->gateway->isSimulator();
    }

    /** Mode demo: tandai lunas tanpa uang sungguhan. */
    public function simulatePaid(TicketOrder $order): TicketOrder
    {
        $order->expireIfOverdue();
        if ($order->payment_status === 'pending') {
            $order->markPaid();
        }

        return $order;
    }

    /**
     * Check-in di gerbang: hanya tiket lunas, sekali pakai, dan hanya pada tanggal kunjungannya.
     *
     * @return string|null pesan penolakan, atau null bila berhasil
     */
    public function checkIn(TicketOrder $order): ?string
    {
        if (! $order->isPaid()) {
            return 'Tiket belum lunas.';
        }
        if ($order->checked_in_at) {
            return 'Tiket ini sudah dipakai pada '.$order->checked_in_at->format('H.i').'.';
        }
        if (! $order->visit_date->isToday()) {
            return 'Tiket ini untuk tanggal '.$order->visit_date->locale('id')->isoFormat('D MMMM Y').', bukan hari ini.';
        }

        $order->update(['checked_in_at' => now()]);

        return null;
    }

    /** Ubah kode yang diketik petugas ("4821", "kmb-4821") menjadi "KMB-4821". */
    public static function normalizeCode(string $code): string
    {
        $code = strtoupper(trim($code));

        return str_starts_with($code, 'KMB-') ? $code : 'KMB-'.ltrim($code, '-');
    }
}
