<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

/** FONDASI: Beranda, login admin, dashboard */
class FondasiTest extends TestCase
{
    use RefreshDatabase;

    public function test_home_and_login_pages_load(): void
    {
        $this->get(route('home'))->assertOk()->assertSee('Taman Mas');
        $this->get(route('admin.login'))->assertOk();
    }

    public function test_guests_and_non_admins_cannot_open_admin(): void
    {
        $this->get(route('admin.dashboard'))->assertRedirect(route('admin.login'));
        $this->actingAs(User::factory()->create())->get(route('admin.dashboard'))->assertRedirect(route('admin.login'));
    }

    public function test_admin_can_log_in_and_open_dashboard(): void
    {
        $admin = $this->admin();
        $this->post(route('admin.login.store'), ['email' => $admin->email, 'password' => 'wrong'])->assertSessionHasErrors('email');
        $this->post(route('admin.login.store'), ['email' => $admin->email, 'password' => 'password'])->assertRedirect(route('admin.dashboard'));
        $this->get(route('admin.dashboard'))->assertOk()->assertSee('Dashboard');
    }

    public function test_seeder_creates_admin(): void
    {
        $this->seed();
        $this->assertSame('admin', User::where('email', 'admin@kemambang.id')->value('role'));
    }
}
