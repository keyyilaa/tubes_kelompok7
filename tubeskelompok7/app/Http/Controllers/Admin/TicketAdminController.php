<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Setting;
use App\Models\TicketOrder;
use Illuminate\Http\Request;

class TicketAdminController extends Controller
{
    public function index(Request $request)
    {
        $code = strtoupper(trim((string) $request->query('kode', '')));
        $found = null;
        if ($code !== '') {
            $code = str_starts_with($code, 'KMB-') ? $code : 'KMB-'.ltrim($code, '-');
            $found = TicketOrder::query()->where('ticket_code', $code)->first();
        }

        return view('admin.tickets', [
            'code' => $code,
            'found' => $found,
            'searched' => $code !== '',
            'history' => TicketOrder::query()->whereDate('checked_in_at', today())->latest('checked_in_at')->take(8)->get(),
            'price' => Setting::price(),
            'quota' => (int) Setting::get('kuota_harian'),
        ]);
    }

    public function checkin(TicketOrder $order)
    {
        $back = redirect()->route('admin.tickets', ['kode' => $order->ticket_code]);

        if (! $order->isPaid()) {
            return $back->with('error', 'Tiket belum lunas.');
        }
        if ($order->checked_in_at) {
            return $back->with('error', 'Tiket ini sudah dipakai pada '.$order->checked_in_at->format('H.i').'.');
        }
        if (! $order->visit_date->isToday()) {
            return $back->with('error', 'Tiket ini untuk tanggal '.$order->visit_date->locale('id')->isoFormat('D MMMM Y').', bukan hari ini.');
        }

        $order->update(['checked_in_at' => now()]);

        return $back->with('toast', "Check-in berhasil — {$order->ticket_code} masuk");
    }

    public function settings(Request $request)
    {
        $data = $request->validate([
            'harga_tiket' => ['required', 'integer', 'min:0', 'max:1000000'],
            'kuota_harian' => ['required', 'integer', 'min:1', 'max:100000'],
        ], [], ['harga_tiket' => 'harga tiket', 'kuota_harian' => 'kuota harian']);
        Setting::put($data);

        return back()->with('toast', 'Perubahan berhasil disimpan');
    }
}
