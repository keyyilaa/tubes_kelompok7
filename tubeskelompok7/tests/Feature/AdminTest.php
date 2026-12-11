<?php

namespace Tests\Feature;

use App\Models\Announcement;
use App\Models\Complaint;
use App\Models\MapPoint;
use App\Models\Setting;
use App\Models\TicketOrder;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class AdminTest extends TestCase
{
    use RefreshDatabase;

    private function admin(): User
    {
        return User::factory()->create(['is_admin' => true]);
    }

    private function paidOrder(array $attrs = []): TicketOrder
    {
        $order = TicketOrder::create($attrs + [
            'name' => 'Rina', 'contact' => 'x', 'visit_date' => today(), 'adult_qty' => 2, 'child_qty' => 0,
            'unit_price' => 3000, 'total' => 6000, 'payment_method' => 'qris', 'payment_status' => 'pending',
        ]);
        $order->markPaid();

        return $order;
    }

    public function test_guests_and_non_admins_cannot_open_admin(): void
    {
        $this->get(route('admin.dashboard'))->assertRedirect(route('admin.login'));
        $this->actingAs(User::factory()->create())->get(route('admin.dashboard'))->assertRedirect(route('admin.login'));
    }

    public function test_admin_can_log_in_and_see_every_page(): void
    {
        $admin = $this->admin();
        $this->post(route('admin.login.store'), ['email' => $admin->email, 'password' => 'wrong'])->assertSessionHasErrors('email');
        $this->post(route('admin.login.store'), ['email' => $admin->email, 'password' => 'password'])->assertRedirect(route('admin.dashboard'));

        foreach (['admin.dashboard', 'admin.tickets', 'admin.info', 'admin.complaints', 'admin.map'] as $route) {
            $this->get(route($route))->assertOk();
        }
    }

    public function test_check_in_once_only_and_only_on_visit_date(): void
    {
        $this->actingAs($this->admin());
        $order = $this->paidOrder();
        $digits = substr($order->ticket_code, 4);

        $this->get(route('admin.tickets', ['kode' => $digits]))->assertSee($order->name)->assertSee('Konfirmasi Masuk');
        $this->post(route('admin.tickets.checkin', $order->id))->assertSessionHas('toast');
        $this->assertNotNull($order->refresh()->checked_in_at);
        $this->post(route('admin.tickets.checkin', $order->id))->assertSessionHas('error');

        $tomorrow = $this->paidOrder(['visit_date' => today()->addDay()]);
        $this->post(route('admin.tickets.checkin', $tomorrow->id))->assertSessionHas('error');
        $this->assertNull($tomorrow->refresh()->checked_in_at);
    }

    public function test_ticket_settings_and_general_info_update(): void
    {
        $this->actingAs($this->admin());
        $this->post(route('admin.tickets.settings'), ['harga_tiket' => 5000, 'kuota_harian' => 300]);
        $this->assertSame(5000, Setting::price());

        $this->post(route('admin.info.update'), ['jam_buka' => '08:00', 'jam_tutup' => '17.00', 'harga_tiket' => 4000, 'alamat' => 'Jl. Baru', 'fasilitas' => ['Musala'], 'fasilitas_baru' => 'Kantin']);
        $this->assertSame('08.00', Setting::get('jam_buka'));
        $this->assertSame(['Musala', 'Kantin'], Setting::facilities());
        $this->get(route('info'))->assertSee('08.00')->assertSee('Kantin');
    }

    public function test_announcement_crud(): void
    {
        $this->actingAs($this->admin());
        $this->post(route('admin.announcements.store'), ['title' => 'Konser', 'starts_at' => now()->addDay()->format('Y-m-d H:i'), 'status' => 'aktif']);
        $a = Announcement::firstOrFail();
        $this->get(route('info'))->assertSee('Konser');
        $this->put(route('admin.announcements.update', $a), ['title' => 'Konser Malam', 'starts_at' => $a->starts_at, 'status' => 'draf']);
        $this->get(route('info'))->assertDontSee('Konser Malam');
        $this->delete(route('admin.announcements.destroy', $a));
        $this->assertSame(0, Announcement::count());
    }

    public function test_complaint_submitted_by_visitor_and_answered_by_admin(): void
    {
        Storage::fake('public');
        $this->post(route('complaints.store'), [
            'category' => 'Fasilitas', 'name' => 'Gusti', 'location' => 'Taman Apung',
            'description' => 'Lampu taman dekat danau redup.', 'photo' => UploadedFile::fake()->image('lampu.jpg'),
        ])->assertSessionHas('complaint_sent', 'K-001');
        $c = Complaint::firstOrFail();
        Storage::disk('public')->assertExists($c->photo_path);
        $this->get(route('complaints.create'))->assertSee('Lampu taman dekat danau');

        $this->actingAs($this->admin());
        $this->get(route('admin.complaints', ['status' => 'baru']))->assertSee('K-001');
        $this->post(route('admin.complaints.update', $c), ['reply' => 'Segera kami ganti.', 'status' => 'diproses']);
        $this->assertSame('diproses', $c->refresh()->status);

        $this->get(route('complaints.create'))->assertSee('Segera kami ganti.');
    }

    public function test_map_point_crud(): void
    {
        $this->actingAs($this->admin());
        $this->post(route('admin.map.store'), ['name' => 'Kantin', 'category' => 'fasilitas', 'icon' => 'pin', 'x' => 40, 'y' => 60]);
        $p = MapPoint::firstOrFail();
        $this->get(route('map'))->assertSee('Kantin');
        $this->post(route('admin.map.store'), ['name' => 'X', 'category' => 'fasilitas', 'icon' => 'pin', 'x' => 140, 'y' => 60])->assertSessionHasErrors('x');
        $this->put(route('admin.map.update', $p), ['name' => 'Kantin Apung', 'category' => 'wahana', 'icon' => 'camera', 'x' => 10, 'y' => 10]);
        $this->assertSame('Kantin Apung', $p->refresh()->name);
        $this->delete(route('admin.map.destroy', $p));
        $this->assertSame(0, MapPoint::count());
    }

    public function test_payment_status_polling_does_not_use_up_the_login_limit(): void
    {
        $admin = $this->admin();
        $order = TicketOrder::create(['name' => 'A', 'contact' => 'b', 'visit_date' => today(), 'adult_qty' => 1, 'unit_price' => 3000, 'total' => 3000, 'expires_at' => now()->addMinutes(15)]);
        foreach (range(1, 10) as $i) {
            $this->getJson(route('payment.status', $order))->assertOk();
        }
        $this->post(route('admin.login.store'), ['email' => $admin->email, 'password' => 'password'])->assertRedirect(route('admin.dashboard'));
    }

    public function test_seeder_runs(): void
    {
        $this->seed();
        $this->assertTrue(User::where('email', 'admin@kemambang.id')->value('is_admin'));
        $this->assertNotNull(TicketOrder::where('ticket_code', 'KMB-4821')->first());
    }
}
