<?php

namespace App\Services\Payment;

use App\Models\TicketOrder;

/**
 * Gateway tiruan untuk pengembangan & presentasi: tidak ada uang yang berpindah.
 * Nomor VA dan kode QR dibuat lokal; pembayaran ditandai lunas lewat tombol simulasi.
 */
class SimulatorGateway implements PaymentGateway
{
    private const VA_PREFIX = ['bca' => '80770', 'bni' => '8808', 'bri' => '88810', 'mandiri' => '89508', 'permata' => '8625', 'bsi' => '9347'];

    public function charge(TicketOrder $order): array
    {
        $method = PaymentMethods::find($order->payment_method);
        $ref = 'SIM-'.$order->order_code.'-'.now()->format('His');
        $data = [];

        if ($method['group'] === 'va') {
            $prefix = self::VA_PREFIX[$method['bank']];
            $data['va_number'] = $prefix.str_pad((string) random_int(0, 10 ** (16 - strlen($prefix)) - 1), 16 - strlen($prefix), '0', STR_PAD_LEFT);
        } else {
            // QRIS dan e-wallet sama-sama bisa dibayar dengan QR.
            $data['qr_string'] = "KEMAMBANGGO-DEMO|{$order->order_code}|Rp{$order->total}";
        }

        return ['ref' => $ref, 'data' => $data];
    }

    public function status(TicketOrder $order): string
    {
        return $order->isPaid() ? 'paid' : 'pending';
    }

    public function cancel(TicketOrder $order): void {}

    public function isSimulator(): bool
    {
        return true;
    }
}
