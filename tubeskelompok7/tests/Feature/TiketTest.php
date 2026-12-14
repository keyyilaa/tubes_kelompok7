<?php

namespace Tests\Feature;

use App\Models\Setting;
use App\Models\TicketOrder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

/** FITUR 1: Penjualan Tiket */
class TiketTest extends TestCase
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

    private function paidOrder(array $attrs = []): TicketOrder
    {
        $order = TicketOrder::create($attrs + [
            'name' => 'Rina', 'contact' => 'x', 'visit_date' => today(), 'adult_qty' => 2, 'child_qty' => 0,
            'unit_price' => 3000, 'total' => 6000, 'payment_method' => 'qris', 'payment_status' => 'pending',
        ]);
        $order->markPaid();

        return $order;
    }

    public function test_ticket_pages_load(): void
    {
        $this->get(route('tickets.create'))->assertOk();
        $this->get(route('home'))->assertOk()->assertSee('Pemesanan Tiket');
        $this->actingAs($this->admin());
        $this->get(route('admin.tickets'))->assertOk();
        $this->get(route('admin.dashboard'))->assertOk()->assertSee('Pendapatan Hari Ini')->assertSee('Penjualan Tiket 7 Hari');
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

    public function test_check_in_once_only_and_only_on_visit_date(): void
    {
        $this->actingAs($this->admin());
        $order = $this->paidOrder();
        $digits = substr($order->ticket_code, 4);

        $this->get(route('admin.tickets', ['kode' => $digits]))->assertSee($order->name)->assertSee('Konfirmasi Masuk');
        $this->post(route('admin.tickets.checkin', $order->id))->assertSessionHas('toast');
        $this->assertNotNull($order->refresh()->checked_in_at);
        $this->post(route('admin.tickets.checkin', $order->id))->assertSessionHas('error');

        $tomorrow = $this->paidOrder(['visit_date' => today()->addDay()]);
        $this->post(route('admin.tickets.checkin', $tomorrow->id))->assertSessionHas('error');
        $this->assertNull($tomorrow->refresh()->checked_in_at);
    }

    public function test_ticket_settings_update(): void
    {
        $this->actingAs($this->admin());
        $this->post(route('admin.tickets.settings'), ['harga_tiket' => 5000, 'kuota_harian' => 300]);
        $this->assertSame(5000, Setting::price());
    }

    public function test_payment_status_polling_does_not_use_up_the_login_limit(): void
    {
        $admin = $this->admin();
        $order = TicketOrder::create(['name' => 'A', 'contact' => 'b', 'visit_date' => today(), 'adult_qty' => 1, 'unit_price' => 3000, 'total' => 3000, 'expires_at' => now()->addMinutes(15)]);
        foreach (range(1, 10) as $i) {
            $this->getJson(route('payment.status', $order))->assertOk();
        }
        $this->post(route('admin.login.store'), ['email' => $admin->email, 'password' => 'password'])->assertRedirect(route('admin.dashboard'));
    }

    public function test_seeder_creates_demo_ticket(): void
    {
        $this->seed();
        $this->assertNotNull(TicketOrder::where('ticket_code', 'KMB-4821')->first());
    }
}
