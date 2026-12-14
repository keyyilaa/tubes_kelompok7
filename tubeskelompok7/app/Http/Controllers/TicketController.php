<?php

namespace App\Http\Controllers;

use App\Http\Requests\Tiket\PesanTiketRequest;
use App\Models\Setting;
use App\Models\TicketOrder;
use App\Services\Tiket\PemesananTiket;

class TicketController extends Controller
{
    public function create()
    {
        return view('tickets.create', ['dates' => PemesananTiket::dates(), 'price' => Setting::price()]);
    }

    public function store(PesanTiketRequest $request, PemesananTiket $tiket)
    {
        $order = $tiket->create($request->validated());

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
