<?php

namespace Tests\Feature\Api;

use App\Models\Setting;
use App\Models\TicketOrder;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Laravel\Sanctum\Sanctum;
use Tests\TestCase;

/** FITUR 1 (REST API): pemesanan, pembayaran, check-in. */
class TiketApiTest extends TestCase
{
    use RefreshDatabase;

    private function customer(): User
    {
        $user = User::factory()->create(['role' => 'customer']);
        Sanctum::actingAs($user, ['customer']);

        return $user;
    }

    private function order(array $body = []): \Illuminate\Testing\TestResponse
    {
        return $this->postJson('/api/v1/tickets', $body + ['visit_date' => today()->toDateString(), 'adult_qty' => 2, 'child_qty' => 1]);
    }

    public function test_public_availability_and_payment_methods(): void
    {
        $this->getJson('/api/v1/tickets/availability')->assertOk()
            ->assertJsonPath('data.price', Setting::price())
            ->assertJsonCount(7, 'data.dates');
        $this->getJson('/api/v1/payment-methods')->assertOk()->assertJsonFragment(['key' => 'va_bca']);
    }

    public function test_customer_orders_pays_and_gets_ticket_code(): void
    {
        $user = $this->customer();

        $res = $this->order(['unit_price' => 1, 'total' => 1])->assertCreated()
            ->assertJsonPath('data.status', 'unpaid')
            ->assertJsonPath('data.total', 3 * Setting::price())   // harga dihitung server, bukan dari body
            ->assertJsonPath('data.name', $user->name);
        $id = $res->json('data.public_id');
        $this->assertDatabaseHas('ticket_orders', ['public_id' => $id, 'user_id' => $user->id]);

        $this->postJson("/api/v1/tickets/{$id}/payment", ['method' => 'va_bca'])->assertOk()
            ->assertJsonPath('data.status', 'pending')
            ->assertJsonPath('data.payment.group', 'va');

        $code = $this->postJson("/api/v1/tickets/{$id}/payment/simulate")->assertOk()->json('data.ticket_code');
        $this->assertMatchesRegularExpression('/^KMB-\d{4}$/', $code);

        $this->getJson('/api/v1/tickets')->assertOk()->assertJsonCount(1, 'data')->assertJsonPath('data.0.status', 'paid');
        $this->postJson("/api/v1/tickets/{$id}/payment", ['method' => 'qris'])->assertStatus(409);
    }

    public function test_negative_order_cases(): void
    {
        $this->postJson('/api/v1/tickets', [])->assertUnauthorized();

        Sanctum::actingAs($this->admin(), ['admin']);
        $this->order()->assertForbidden();

        $this->customer();
        $this->order(['adult_qty' => 0, 'child_qty' => 0])->assertUnprocessable()->assertJsonValidationErrors('adult_qty');
        $this->order(['visit_date' => today()->subDay()->toDateString()])->assertUnprocessable()->assertJsonValidationErrors('visit_date');
        $this->order(['visit_date' => today()->addDays(30)->toDateString()])->assertUnprocessable();

        Setting::put(['kuota_harian' => 2]);
        $this->order()->assertUnprocessable()->assertJsonValidationErrors('visit_date');
    }

    public function test_invalid_method_cancel_and_other_users_orders(): void
    {
        $this->customer();
        $id = $this->order()->json('data.public_id');

        $this->postJson("/api/v1/tickets/{$id}/payment", ['method' => 'bitcoin'])->assertUnprocessable();
        $this->postJson("/api/v1/tickets/{$id}/payment/simulate")->assertStatus(409); // belum pilih metode

        $this->customer(); // pengguna lain
        $this->getJson("/api/v1/tickets/{$id}")->assertNotFound();
        $this->patchJson("/api/v1/tickets/{$id}/cancel")->assertNotFound();
    }

    public function test_cancel_and_expired_orders_cannot_be_paid(): void
    {
        $this->customer();
        $id = $this->order()->json('data.public_id');
        $this->patchJson("/api/v1/tickets/{$id}/cancel")->assertOk()->assertJsonPath('data.status', 'cancelled');
        $this->postJson("/api/v1/tickets/{$id}/payment", ['method' => 'qris'])->assertStatus(409);

        $id2 = $this->order()->json('data.public_id');
        $this->travel(TicketOrder::PAYMENT_MINUTES + 1)->minutes();
        $this->getJson("/api/v1/tickets/{$id2}")->assertOk()->assertJsonPath('data.status', 'expired');
    }

    public function test_admin_finds_code_and_checks_in_once(): void
    {
        $order = TicketOrder::create(['name' => 'Rina', 'contact' => 'x', 'visit_date' => today(), 'adult_qty' => 2, 'child_qty' => 0,
            'unit_price' => 3000, 'total' => 6000, 'payment_method' => 'qris', 'payment_status' => 'pending']);
        $order->markPaid();
        $digits = substr($order->ticket_code, 4);

        Sanctum::actingAs($this->admin(), ['admin']);
        $this->getJson("/api/v1/admin/tickets/code/{$digits}")->assertOk()->assertJsonPath('data.id', $order->id);
        $this->getJson('/api/v1/admin/tickets/code/KMB-0000')->assertNotFound();
        $this->getJson('/api/v1/admin/tickets?status=paid')->assertOk()->assertJsonPath('meta.total', 1);

        $this->patchJson("/api/v1/admin/tickets/{$order->id}/check-in")->assertOk();
        $this->patchJson("/api/v1/admin/tickets/{$order->id}/check-in")->assertStatus(409);

        $tomorrow = TicketOrder::create(['name' => 'B', 'contact' => 'x', 'visit_date' => today()->addDay(), 'adult_qty' => 1, 'child_qty' => 0,
            'unit_price' => 3000, 'total' => 3000, 'payment_status' => 'pending']);
        $tomorrow->markPaid();
        $this->patchJson("/api/v1/admin/tickets/{$tomorrow->id}/check-in")->assertStatus(409);
    }

    public function test_admin_updates_price_and_customer_is_forbidden(): void
    {
        $this->customer();
        $this->getJson('/api/v1/admin/tickets')->assertForbidden();
        $this->patchJson('/api/v1/admin/ticket-settings', ['harga_tiket' => 5000, 'kuota_harian' => 100])->assertForbidden();

        Sanctum::actingAs($this->admin(), ['admin']);
        $this->patchJson('/api/v1/admin/ticket-settings', ['harga_tiket' => -1])->assertUnprocessable();
        $this->patchJson('/api/v1/admin/ticket-settings', ['harga_tiket' => 5000, 'kuota_harian' => 100])->assertOk()->assertJsonPath('data.price', 5000);
    }
}
