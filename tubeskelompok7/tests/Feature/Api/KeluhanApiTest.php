<?php

namespace Tests\Feature\Api;

use App\Models\Complaint;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Laravel\Sanctum\Sanctum;
use Tests\TestCase;

/** FITUR 3 (REST API): keluhan pelanggan. */
class KeluhanApiTest extends TestCase
{
    use RefreshDatabase;

    private function customer(): User
    {
        $user = User::factory()->create(['role' => 'customer']);
        Sanctum::actingAs($user, ['customer']);

        return $user;
    }

    public function test_customer_sends_complaint_with_photo_and_sees_only_own(): void
    {
        Storage::fake('public');
        $this->getJson('/api/v1/complaints/options')->assertOk()->assertJsonPath('data.categories.0', 'Kebersihan');

        $user = $this->customer();
        $res = $this->post('/api/v1/complaints', [
            'category' => 'Fasilitas', 'location' => 'Taman Apung', 'description' => 'Lampu taman dekat danau redup.',
            'photo' => UploadedFile::fake()->image('lampu.jpg'),
        ], ['Accept' => 'application/json'])->assertCreated()
            ->assertJsonPath('data.status', 'baru')->assertJsonPath('data.name', $user->name);
        Storage::disk('public')->assertExists(Complaint::first()->photo_path);
        $id = $res->json('data.id');

        $this->getJson('/api/v1/complaints')->assertOk()->assertJsonCount(1, 'data');
        $this->getJson("/api/v1/complaints/{$id}")->assertOk();

        $this->customer();
        $this->getJson("/api/v1/complaints/{$id}")->assertNotFound();
        $this->getJson('/api/v1/complaints')->assertOk()->assertJsonCount(0, 'data');
    }

    public function test_complaint_validation_and_access(): void
    {
        $this->postJson('/api/v1/complaints', [])->assertUnauthorized();
        Sanctum::actingAs($this->admin(), ['admin']);
        $this->postJson('/api/v1/complaints', [])->assertForbidden();

        $this->customer();
        $this->postJson('/api/v1/complaints', ['category' => 'Lainnya', 'description' => 'pendek'])
            ->assertUnprocessable()->assertJsonValidationErrors(['category', 'location', 'description']);
    }

    public function test_admin_replies_and_status_only_moves_forward(): void
    {
        $c = Complaint::create(['name' => 'Gusti', 'category' => 'Fasilitas', 'location' => 'Parkir', 'description' => 'Lampu parkir mati.']);
        Sanctum::actingAs($this->admin(), ['admin']);

        $this->getJson('/api/v1/admin/complaints?status=baru')->assertOk()->assertJsonPath('data.0.code', 'K-001');
        $this->patchJson("/api/v1/admin/complaints/{$c->id}", ['reply' => 'Segera kami ganti.', 'status' => 'diproses'])
            ->assertOk()->assertJsonPath('data.status', 'diproses')->assertJsonPath('data.reply', 'Segera kami ganti.');
        $this->patchJson("/api/v1/admin/complaints/{$c->id}", ['status' => 'selesai'])->assertOk();
        $this->patchJson("/api/v1/admin/complaints/{$c->id}", ['status' => 'baru'])->assertStatus(409);
        $this->patchJson("/api/v1/admin/complaints/{$c->id}", ['status' => 'hilang'])->assertUnprocessable();
    }

    public function test_customer_cannot_open_admin_complaints(): void
    {
        $this->customer();
        $this->getJson('/api/v1/admin/complaints')->assertForbidden();
    }
}
