<?php

namespace Tests\Feature;

use App\Models\MapPoint;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

/** FITUR 4: Peta Denah */
class PetaTest extends TestCase
{
    use RefreshDatabase;

    public function test_map_pages_load(): void
    {
        $this->get(route('map'))->assertOk();
        $this->actingAs($this->admin())->get(route('admin.map'))->assertOk();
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
}
