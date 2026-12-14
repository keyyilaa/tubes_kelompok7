<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Tiket\PengaturanTiketRequest;
use App\Models\Setting;
use App\Models\TicketOrder;
use App\Services\Tiket\PemesananTiket;
use Illuminate\Http\Request;

class TicketAdminController extends Controller
{
    public function index(Request $request)
    {
        $code = trim((string) $request->query('kode', ''));
        $found = null;
        if ($code !== '') {
            $code = PemesananTiket::normalizeCode($code);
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

    public function checkin(TicketOrder $order, PemesananTiket $tiket)
    {
        $back = redirect()->route('admin.tickets', ['kode' => $order->ticket_code]);

        if ($error = $tiket->checkIn($order)) {
            return $back->with('error', $error);
        }

        return $back->with('toast', "Check-in berhasil — {$order->ticket_code} masuk");
    }

    public function settings(PengaturanTiketRequest $request)
    {
        Setting::put($request->validated());

        return back()->with('toast', 'Perubahan berhasil disimpan');
    }
}
