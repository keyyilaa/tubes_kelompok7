<?php

namespace Database\Seeders\Fitur;

use App\Models\Setting;
use App\Models\TicketOrder;
use Illuminate\Database\Seeder;

/** FITUR 1: penjualan 7 hari terakhir untuk grafik dashboard + tiket contoh KMB-4821. */
class TiketSeeder extends Seeder
{
    public function run(): void
    {
        if (TicketOrder::count() === 0) {
            $names = ['Rina Putri', 'Budi Santoso', 'Dewi Lestari', 'Agus Wibowo', 'Sari Utami', 'Gusti', 'Keyla Imanda'];
            $price = Setting::price();
            // Tiket contoh dari desain: KMB-4821, belum dipakai, untuk hari ini.
            // Dibuat lebih dulu supaya kode acak di bawah tidak mungkin sama dengan KMB-4821 / T-0312.
            (new TicketOrder([
                'name' => 'Keyla Imanda', 'contact' => 'keyla@contoh.id', 'visit_date' => today(), 'adult_qty' => 2, 'child_qty' => 0,
                'unit_price' => $price, 'total' => 2 * $price, 'payment_method' => 'qris', 'payment_status' => 'paid', 'paid_at' => now(),
            ]))->forceFill(['ticket_code' => 'KMB-4821', 'order_code' => 'T-0312'])->save();

            // Penjualan 7 hari terakhir untuk grafik dashboard.
            foreach (range(6, 0) as $daysAgo) {
                foreach (range(1, random_int(2, 6)) as $n) {
                    $qty = random_int(1, 4);
                    $at = today()->subDays($daysAgo)->setTime(random_int(7, 16), random_int(0, 59));
                    $order = TicketOrder::create([
                        'name' => $names[array_rand($names)], 'contact' => '0812xxxx', 'visit_date' => $at->toDateString(),
                        'adult_qty' => $qty, 'child_qty' => 0, 'unit_price' => $price, 'total' => $qty * $price,
                        'payment_method' => 'qris', 'payment_status' => 'pending', 'expires_at' => $at->copy()->addMinutes(15),
                    ]);
                    $order->markPaid();
                    $order->forceFill(['paid_at' => $at, 'created_at' => $at])->save();
                }
            }
        }
    }
}
