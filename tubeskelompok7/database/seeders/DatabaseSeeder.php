<?php

namespace Database\Seeders;

use App\Models\Announcement;
use App\Models\Complaint;
use App\Models\MapPoint;
use App\Models\Setting;
use App\Models\TicketOrder;
use App\Models\User;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        User::query()->updateOrCreate(['email' => 'admin@kemambang.id'], [
            'name' => 'Admin Taman',
            'password' => 'kemambang123',
            'is_admin' => true,
        ]);

        Setting::put(Setting::DEFAULTS);

        $announcements = [
            ['Pertunjukan lampu malam', 'Pukul 19.00 · Area Taman Apung', today()->next('Saturday')->setTime(19, 0), 'aktif'],
            ['Wahana perahu dibuka kembali', 'Mulai pukul 09.00', today()->setTime(9, 0), 'aktif'],
            ['Penutupan sementara area kolam', 'Perawatan rutin', today()->addDays(9)->setTime(7, 0), 'draf'],
        ];
        foreach ($announcements as [$title, $detail, $at, $status]) {
            Announcement::query()->updateOrCreate(['title' => $title], ['detail' => $detail, 'starts_at' => $at, 'status' => $status]);
        }

        $points = [
            ['Loket Tiket', 'Loket Tiket', 'fasilitas', 'ticket', 'Pintu masuk · 40 m', 51, 92],
            ['Spot Foto Taman Apung', 'Spot Foto', 'wahana', 'camera', '120 m', 25, 31],
            ['Musala', 'Musala', 'fasilitas', 'pin', '180 m', 79, 31],
            ['Pusat Informasi', 'Info', 'fasilitas', 'info', '210 m', 81, 77],
            ['Area Parkir', 'Parkir', 'fasilitas', 'parking', '300 m', 18, 77],
        ];
        foreach ($points as [$name, $label, $cat, $icon, $note, $x, $y]) {
            MapPoint::query()->updateOrCreate(['name' => $name], compact('label', 'icon', 'note', 'x', 'y') + ['category' => $cat]);
        }

        if (Complaint::count() === 0) {
            $complaints = [
                ['Sari Utami', 'Pelayanan', 'Loket Tiket', 'Petugas loket ramah dan cepat, terima kasih.', 'selesai', null],
                ['Agus Wibowo', 'Keamanan', 'Area Parkir', 'Parkir motor kurang tertata, sulit keluar saat ramai.', 'diproses', null],
                ['Dewi Lestari', 'Pelayanan', 'Loket Tiket', 'Antrean loket terlalu panjang di akhir pekan.', 'baru', null],
                ['Budi Santoso', 'Fasilitas', 'Area Parkir', 'Lampu jalur parkir mati sejak kemarin malam.', 'diproses', null],
                ['Rina Putri', 'Kebersihan', 'Area Taman Apung', 'Toilet area timur kurang bersih, tisu habis.', 'baru', 'images/toilet.jpg'],
            ];
            foreach ($complaints as $i => [$name, $cat, $loc, $desc, $status, $photo]) {
                Complaint::create(['name' => $name, 'category' => $cat, 'location' => $loc, 'description' => $desc, 'status' => $status, 'photo_path' => $photo])
                    ->forceFill(['created_at' => now()->subMinutes(10 + (4 - $i) * 90)])->save();
            }
        }

        if (TicketOrder::count() === 0) {
            $names = ['Rina Putri', 'Budi Santoso', 'Dewi Lestari', 'Agus Wibowo', 'Sari Utami', 'Gusti', 'Keyla Imanda'];
            $price = Setting::price();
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
            // Tiket contoh dari desain: KMB-4821, belum dipakai, untuk hari ini.
            $demo = TicketOrder::create([
                'name' => 'Keyla Imanda', 'contact' => 'keyla@contoh.id', 'visit_date' => today(), 'adult_qty' => 2, 'child_qty' => 0,
                'unit_price' => $price, 'total' => 2 * $price, 'payment_method' => 'qris', 'payment_status' => 'paid', 'paid_at' => now(),
            ]);
            $demo->forceFill(['ticket_code' => 'KMB-4821', 'order_code' => 'T-0312'])->save();
        }
    }
}
