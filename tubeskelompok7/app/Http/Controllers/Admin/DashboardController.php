<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Complaint;
use App\Models\TicketOrder;

class DashboardController extends Controller
{
    public function __invoke()
    {
        $paidToday = TicketOrder::query()->where('payment_status', 'paid')->whereDate('paid_at', today());

        $days = collect(range(6, 0))->map(function ($i) {
            $day = today()->subDays($i);

            return [
                'label' => $day->locale('id')->isoFormat('ddd'),
                'value' => (int) TicketOrder::query()->where('payment_status', 'paid')->whereDate('paid_at', $day)->sum(\DB::raw('adult_qty + child_qty')),
                'today' => $i === 0,
            ];
        });

        return view('admin.dashboard', [
            'revenue' => (int) (clone $paidToday)->sum('total'),
            'sold' => (int) (clone $paidToday)->sum(\DB::raw('adult_qty + child_qty')),
            'visitors' => (int) TicketOrder::query()->whereDate('checked_in_at', today())->sum(\DB::raw('adult_qty + child_qty')),
            'newComplaints' => Complaint::query()->where('status', 'baru')->count(),
            'days' => $days,
            'max' => max(1, $days->max('value')),
            'orders' => TicketOrder::query()->whereNotNull('payment_method')->latest()->take(5)->get(),
            'complaints' => Complaint::query()->latest()->take(3)->get(),
        ]);
    }
}
