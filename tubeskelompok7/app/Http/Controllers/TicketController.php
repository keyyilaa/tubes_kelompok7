<?php

namespace App\Http\Controllers;

use App\Models\Setting;
use App\Models\TicketOrder;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;

class TicketController extends Controller
{
    public const BOOKING_DAYS = 7;

    public function create()
    {
        $dates = collect(range(0, self::BOOKING_DAYS - 1))->map(fn ($i) => today()->addDays($i));

        return view('tickets.create', ['dates' => $dates, 'price' => Setting::price()]);
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'visit_date' => ['required', 'date', 'after_or_equal:today', 'before:'.today()->addDays(self::BOOKING_DAYS)->toDateString()],
            'adult_qty' => ['required', 'integer', 'min:0', 'max:20'],
            'child_qty' => ['required', 'integer', 'min:0', 'max:20'],
            'name' => ['required', 'string', 'max:100'],
            'contact' => ['required', 'string', 'max:100'],
        ], [], [
            'visit_date' => 'tanggal kunjungan', 'adult_qty' => 'jumlah dewasa', 'child_qty' => 'jumlah anak',
            'name' => 'nama lengkap', 'contact' => 'email / no. WhatsApp',
        ]);

        $qty = $data['adult_qty'] + $data['child_qty'];
        if ($qty < 1) {
            return back()->withInput()->withErrors(['adult_qty' => 'Pilih minimal 1 tiket.']);
        }

        $date = Carbon::parse($data['visit_date'])->toDateString();
        $booked = TicketOrder::query()->whereDate('visit_date', $date)->whereIn('payment_status', ['paid', 'pending', 'unpaid'])
            ->where(fn ($q) => $q->where('payment_status', 'paid')->orWhere('expires_at', '>', now()))
            ->selectRaw('COALESCE(SUM(adult_qty + child_qty), 0) as total')->value('total');
        $quota = (int) Setting::get('kuota_harian');
        if ($booked + $qty > $quota) {
            return back()->withInput()->withErrors(['visit_date' => 'Kuota tiket untuk tanggal ini tinggal '.max(0, $quota - $booked).'. Pilih tanggal lain atau kurangi jumlah tiket.']);
        }

        $price = Setting::price();
        $order = TicketOrder::create($data + [
            'visit_date' => $date,
            'unit_price' => $price,
            'total' => $price * $qty,
            'payment_status' => 'unpaid',
            'expires_at' => now()->addMinutes(TicketOrder::PAYMENT_MINUTES),
        ]);

        return redirect()->route('payment.methods', $order);
    }

    public function show(TicketOrder $order)
    {
        if (! $order->isPaid()) {
            return redirect()->route('payment.show', $order);
        }

        return view('tickets.show', ['order' => $order]);
    }
}
