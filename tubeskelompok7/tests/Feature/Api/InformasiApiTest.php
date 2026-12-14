<?php

namespace Tests\Feature\Api;

use App\Models\Announcement;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Laravel\Sanctum\Sanctum;
use Tests\TestCase;

/** FITUR 2 (REST API): informasi taman dan pengumuman. */
class InformasiApiTest extends TestCase
{
    use RefreshDatabase;

    public function test_public_info_and_only_active_upcoming_announcements(): void
    {
        Announcement::create(['title' => 'Konser', 'starts_at' => now()->addDay(), 'status' => 'aktif']);
        Announcement::create(['title' => 'Rahasia', 'starts_at' => now()->addDay(), 'status' => 'draf']);
        Announcement::create(['title' => 'Kemarin', 'starts_at' => now()->subDays(2), 'status' => 'aktif']);

        $this->getJson('/api/v1/info')->assertOk()->assertJsonStructure(['data' => ['opening_hours' => ['open', 'close'], 'ticket_price', 'address', 'facilities']]);
        $this->getJson('/api/v1/announcements')->assertOk()->assertJsonCount(1, 'data')->assertJsonPath('data.0.title', 'Konser');
    }

    public function test_admin_updates_info(): void
    {
        Sanctum::actingAs($this->admin(), ['admin']);
        $this->putJson('/api/v1/admin/info', ['jam_buka' => '08:00', 'jam_tutup' => '17.00', 'harga_tiket' => 4000, 'alamat' => 'Jl. Baru', 'fasilitas' => ['Musala'], 'fasilitas_baru' => 'Kantin'])
            ->assertOk()->assertJsonPath('data.opening_hours.open', '08.00')->assertJsonPath('data.facilities', ['Musala', 'Kantin']);
        $this->putJson('/api/v1/admin/info', ['jam_buka' => 'pagi'])->assertUnprocessable()->assertJsonValidationErrors(['jam_buka', 'jam_tutup', 'alamat']);
    }

    public function test_admin_announcement_crud(): void
    {
        Sanctum::actingAs($this->admin(), ['admin']);
        $id = $this->postJson('/api/v1/admin/announcements', ['title' => 'Konser', 'starts_at' => now()->addDay()->format('Y-m-d H:i'), 'status' => 'aktif'])
            ->assertCreated()->json('data.id');
        $this->putJson("/api/v1/admin/announcements/{$id}", ['title' => 'Konser Malam', 'starts_at' => now()->addDay()->format('Y-m-d H:i'), 'status' => 'draf'])
            ->assertOk()->assertJsonPath('data.status', 'draf');
        $this->getJson('/api/v1/admin/announcements?status=draf')->assertOk()->assertJsonCount(1, 'data');
        $this->postJson('/api/v1/admin/announcements', ['status' => 'terbit'])->assertUnprocessable()->assertJsonValidationErrors(['title', 'starts_at', 'status']);
        $this->deleteJson("/api/v1/admin/announcements/{$id}")->assertOk();
        $this->deleteJson("/api/v1/admin/announcements/{$id}")->assertNotFound();
    }

    public function test_customer_and_guest_cannot_manage_info(): void
    {
        $this->postJson('/api/v1/admin/announcements', [])->assertUnauthorized();
        Sanctum::actingAs(User::factory()->create(['role' => 'customer']), ['customer']);
        $this->putJson('/api/v1/admin/info', [])->assertForbidden();
    }
}
