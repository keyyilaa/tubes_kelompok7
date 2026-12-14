<?php

namespace Tests\Feature;

use App\Models\Announcement;
use App\Models\Setting;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

/** FITUR 2: Pelayanan Informasi */
class InformasiTest extends TestCase
{
    use RefreshDatabase;

    public function test_info_pages_load(): void
    {
        $this->get(route('info'))->assertOk();
        $this->actingAs($this->admin())->get(route('admin.info'))->assertOk();
    }

    public function test_general_info_update(): void
    {
        $this->actingAs($this->admin());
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
}
