<?php

namespace App\Http\Controllers;

use App\Models\TicketOrder;
use App\Services\Payment\MidtransGateway;
use App\Services\Payment\PaymentGateway;
use App\Services\Payment\PaymentMethods;
use App\Services\Tiket\PemesananTiket;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Throwable;

class PaymentController extends Controller
{
    public function __construct(private PaymentGateway $gateway, private PemesananTiket $tiket) {}

    /** Pindahkan pengguna ke halaman yang sesuai dengan status pesanan. */
    private function guard(TicketOrder $order)
    {
        $order->expireIfOverdue();

        return match (true) {
            $order->isPaid() => redirect()->route('tickets.show', $order),
            $order->isClosed() => redirect()->route('payment.expired', $order),
            default => null,
        };
    }

    public function methods(TicketOrder $order)
    {
        if ($redirect = $this->guard($order)) {
            return $redirect;
        }

        return view('payment.methods', ['order' => $order, 'groups' => PaymentMethods::grouped()]);
    }

    public function choose(Request $request, TicketOrder $order)
    {
        if ($redirect = $this->guard($order)) {
            return $redirect;
        }
        $data = $request->validate(['method' => ['required', Rule::in(PaymentMethods::keys())]], ['method.required' => 'Pilih metode pembayaran dulu.']);

        try {
            $this->tiket->choosePayment($order, $data['method']);
        } catch (Throwable $e) {
            report($e);

            return back()->withErrors(['method' => 'Tagihan belum bisa dibuat: '.$e->getMessage()]);
        }

        return redirect()->route('payment.show', $order);
    }

    public function show(TicketOrder $order)
    {
        if ($redirect = $this->guard($order)) {
            return $redirect;
        }
        if (! $order->payment_method) {
            return redirect()->route('payment.methods', $order);
        }

        $method = $order->methodInfo();

        return view('payment.'.$method['group'], [
            'order' => $order,
            'method' => $method,
            'simulator' => $this->gateway->isSimulator(),
        ]);
    }

    /** Tombol "Cek Status Pembayaran". */
    public function check(TicketOrder $order)
    {
        $this->tiket->refresh($order);

        if ($order->isPaid()) {
            return redirect()->route('tickets.show', $order)->with('just_paid', true);
        }

        return $this->guard($order) ?? back()->with('notice', 'Pembayaran belum kami terima. Selesaikan pembayaran lalu cek lagi.');
    }

    /** Dipanggil berkala oleh halaman pembayaran (polling) agar pindah otomatis setelah lunas. */
    public function status(TicketOrder $order)
    {
        $this->tiket->refresh($order);

        return response()->json([
            'status' => $order->payment_status,
            'redirect' => match (true) {
                $order->isPaid() => route('tickets.show', $order),
                $order->isClosed() => route('payment.expired', $order),
                default => null,
            },
        ]);
    }

    public function cancel(TicketOrder $order)
    {
        $this->tiket->cancel($order);

        return redirect()->route('payment.expired', $order);
    }

    public function expired(TicketOrder $order)
    {
        $order->expireIfOverdue();
        if (! $order->isClosed()) {
            return redirect()->route('payment.show', $order);
        }

        return view('payment.expired', ['order' => $order]);
    }

    /** Pesan ulang dengan data yang sama setelah kedaluwarsa. */
    public function retry(TicketOrder $order)
    {
        if (! $order->isClosed()) {
            return redirect()->route('payment.show', $order);
        }
        $new = TicketOrder::create($order->only(['name', 'contact', 'adult_qty', 'child_qty', 'unit_price', 'total']) + [
            'visit_date' => $order->visit_date->isPast() && ! $order->visit_date->isToday() ? today() : $order->visit_date,
            'payment_status' => 'unpaid',
            'expires_at' => now()->addMinutes(TicketOrder::PAYMENT_MINUTES),
        ]);

        return redirect()->route('payment.methods', $new);
    }

    /** Mode demo: tandai lunas tanpa uang sungguhan. */
    public function simulate(TicketOrder $order)
    {
        abort_unless($this->tiket->isSimulator(), 404);
        $this->tiket->simulatePaid($order);

        return $order->isPaid()
            ? redirect()->route('tickets.show', $order)->with('just_paid', true)
            : redirect()->route('payment.expired', $order);
    }

    /** Webhook notifikasi pembayaran dari Midtrans. */
    public function notify(Request $request)
    {
        abort_unless($this->gateway instanceof MidtransGateway, 404);
        $n = $request->all();
        abort_unless($this->gateway->validSignature($n), 403);

        $order = TicketOrder::query()->where('gateway_ref', $n['order_id'] ?? '')->firstOrFail();
        match (MidtransGateway::mapStatus($n['transaction_status'] ?? '')) {
            'paid' => $order->markPaid(),
            'expired' => $order->isPaid() ?: $order->update(['payment_status' => 'expired']),
            'cancelled' => $order->isPaid() ?: $order->update(['payment_status' => 'cancelled']),
            default => null,
        };

        return response()->json(['ok' => true]);
    }
}
