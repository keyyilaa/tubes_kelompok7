<?php

namespace Tests\Feature;

use App\Models\Complaint;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

/** FITUR 3: Keluhan Pelanggan */
class KeluhanTest extends TestCase
{
    use RefreshDatabase;

    public function test_complaint_pages_load(): void
    {
        $this->get(route('complaints.create'))->assertOk();
        $this->actingAs($this->admin());
        $this->get(route('admin.complaints'))->assertOk();
        $this->get(route('admin.dashboard'))->assertOk()->assertSee('Keluhan Terbaru');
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

    public function test_status_cannot_move_backwards(): void
    {
        $c = Complaint::create(['name' => 'A', 'category' => 'Fasilitas', 'location' => 'Parkir', 'description' => 'Lampu parkir mati.', 'status' => 'selesai']);
        $this->actingAs($this->admin());
        $this->post(route('admin.complaints.update', $c), ['status' => 'baru'])->assertSessionHas('error');
        $this->assertSame('selesai', $c->refresh()->status);
    }
}
