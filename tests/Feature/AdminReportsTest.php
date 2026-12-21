<?php

namespace Tests\Feature;

use App\Models\Admin;
use App\Models\Category;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Payment;
use App\Models\Project;
use App\Models\ProjectDownload;
use App\Models\ProjectReview;
use App\Models\Registration;
use App\Models\Technology;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class AdminReportsTest extends TestCase
{
    use RefreshDatabase;

    private function makeAdmin(): Admin
    {
        return Admin::create([
            'name' => 'Reports Admin',
            'email' => 'reports_admin_' . uniqid() . '@example.com',
            'password' => Hash::make('AdminPass123456!'),
        ]);
    }

    public function test_guest_and_non_admin_cannot_access_reports_or_export(): void
    {
        $this->get(route('admin.reports.index'))->assertRedirect(route('admin.login'));
        $this->get(route('admin.reports.export'))->assertRedirect(route('admin.login'));

        $buyer = Registration::create([
            'name' => 'Buyer User',
            'email' => 'rep_buyer@example.com',
            'phone' => '9876543210',
            'password' => Hash::make('password123'),
            'role' => 'buyer',
            'status' => 'active',
        ]);

        $this->actingAs($buyer, 'test')
            ->get(route('admin.reports.index'))
            ->assertRedirect(route('admin.login'));
    }

    public function test_empty_database_renders_reports_cleanly(): void
    {
        $admin = $this->makeAdmin();

        $this->actingAs($admin, 'admin')
            ->get(route('admin.reports.index'))
            ->assertOk()
            ->assertSee('Reports &amp; Analytics', false)
            ->assertSee('No paid sales in this period.')
            ->assertSee('No transactions in this period.');
    }

    public function test_reports_separate_currencies_and_respect_date_ranges_and_export_csv(): void
    {
        $admin = $this->makeAdmin();

        $dev = Registration::create([
            'name' => 'Dev Reports',
            'email' => 'dev_reports@example.com',
            'phone' => '9876543211',
            'password' => Hash::make('password123'),
            'role' => 'developer',
            'status' => 'active',
        ]);
        $buyer = Registration::create([
            'name' => 'Buyer Reports',
            'email' => 'buyer_reports@example.com',
            'phone' => '9876543212',
            'password' => Hash::make('password123'),
            'role' => 'buyer',
            'status' => 'active',
        ]);
        $cat = Category::create(['name' => 'Web Dev', 'slug' => 'web-dev', 'status' => 'approved']);
        $tech = Technology::create(['name' => 'Laravel', 'slug' => 'laravel', 'is_active' => true]);
        $project = Project::create([
            'developer_id' => $dev->id,
            'category_id' => $cat->id,
            'title' => 'SaaS Billing Kit',
            'slug' => 'saas-billing-kit',
            'description' => 'Full SaaS billing kit.',
            'price' => 1000.00,
            'currency' => 'INR',
            'status' => 'approved',
        ]);
        $project->technologies()->attach($tech->id);

        // Paid INR order
        $orderInr = Order::create([
            'order_number' => 'ORD-REP-INR-1',
            'buyer_id' => $buyer->id,
            'subtotal_amount' => 1000.00,
            'currency' => 'INR',
            'status' => 'paid',
            'paid_at' => now(),
        ]);
        OrderItem::create([
            'order_id' => $orderInr->id,
            'project_id' => $project->id,
            'developer_id' => $dev->id,
            'project_title_snapshot' => $project->title,
            'unit_price' => 1000.00,
            'currency' => 'INR',
        ]);
        Payment::create([
            'order_id' => $orderInr->id,
            'provider' => 'razorpay',
            'provider_order_id' => 'order_inr_1',
            'provider_payment_id' => 'pay_inr_1',
            'amount' => 1000.00,
            'currency' => 'INR',
            'status' => Payment::STATUS_VERIFIED,
            'verified_at' => now(),
        ]);

        // Paid USD order
        $orderUsd = Order::create([
            'order_number' => 'ORD-REP-USD-1',
            'buyer_id' => $buyer->id,
            'subtotal_amount' => 50.00,
            'currency' => 'USD',
            'status' => 'paid',
            'paid_at' => now(),
        ]);
        Payment::create([
            'order_id' => $orderUsd->id,
            'provider' => 'razorpay',
            'provider_order_id' => 'order_usd_1',
            'provider_payment_id' => 'pay_usd_1',
            'amount' => 50.00,
            'currency' => 'USD',
            'status' => Payment::STATUS_VERIFIED,
            'verified_at' => now(),
        ]);

        ProjectDownload::create([
            'order_id' => $orderInr->id,
            'order_item_id' => OrderItem::first()->id,
            'project_id' => $project->id,
            'buyer_id' => $buyer->id,
            'downloaded_at' => now(),
        ]);

        ProjectReview::create([
            'project_id' => $project->id,
            'buyer_id' => $buyer->id,
            'order_id' => $orderInr->id,
            'rating' => 5,
            'comment' => 'Great SaaS kit!',
            'is_hidden' => false,
        ]);

        // Test Mode label & separated currencies
        config(['services.razorpay.key' => 'rzp_test_123456']);
        $this->actingAs($admin, 'admin')
            ->get(route('admin.reports.index', ['days' => 30]))
            ->assertOk()
            ->assertSee('Test Mode')
            ->assertSee('INR')
            ->assertSee('1,000.00')
            ->assertSee('USD')
            ->assertSee('50.00')
            ->assertSee('SaaS Billing Kit')
            ->assertSee('Dev Reports')
            ->assertSee('5.00');

        // Live Mode label when live key is configured
        config(['services.razorpay.key' => 'rzp_live_123456']);
        $this->actingAs($admin, 'admin')
            ->get(route('admin.reports.index', ['days' => 7]))
            ->assertOk()
            ->assertSee('Live Mode');

        // Presets 90D & 365D + custom date range + invalid range fallback
        $this->actingAs($admin, 'admin')->get(route('admin.reports.index', ['days' => 90]))->assertOk();
        $this->actingAs($admin, 'admin')->get(route('admin.reports.index', ['days' => 365]))->assertOk();
        $this->actingAs($admin, 'admin')->get(route('admin.reports.index', [
            'from' => now()->subDays(5)->format('Y-m-d'),
            'to' => now()->format('Y-m-d'),
        ]))->assertOk();
        $this->actingAs($admin, 'admin')->get(route('admin.reports.index', [
            'from' => now()->format('Y-m-d'),
            'to' => now()->subDays(10)->format('Y-m-d'),
        ]))->assertOk();

        // CSV export contains both orders
        $csv = $this->actingAs($admin, 'admin')
            ->get(route('admin.reports.export', ['days' => 30]))
            ->assertOk()
            ->assertHeader('content-type', 'text/csv; charset=UTF-8')
            ->streamedContent();

        $this->assertStringContainsString('ORD-REP-INR-1', $csv);
        $this->assertStringContainsString('ORD-REP-USD-1', $csv);
    }
}
