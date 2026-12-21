<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Project;
use App\Models\Registration;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class DeveloperSalesTest extends TestCase
{
    use RefreshDatabase;

    protected Registration $dev1;
    protected Registration $dev2;
    protected Registration $buyer;
    protected Category $category;
    protected Project $project1;
    protected Project $project1Alt;
    protected Project $project2;

    protected function setUp(): void
    {
        parent::setUp();

        $this->dev1 = Registration::create([
            'name' => 'Dev One',
            'email' => 'dev1@sales-test.com',
            'phone' => 9800000801,
            'password' => bcrypt('secret123'),
            'role' => 'developer',
            'status' => 1,
            'country_code' => 'IN',
            'currency_code' => 'INR',
        ]);

        $this->dev2 = Registration::create([
            'name' => 'Dev Two',
            'email' => 'dev2@sales-test.com',
            'phone' => 9800000802,
            'password' => bcrypt('secret123'),
            'role' => 'developer',
            'status' => 1,
            'country_code' => 'IN',
            'currency_code' => 'INR',
        ]);

        $this->buyer = Registration::create([
            'name' => 'Buyer User',
            'email' => 'buyer@sales-test.com',
            'phone' => 9800000803,
            'password' => bcrypt('secret123'),
            'role' => 'buyer',
            'status' => 1,
            'country_code' => 'IN',
            'currency_code' => 'INR',
        ]);

        $this->category = Category::create([
            'name' => 'Web Apps',
            'slug' => 'web-apps',
            'status' => 'approved',
        ]);

        $this->project1 = Project::create([
            'developer_id' => $this->dev1->id,
            'category_id' => $this->category->id,
            'title' => 'Dev1 Primary App',
            'slug' => 'dev1-primary-app',
            'price' => 2499.00,
            'currency' => 'INR',
            'status' => 'approved',
        ]);

        $this->project1Alt = Project::create([
            'developer_id' => $this->dev1->id,
            'category_id' => $this->category->id,
            'title' => 'Dev1 Secondary Kit',
            'slug' => 'dev1-secondary-kit',
            'price' => 50.00,
            'currency' => 'USD',
            'status' => 'approved',
        ]);

        $this->project2 = Project::create([
            'developer_id' => $this->dev2->id,
            'category_id' => $this->category->id,
            'title' => 'Dev2 Secret Project',
            'slug' => 'dev2-project',
            'price' => 3000.00,
            'currency' => 'INR',
            'status' => 'approved',
        ]);
    }

    protected function createPaidSale(Registration $dev, Project $project, string $orderNumber, float $unitPrice, string $currency = 'INR', ?string $paidAt = null, ?string $snapshotTitle = null): Order
    {
        $order = Order::create([
            'order_number' => $orderNumber,
            'buyer_id' => $this->buyer->id,
            'subtotal_amount' => $unitPrice,
            'currency' => $currency,
            'status' => Order::STATUS_PAID,
            'paid_at' => $paidAt ? now()->parse($paidAt) : now(),
        ]);

        OrderItem::create([
            'order_id' => $order->id,
            'project_id' => $project->id,
            'developer_id' => $dev->id,
            'project_title_snapshot' => $snapshotTitle ?? $project->title,
            'unit_price' => $unitPrice,
            'currency' => $currency,
        ]);

        return $order;
    }

    public function test_1_multiple_developers_in_one_order_see_only_own_item_and_revenue(): void
    {
        $order = Order::create([
            'order_number' => 'DM-MULTI-001',
            'buyer_id' => $this->buyer->id,
            'subtotal_amount' => 5499.00,
            'currency' => 'INR',
            'status' => Order::STATUS_PAID,
            'paid_at' => now(),
        ]);

        OrderItem::create([
            'order_id' => $order->id,
            'project_id' => $this->project1->id,
            'developer_id' => $this->dev1->id,
            'project_title_snapshot' => 'Dev1 Multi Item',
            'unit_price' => 2499.00,
            'currency' => 'INR',
        ]);

        OrderItem::create([
            'order_id' => $order->id,
            'project_id' => $this->project2->id,
            'developer_id' => $this->dev2->id,
            'project_title_snapshot' => 'Dev2 Multi Item',
            'unit_price' => 3000.00,
            'currency' => 'INR',
        ]);

        $res1 = $this->actingAs($this->dev1, 'test')->get(route('developer.sales.index'));
        $res1->assertStatus(200)
            ->assertSee('Dev1 Multi Item')
            ->assertSee('2,499.00')
            ->assertDontSee('Dev2 Multi Item')
            ->assertDontSee('5,499.00');

        $res2 = $this->actingAs($this->dev2, 'test')->get(route('developer.sales.index'));
        $res2->assertStatus(200)
            ->assertSee('Dev2 Multi Item')
            ->assertSee('3,000.00')
            ->assertDontSee('Dev1 Multi Item')
            ->assertDontSee('5,499.00');
    }

    public function test_2_order_status_filtering_excludes_pending_failed_and_cancelled_orders(): void
    {
        $this->createPaidSale($this->dev1, $this->project1, 'DM-STAT-PAID', 2499.00);

        foreach ([Order::STATUS_PENDING => 'DM-STAT-PEND', Order::STATUS_FAILED => 'DM-STAT-FAIL', Order::STATUS_CANCELLED => 'DM-STAT-CANC'] as $status => $num) {
            $o = Order::create([
                'order_number' => $num,
                'buyer_id' => $this->buyer->id,
                'subtotal_amount' => 9999.00,
                'currency' => 'INR',
                'status' => $status,
            ]);
            OrderItem::create([
                'order_id' => $o->id,
                'project_id' => $this->project1->id,
                'developer_id' => $this->dev1->id,
                'project_title_snapshot' => 'Excluded ' . $status,
                'unit_price' => 9999.00,
                'currency' => 'INR',
            ]);
        }

        $res = $this->actingAs($this->dev1, 'test')->get(route('developer.sales.index'));
        $res->assertStatus(200)
            ->assertSee('DM-STAT-PAID')
            ->assertSee('2,499.00')
            ->assertDontSee('DM-STAT-PEND')
            ->assertDontSee('DM-STAT-FAIL')
            ->assertDontSee('DM-STAT-CANC')
            ->assertDontSee('9,999.00');
    }

    public function test_3_historical_price_accuracy_ignores_subsequent_project_price_changes(): void
    {
        $this->createPaidSale($this->dev1, $this->project1, 'DM-HIST-001', 1499.00, 'INR', null, 'Original Snapshot Name');

        $this->project1->update(['price' => 8999.00, 'title' => 'New Inflated Title']);

        $res = $this->actingAs($this->dev1, 'test')->get(route('developer.sales.index'));
        $res->assertStatus(200)
            ->assertSee('Original Snapshot Name')
            ->assertSee('1,499.00')
            ->assertDontSee('8,999.00');
    }

    public function test_4_search_project_and_date_filters_and_invalid_date_handling(): void
    {
        $this->createPaidSale($this->dev1, $this->project1, 'DM-FILT-ALPHA', 2499.00, 'INR', '2026-11-10 10:00:00');
        $this->createPaidSale($this->dev1, $this->project1Alt, 'DM-FILT-BETA', 50.00, 'USD', '2026-11-20 10:00:00');

        // Order number search
        $this->actingAs($this->dev1, 'test')
            ->get(route('developer.sales.index', ['search' => 'DM-FILT-ALPHA']))
            ->assertSee('DM-FILT-ALPHA')
            ->assertDontSee('DM-FILT-BETA');

        // Project name search
        $this->actingAs($this->dev1, 'test')
            ->get(route('developer.sales.index', ['search' => 'Secondary Kit']))
            ->assertSee('DM-FILT-BETA')
            ->assertDontSee('DM-FILT-ALPHA');

        // Project filter + date range
        $this->actingAs($this->dev1, 'test')
            ->get(route('developer.sales.index', [
                'project_id' => $this->project1->id,
                'date_from' => '2026-11-01',
                'date_to' => '2026-11-15',
            ]))
            ->assertSee('DM-FILT-ALPHA')
            ->assertDontSee('DM-FILT-BETA');

        // Invalid date input rejected cleanly
        $this->actingAs($this->dev1, 'test')
            ->get(route('developer.sales.index', ['date_from' => 'not-a-date']))
            ->assertSessionHasErrors('date_from');
    }

    public function test_5_pagination_preserves_filters_without_duplication_or_skipping(): void
    {
        for ($i = 1; $i <= 18; $i++) {
            $this->createPaidSale($this->dev1, $this->project1, sprintf('DM-PAGE-%03d', $i), 100.00);
        }

        $page1 = $this->actingAs($this->dev1, 'test')
            ->get(route('developer.sales.index', ['project_id' => $this->project1->id, 'page' => 1]));
        $page1->assertStatus(200);
        $this->assertCount(15, $page1->viewData('sales'));

        $page2 = $this->actingAs($this->dev1, 'test')
            ->get(route('developer.sales.index', ['project_id' => $this->project1->id, 'page' => 2]));
        $page2->assertStatus(200);
        $this->assertCount(3, $page2->viewData('sales'));
        $page2->assertSee('project_id=' . $this->project1->id, false);
    }

    public function test_6_developer_data_isolation_and_unauthorized_access_rejected(): void
    {
        $this->createPaidSale($this->dev2, $this->project2, 'DM-DEV2-ONLY', 3000.00);

        $this->get(route('developer.sales.index'))->assertRedirect(route('login'));

        $this->actingAs($this->buyer, 'test')
            ->get(route('developer.sales.index'))
            ->assertStatus(403);

        $this->actingAs($this->dev1, 'test')
            ->get(route('developer.sales.index'))
            ->assertStatus(200)
            ->assertDontSee('DM-DEV2-ONLY')
            ->assertSee("You haven't made any sales yet.", false);
    }

    public function test_7_dashboard_statistics_match_sales_page_and_limit_recent_sales_to_five(): void
    {
        for ($i = 1; $i <= 6; $i++) {
            $this->createPaidSale($this->dev1, $this->project1, sprintf('DM-DASH-%03d', $i), 1000.00, 'INR');
        }
        $this->createPaidSale($this->dev1, $this->project1Alt, 'DM-DASH-USD', 50.00, 'USD');

        $dash = $this->actingAs($this->dev1, 'test')->get(route('developer.dashboard'));
        $dash->assertStatus(200);
        $this->assertSame(7, $dash->viewData('totalSalesCount'));
        $this->assertSame(2, $dash->viewData('distinctProjectsSoldCount'));
        $this->assertCount(5, $dash->viewData('recentSales'));

        $salesPage = $this->actingAs($this->dev1, 'test')->get(route('developer.sales.index'));
        $salesPage->assertStatus(200);
        $this->assertSame(7, $salesPage->viewData('totalSalesCount'));
        $this->assertSame(2, $salesPage->viewData('distinctProjectsSoldCount'));
        $salesPage->assertSee('INR 6,000.00');
        $salesPage->assertSee('USD 50.00');
    }
}
