<?php

namespace Tests\Feature\Api;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

/** FONDASI (REST API): register, login, me, logout. */
class AuthApiTest extends TestCase
{
    use RefreshDatabase;

    public function test_visitor_can_register_as_customer(): void
    {
        $this->postJson('/api/v1/auth/register', [
            'name' => 'Pengunjung Baru', 'email' => 'baru@contoh.id',
            'password' => 'rahasia123', 'password_confirmation' => 'rahasia123', 'device_name' => 'Postman',
        ])->assertCreated()
            ->assertJsonPath('user.role', 'customer')
            ->assertJsonStructure(['access_token', 'token_type', 'user' => ['id', 'name', 'email', 'role']]);
    }

    public function test_register_cannot_choose_admin_role_and_validates_input(): void
    {
        $this->postJson('/api/v1/auth/register', [
            'name' => 'Penyusup', 'email' => 'x@contoh.id', 'role' => 'admin',
            'password' => 'rahasia123', 'password_confirmation' => 'rahasia123', 'device_name' => 'Postman',
        ])->assertCreated()->assertJsonPath('user.role', 'customer');

        $this->postJson('/api/v1/auth/register', ['email' => 'x@contoh.id', 'password' => '123'])
            ->assertUnprocessable()->assertJsonValidationErrors(['name', 'email', 'password', 'device_name']);
    }

    public function test_login_returns_bearer_token_with_role_ability(): void
    {
        User::factory()->create(['email' => 'admin@contoh.id', 'password' => 'password123', 'role' => 'admin']);

        $token = $this->postJson('/api/v1/auth/login', ['email' => 'admin@contoh.id', 'password' => 'password123', 'device_name' => 'Postman'])
            ->assertOk()->assertJsonPath('token_type', 'Bearer')->assertJsonPath('user.role', 'admin')
            ->json('access_token');

        $this->withToken($token)->getJson('/api/v1/auth/me')->assertOk()->assertJsonPath('data.email', 'admin@contoh.id');
        $this->assertTrue(User::first()->tokens()->first()->can('admin'));
    }

    public function test_wrong_password_returns_422(): void
    {
        User::factory()->create(['email' => 'a@contoh.id', 'password' => 'password123']);

        $this->postJson('/api/v1/auth/login', ['email' => 'a@contoh.id', 'password' => 'salah', 'device_name' => 'Postman'])
            ->assertUnprocessable()->assertJsonPath('message', 'Email atau password tidak valid.');
    }

    public function test_me_requires_token_and_logout_revokes_it(): void
    {
        $this->getJson('/api/v1/auth/me')->assertUnauthorized();

        $user = User::factory()->create(['password' => 'password123']);
        $token = $this->postJson('/api/v1/auth/login', ['email' => $user->email, 'password' => 'password123', 'device_name' => 'Postman'])->json('access_token');

        $this->withToken($token)->postJson('/api/v1/auth/logout')->assertOk();
        $this->assertSame(0, $user->tokens()->count());
    }
}
