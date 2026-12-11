<?php

namespace Tests\Feature;

use App\Models\Setting;
use App\Models\TicketOrder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class TicketPaymentTest extends TestCase
{
    use RefreshDatabase;

    private function order(array $override = []): TicketOrder
    {
        $this->post(route('tickets.store'), $override + [
            'visit_date' => today()->toDateString(), 'adult_qty' => 2, 'child_qty' => 1,
            'name' => 'Keyla Imanda', 'contact' => '081234567890',
        ]);

        return TicketOrder::query()->latest('id')->firstOrFail();
    }

    public function test_public_pages_load(): void
    {
        foreach (['home', 'tickets.create', 'info', 'map', 'complaints.create'] as $route) {
            $this->get(route($route))->assertOk();
        }
    }

    public function test_full_qris_payment_flow_issues_a_ticket_code(): void
    {
        $order = $this->order();
        $this->assertSame(9000, $order->total);
        $this->assertSame('unpaid', $order->payment_status);

        $this->get(route('payment.methods', $order))->assertOk()->assertSee('BCA Virtual Account')->assertSee('ShopeePay');

        $this->post(route('payment.choose', $order), ['method' => 'qris'])->assertRedirect(route('payment.show', $order));
        $this->get(route('payment.show', $order))->assertOk()->assertSee('Scan QRIS untuk membayar')->assertSee('<svg', false);

        // Belum dibayar: tetap di halaman pembayaran.
        $this->post(route('payment.check', $order))->assertSessionHas('notice');

        $this->post(route('payment.simulate', $order))->assertRedirect(route('tickets.show', $order));
        $order->refresh();
        $this->assertTrue($order->isPaid());
        $this->assertMatchesRegularExpression('/^KMB-\d{4}$/', $order->ticket_code);
        $this->get(route('tickets.show', $order))->assertOk()->assertSee($order->ticket_code);
        $this->getJson(route('payment.status', $order))->assertJson(['status' => 'paid', 'redirect' => route('tickets.show', $order)]);
    }

    public function test_virtual_account_and_ewallet_pages_show_payment_details(): void
    {
        $order = $this->order();
        $this->post(route('payment.choose', $order), ['method' => 'va_bca']);
        $order->refresh();
        $this->assertStringStartsWith('80770', $order->payment_data['va_number']);
        $this->assertSame(16, strlen($order->payment_data['va_number']));
        $this->get(route('payment.show', $order))->assertOk()->assertSee('Transfer ke BCA Virtual Account')->assertSee('ATM BCA');

        $this->post(route('payment.choose', $order), ['method' => 'dana']);
        $this->get(route('payment.show', $order))->assertOk()->assertSee('Bayar dengan DANA');
    }

    public function test_unknown_payment_method_is_rejected(): void
    {
        $order = $this->order();
        $this->post(route('payment.choose', $order), ['method' => 'bitcoin'])->assertSessionHasErrors('method');
    }

    public function test_order_expires_after_time_limit_and_can_be_retried(): void
    {
        $order = $this->order();
        $this->post(route('payment.choose', $order), ['method' => 'qris']);
        $this->travel(TicketOrder::PAYMENT_MINUTES + 1)->minutes();

        $this->get(route('payment.show', $order))->assertRedirect(route('payment.expired', $order));
        $this->assertSame('expired', $order->refresh()->payment_status);
        $this->post(route('payment.simulate', $order))->assertRedirect(route('payment.expired', $order));
        $this->assertNull($order->refresh()->ticket_code);

        $this->post(route('payment.retry', $order));
        $this->assertSame(2, TicketOrder::count());
    }

    public function test_cancel_payment(): void
    {
        $order = $this->order();
        $this->post(route('payment.choose', $order), ['method' => 'gopay']);
        $this->post(route('payment.cancel', $order))->assertRedirect(route('payment.expired', $order));
        $this->get(route('payment.expired', $order))->assertSee('Pembayaran dibatalkan');
    }

    public function test_order_validation_and_daily_quota(): void
    {
        $this->post(route('tickets.store'), ['visit_date' => today()->toDateString(), 'adult_qty' => 0, 'child_qty' => 0, 'name' => 'A', 'contact' => 'b'])
            ->assertSessionHasErrors('adult_qty');
        $this->post(route('tickets.store'), ['visit_date' => today()->subDay()->toDateString(), 'adult_qty' => 1, 'child_qty' => 0, 'name' => 'A', 'contact' => 'b'])
            ->assertSessionHasErrors('visit_date');

        Setting::put(['kuota_harian' => 3]);
        $this->order(['adult_qty' => 2, 'child_qty' => 0]);
        $this->post(route('tickets.store'), ['visit_date' => today()->toDateString(), 'adult_qty' => 2, 'child_qty' => 0, 'name' => 'A', 'contact' => 'b'])
            ->assertSessionHasErrors('visit_date');
    }

    public function test_unpaid_ticket_page_redirects_to_payment(): void
    {
        $order = $this->order();
        $this->get(route('tickets.show', $order))->assertRedirect(route('payment.show', $order));
    }
}
