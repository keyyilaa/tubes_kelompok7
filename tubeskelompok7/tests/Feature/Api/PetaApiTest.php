<?php

namespace Tests\Feature\Api;

use App\Models\MapPoint;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Laravel\Sanctum\Sanctum;
use Tests\TestCase;

/** FITUR 4 (REST API): peta denah. */
class PetaApiTest extends TestCase
{
    use RefreshDatabase;

    public function test_public_map_points_with_filters(): void
    {
        MapPoint::create(['name' => 'Musala', 'category' => 'fasilitas', 'icon' => 'pin', 'x' => 10, 'y' => 20]);
        MapPoint::create(['name' => 'Spot Foto', 'category' => 'wahana', 'icon' => 'camera', 'x' => 30, 'y' => 40]);

        $this->getJson('/api/v1/map-points')->assertOk()->assertJsonCount(2, 'data')->assertJsonStructure(['meta' => ['map_image', 'categories']]);
        $this->getJson('/api/v1/map-points?category=wahana')->assertOk()->assertJsonCount(1, 'data')->assertJsonPath('data.0.name', 'Spot Foto');
        $this->getJson('/api/v1/map-points?q=musa')->assertOk()->assertJsonCount(1, 'data');
        $this->getJson('/api/v1/map-points/999')->assertNotFound()->assertJsonPath('message', 'Data tidak ditemukan.');
    }

    public function test_admin_map_point_crud_and_validation(): void
    {
        Sanctum::actingAs($this->admin(), ['admin']);
        $id = $this->postJson('/api/v1/admin/map-points', ['name' => 'Kantin', 'category' => 'fasilitas', 'icon' => 'pin', 'x' => 40, 'y' => 60])
            ->assertCreated()->json('data.id');
        $this->postJson('/api/v1/admin/map-points', ['name' => 'X', 'category' => 'fasilitas', 'icon' => 'pin', 'x' => 140, 'y' => 60])
            ->assertUnprocessable()->assertJsonValidationErrors('x');
        $this->putJson("/api/v1/admin/map-points/{$id}", ['name' => 'Kantin Apung', 'category' => 'wahana', 'icon' => 'camera', 'x' => 10, 'y' => 10])
            ->assertOk()->assertJsonPath('data.name', 'Kantin Apung');
        $this->deleteJson("/api/v1/admin/map-points/{$id}")->assertOk();
        $this->assertSame(0, MapPoint::count());
    }

    public function test_guest_and_customer_cannot_change_map(): void
    {
        $this->postJson('/api/v1/admin/map-points', [])->assertUnauthorized();
        Sanctum::actingAs(User::factory()->create(['role' => 'customer']), ['customer']);
        $this->postJson('/api/v1/admin/map-points', [])->assertForbidden();
    }
}
