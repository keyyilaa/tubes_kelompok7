<?php

namespace App\Services\Payment;

use App\Models\TicketOrder;

interface PaymentGateway
{
    /**
     * Buat tagihan untuk metode yang dipilih pesanan.
     *
     * @return array{ref: string, data: array} data berisi qr_string, va_number, deeplink, dsb.
     */
    public function charge(TicketOrder $order): array;

    /** Status terbaru: paid, pending, expired, atau cancelled. */
    public function status(TicketOrder $order): string;

    public function cancel(TicketOrder $order): void;

    /** True bila tombol "Simulasikan pembayaran" boleh ditampilkan (mode demo). */
    public function isSimulator(): bool;
}
