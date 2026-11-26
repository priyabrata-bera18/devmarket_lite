<?php

namespace Tests\Feature;

use App\Models\Admin;
use App\Models\Category;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Payment;
use App\Models\Project;
use App\Models\ProjectDownload;
use App\Models\Registration;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AdminOrderManagementTest extends TestCase
{
    use RefreshDatabase;

    protected Admin $admin;
    protected Registration $buyer;
    protected Registration $developer;
    protected Project $project;

    protected function setUp(): void
    {
        parent::setUp();

        config([
            'services.razorpay.secret' => 'rzp_test_secret_never_leak',
            'services.razorpay.webhook_secret' => 'rzp_webhook_secret_never_leak',
        ]);

        $this->admin = Admin::create([
            'name' => 'Super Admin',
            'email' => 'admin@orders-test.com',
            'password' => bcrypt('admin123'),
        ]);

        $this->buyer = Registration::create([
            'name' => 'Alice Buyer',
            'email' => 'alice@orders-test.com',
            'phone' => 9800000301,
            'password' => bcrypt('secret123'),
            'role' => 'buyer',
            'status' => 1,
            'country_code' => 'IN',
            'currency_code' => 'INR',
        ]);

        $this->developer = Registration::create([
            'name' => 'Bob Dev',
            'email' => 'bob@orders-test.com',
            'phone' => 9800000302,
            'password' => bcrypt('secret123'),
            'role' => 'developer',
            'status' => 1,
            'country_code' => 'IN',
            'currency_code' => 'INR',
        ]);

        $category = Category::create([
            'name' => 'Web Apps',
            'slug' => 'web-apps',
            'status' => 'approved',
        ]);

        $this->project = Project::create([
            'developer_id' => $this->developer->id,
            'category_id' => $category->id,
            'title' => 'Current Project Title',
            'slug' => 'current-project-title',
            'price' => 2500.00,
            'currency' => 'INR',
            'status' => 'approved',
        ]);
    }

    protected function makeOrder(string $num, string $status, string $currency, float $amount, string $payStatus = 'verified', string $provider = 'razorpay'): Order
    {
        $order = Order::create([
            'order_number' => $num,
            'buyer_id' => $this->buyer->id,
            'subtotal_amount' => $amount,
            'currency' => $currency,
            'status' => $status,
            'paid_at' => $status === Order::STATUS_PAID ? now() : null,
        ]);

        OrderItem::create([
            'order_id' => $order->id,
            'project_id' => $this->project->id,
            'developer_id' => $this->developer->id,
            'project_title_snapshot' => 'Historical Snapshot Title',
            'unit_price' => $amount,
            'currency' => $currency,
        ]);

        Payment::create([
            'order_id' => $order->id,
            'provider' => $provider,
            'provider_order_id' => 'order_' . $num,
            'provider_payment_id' => $payStatus === 'verified' ? 'pay_' . $num : null,
            'amount' => $amount,
            'currency' => $currency,
            'status' => $payStatus,
            'verified_at' => $payStatus === 'verified' ? now() : null,
        ]);

        return $order;
    }

    public function test_unauthorized_users_cannot_access_admin_orders(): void
    {
        $order = $this->makeOrder('DM-AUTH-001', Order::STATUS_PAID, 'INR', 2500);

        $this->get(route('admin.orders.index'))->assertRedirect(route('admin.login'));
        $this->get(route('admin.orders.show', $order->order_number))->assertRedirect(route('admin.login'));

        $this->actingAs($this->buyer, 'test')
            ->get(route('admin.orders.index'))
            ->assertRedirect(route('admin.login'));

        $this->actingAs($this->developer, 'test')
            ->get(route('admin.orders.show', $order->order_number))
            ->assertRedirect(route('admin.login'));
    }

    public function test_admin_orders_dashboard_filters_and_currency_wise_revenue(): void
    {
        $paidInr = $this->makeOrder('DM-PAID-INR', Order::STATUS_PAID, 'INR', 2500.00, 'verified', 'razorpay');
        $paidUsd = $this->makeOrder('DM-PAID-USD', Order::STATUS_PAID, 'USD', 50.00, 'verified', 'sandbox');
        $pending = $this->makeOrder('DM-PEND-001', Order::STATUS_PENDING, 'INR', 9999.00, 'initiated', 'razorpay');
        $failed = $this->makeOrder('DM-FAIL-001', Order::STATUS_FAILED, 'INR', 8888.00, 'failed', 'razorpay');

        $res = $this->actingAs($this->admin, 'admin')->get(route('admin.orders.index'));
        $res->assertStatus(200);
        $res->assertSee('DM-PAID-INR');
        $res->assertSee('INR 2,500.00');
        $res->assertSee('USD 50.00');
        // Pending and failed amounts must not be counted in Paid Revenue
        $res->assertDontSee('INR 12,499.00');

        // Search by order number
        $this->actingAs($this->admin, 'admin')
            ->get(route('admin.orders.index', ['search' => 'DM-PAID-USD']))
            ->assertSee('DM-PAID-USD')
            ->assertDontSee('DM-PAID-INR');

        // Search by buyer
        $this->actingAs($this->admin, 'admin')
            ->get(route('admin.orders.index', ['search' => 'alice@orders-test.com']))
            ->assertSee('DM-PAID-INR');

        // Filter by order status, payment status, provider, date range
        $this->actingAs($this->admin, 'admin')
            ->get(route('admin.orders.index', [
                'status' => 'pending',
                'payment_status' => 'initiated',
                'provider' => 'razorpay',
                'date_from' => now()->toDateString(),
                'date_to' => now()->toDateString(),
            ]))
            ->assertSee('DM-PEND-001')
            ->assertDontSee('DM-PAID-INR');
    }

    public function test_admin_order_details_shows_snapshots_downloads_and_hides_secrets(): void
    {
        $order = $this->makeOrder('DM-DET-001', Order::STATUS_PAID, 'INR', 2500.00, 'verified', 'razorpay');
        $item = $order->items()->first();

        ProjectDownload::create([
            'order_id' => $order->id,
            'order_item_id' => $item->id,
            'buyer_id' => $this->buyer->id,
            'project_id' => $this->project->id,
            'ip_address' => '127.0.0.1',
            'downloaded_at' => now(),
        ]);

        $res = $this->actingAs($this->admin, 'admin')
            ->get(route('admin.orders.show', $order->order_number));

        $res->assertStatus(200);
        $res->assertSee('Historical Snapshot Title');
        $res->assertSee('Current Project Title');
        $res->assertSee('order_DM-DET-001');
        $res->assertSee('pay_DM-DET-001');
        $res->assertSee('1 download');
        $res->assertDontSee('rzp_test_secret_never_leak');
        $res->assertDontSee('rzp_webhook_secret_never_leak');
    }
}
