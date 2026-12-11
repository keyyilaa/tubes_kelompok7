<?php

namespace App\Services\Payment;

use App\Models\TicketOrder;
use Illuminate\Support\Facades\Http;
use RuntimeException;

/**
 * Midtrans Core API (https://docs.midtrans.com). Aktif bila MIDTRANS_SERVER_KEY diisi di .env.
 *
 * Catatan metode:
 * - QRIS, GoPay, ShopeePay  : didukung langsung oleh Core API.
 * - OVO, DANA, LinkAja      : dibayar lewat QRIS (aplikasinya bisa scan QRIS).
 * - VA BCA/BNI/BRI/Permata  : payment_type bank_transfer.
 * - VA Mandiri              : payment_type echannel (kode perusahaan + kode bayar).
 * - VA BSI                  : bank_transfer bank "bsi" — pastikan sudah aktif di akun Midtrans kamu.
 */
class MidtransGateway implements PaymentGateway
{
    public function __construct(private string $serverKey, private bool $production) {}

    private function baseUrl(): string
    {
        return $this->production ? 'https://api.midtrans.com' : 'https://api.sandbox.midtrans.com';
    }

    private function http()
    {
        return Http::withBasicAuth($this->serverKey, '')->acceptJson()->timeout(20);
    }

    public function charge(TicketOrder $order): array
    {
        $method = PaymentMethods::find($order->payment_method);
        $ref = $order->order_code.'-'.now()->format('YmdHis');

        $payload = [
            'transaction_details' => ['order_id' => $ref, 'gross_amount' => $order->total],
            'customer_details' => ['first_name' => $order->name],
            'item_details' => array_values(array_filter([
                $order->adult_qty ? ['id' => 'dewasa', 'price' => $order->unit_price, 'quantity' => $order->adult_qty, 'name' => 'Tiket Dewasa'] : null,
                $order->child_qty ? ['id' => 'anak', 'price' => $order->unit_price, 'quantity' => $order->child_qty, 'name' => 'Tiket Anak'] : null,
            ])),
            'custom_expiry' => ['expiry_duration' => TicketOrder::PAYMENT_MINUTES, 'unit' => 'minute'],
        ];

        $callback = route('payment.show', $order);
        $payload += match (true) {
            $order->payment_method === 'gopay' => ['payment_type' => 'gopay', 'gopay' => ['enable_callback' => true, 'callback_url' => $callback]],
            $order->payment_method === 'shopeepay' => ['payment_type' => 'shopeepay', 'shopeepay' => ['callback_url' => $callback]],
            $method['group'] !== 'va' => ['payment_type' => 'qris', 'qris' => ['acquirer' => 'gopay']],
            $method['bank'] === 'mandiri' => ['payment_type' => 'echannel', 'echannel' => ['bill_info1' => 'Pembayaran', 'bill_info2' => 'Tiket Taman Mas Kemambang']],
            default => ['payment_type' => 'bank_transfer', 'bank_transfer' => ['bank' => $method['bank']]],
        };

        $res = $this->http()->post($this->baseUrl().'/v2/charge', $payload)->json() ?? [];
        if (! in_array((string) ($res['status_code'] ?? ''), ['200', '201'], true)) {
            throw new RuntimeException($res['status_message'] ?? 'Gagal membuat tagihan di Midtrans.');
        }

        $actions = collect($res['actions'] ?? [])->keyBy('name');
        $data = array_filter([
            'qr_string' => $res['qr_string'] ?? null,
            'qr_url' => $actions['generate-qr-code']['url'] ?? null,
            'deeplink' => $actions['deeplink-redirect']['url'] ?? null,
            'va_number' => $res['va_numbers'][0]['va_number'] ?? $res['permata_va_number'] ?? $res['bill_key'] ?? null,
            'biller_code' => $res['biller_code'] ?? null,
        ]);

        return ['ref' => $ref, 'data' => $data];
    }

    public function status(TicketOrder $order): string
    {
        $res = $this->http()->get($this->baseUrl().'/v2/'.$order->gateway_ref.'/status')->json() ?? [];

        return static::mapStatus($res['transaction_status'] ?? 'pending');
    }

    public static function mapStatus(string $status): string
    {
        return match ($status) {
            'settlement', 'capture' => 'paid',
            'expire' => 'expired',
            'cancel', 'deny', 'failure' => 'cancelled',
            default => 'pending',
        };
    }

    public function cancel(TicketOrder $order): void
    {
        if ($order->gateway_ref) {
            $this->http()->post($this->baseUrl().'/v2/'.$order->gateway_ref.'/cancel');
        }
    }

    /** Verifikasi tanda tangan notifikasi (webhook) dari Midtrans. */
    public function validSignature(array $n): bool
    {
        $expected = hash('sha512', ($n['order_id'] ?? '').($n['status_code'] ?? '').($n['gross_amount'] ?? '').$this->serverKey);

        return hash_equals($expected, (string) ($n['signature_key'] ?? ''));
    }

    public function isSimulator(): bool
    {
        return false;
    }
}
