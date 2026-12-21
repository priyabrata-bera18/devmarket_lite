<?php

namespace Tests\Feature;

use App\Models\Admin;
use App\Models\Category;
use App\Models\Order;
use App\Models\Project;
use App\Models\Registration;
use App\Services\AdminDashboardAnalyticsService;
use Carbon\Carbon;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class AdminDashboardAnalyticsTest extends TestCase
{
    use RefreshDatabase;

    private function createAdmin(): Admin
    {
        return Admin::create([
            'name' => 'Admin User',
            'email' => 'admin@devmarket.test',
            'password' => Hash::make('password123'),
        ]);
    }

    private function createUser(string $role = 'buyer', ?Carbon $createdAt = null): Registration
    {
        $user = Registration::create([
            'name' => ucfirst($role) . ' ' . uniqid(),
            'email' => $role . '_' . uniqid() . '@test.com',
            'phone' => '98' . rand(10000000, 99999999),
            'password' => Hash::make('password123'),
            'role' => $role,
        ]);

        if ($createdAt) {
            $user->forceFill(['created_at' => $createdAt, 'updated_at' => $createdAt])->save();
        }

        return $user;
    }

    private function createProject(Registration $developer, string $status = 'approved', ?Carbon $createdAt = null): Project
    {
        $category = Category::first() ?? Category::create([
            'name' => 'Web Development',
            'slug' => 'web-development',
        ]);

        $project = Project::create([
            'developer_id' => $developer->id,
            'category_id' => $category->id,
            'title' => 'Project ' . uniqid(),
            'slug' => 'project-' . uniqid(),
            'short_description' => 'Short description',
            'description' => 'Full description',
            'price' => 1000,
            'currency' => 'INR',
            'status' => $status,
        ]);

        if ($createdAt) {
            $project->forceFill(['created_at' => $createdAt, 'updated_at' => $createdAt])->save();
        }

        return $project;
    }

    private function createOrder(Registration $buyer, string $status = 'paid', float $amount = 1000, string $currency = 'INR', ?Carbon $createdAt = null): Order
    {
        $order = Order::create([
            'order_number' => 'DM-' . strtoupper(uniqid()),
            'buyer_id' => $buyer->id,
            'subtotal_amount' => $amount,
            'total_amount' => $amount,
            'currency' => $currency,
            'status' => $status,
            'paid_at' => $status === 'paid' ? ($createdAt ?? now()) : null,
        ]);

        if ($createdAt) {
            $order->forceFill(['created_at' => $createdAt, 'updated_at' => $createdAt])->save();
        }

        return $order;
    }

    public function test_guest_and_non_admin_cannot_access_admin_dashboard_or_analytics(): void
    {
        $this->get(route('admin.dashboard'))->assertRedirect();
        $this->getJson(route('admin.dashboard.analytics'))->assertRedirect();

        $buyer = $this->createUser('buyer');
        $this->actingAs($buyer, 'test')
            ->get(route('admin.dashboard'))
            ->assertRedirect();

        $developer = $this->createUser('developer');
        $this->actingAs($developer, 'test')
            ->getJson(route('admin.dashboard.analytics'))
            ->assertRedirect();
    }

    public function test_empty_database_returns_zero_counts_and_safe_percentages(): void
    {
        $admin = $this->createAdmin();

        $response = $this->actingAs($admin, 'admin')
            ->getJson(route('admin.dashboard.analytics', ['period' => '30D', 'currency' => 'INR']));

        $response->assertOk()
            ->assertJsonPath('success', true)
            ->assertJsonPath('overview.total_users', 0)
            ->assertJsonPath('overview.total_developers', 0)
            ->assertJsonPath('overview.total_buyers', 0)
            ->assertJsonPath('overview.total_projects', 0)
            ->assertJsonPath('overview.total_orders', 0)
            ->assertJsonPath('overview.total_revenue', 0)
            ->assertJsonPath('project_status.total', 0);
    }

    public function test_overview_counts_users_projects_orders_and_excludes_unpaid_from_revenue(): void
    {
        $admin = $this->createAdmin();
        $dev = $this->createUser('developer');
        $buyer1 = $this->createUser('buyer');
        $buyer2 = $this->createUser('buyer');

        $this->createProject($dev, 'approved');
        $this->createProject($dev, 'pending');
        $this->createProject($dev, 'rejected');

        $this->createOrder($buyer1, 'paid', 1500, 'INR');
        $this->createOrder($buyer2, 'paid', 500, 'INR');
        $this->createOrder($buyer1, 'pending', 9999, 'INR');
        $this->createOrder($buyer2, 'failed', 8888, 'INR');
        $this->createOrder($buyer1, 'cancelled', 7777, 'INR');

        $response = $this->actingAs($admin, 'admin')
            ->getJson(route('admin.dashboard.analytics', ['period' => '30D', 'currency' => 'INR']));

        $response->assertOk()
            ->assertJsonPath('overview.total_users', 3)
            ->assertJsonPath('overview.total_developers', 1)
            ->assertJsonPath('overview.total_buyers', 2)
            ->assertJsonPath('overview.total_projects', 3)
            ->assertJsonPath('overview.total_orders', 5)
            ->assertJsonPath('overview.paid_orders_count', 2)
            ->assertJsonPath('overview.total_revenue', 2000);
    }

    public function test_currency_separation_does_not_mix_inr_and_usd(): void
    {
        $admin = $this->createAdmin();
        $buyer = $this->createUser('buyer');

        $this->createOrder($buyer, 'paid', 3999, 'INR');
        $this->createOrder($buyer, 'paid', 120, 'USD');

        $inrRes = $this->actingAs($admin, 'admin')
            ->getJson(route('admin.dashboard.analytics', ['period' => '30D', 'currency' => 'INR']));
        $inrRes->assertOk()
            ->assertJsonPath('overview.currency', 'INR')
            ->assertJsonPath('overview.total_revenue', 3999);

        $usdRes = $this->actingAs($admin, 'admin')
            ->getJson(route('admin.dashboard.analytics', ['period' => '30D', 'currency' => 'USD']));
        $usdRes->assertOk()
            ->assertJsonPath('overview.currency', 'USD')
            ->assertJsonPath('overview.total_revenue', 120);
    }

    public function test_period_comparison_and_zero_previous_edge_case(): void
    {
        $service = app(AdminDashboardAnalyticsService::class);

        $trendZeroToPositive = $service->calculateTrend(5, 0, 'from last 30 days');
        $this->assertNull($trendZeroToPositive['percentage']);
        $this->assertEquals('up', $trendZeroToPositive['direction']);

        $trendZeroToZero = $service->calculateTrend(0, 0, 'from last 30 days');
        $this->assertEquals(0.0, $trendZeroToZero['percentage']);
        $this->assertEquals('neutral', $trendZeroToZero['direction']);

        $trendDown = $service->calculateTrend(5, 10, 'from last 30 days');
        $this->assertEquals(-50.0, $trendDown['percentage']);
        $this->assertEquals('down', $trendDown['direction']);
    }

    public function test_revenue_chart_supports_7d_30d_90d_and_1y_periods(): void
    {
        $admin = $this->createAdmin();
        $buyer = $this->createUser('buyer');
        $this->createOrder($buyer, 'paid', 1000, 'INR', now()->subDays(2));

        foreach (['7D' => 7, '30D' => 30, '90D' => 90, '1Y' => 12] as $period => $expectedPoints) {
            $res = $this->actingAs($admin, 'admin')
                ->getJson(route('admin.dashboard.analytics', ['period' => $period, 'currency' => 'INR']));

            $res->assertOk()
                ->assertJsonPath('revenue_chart.period', $period);

            $labels = $res->json('revenue_chart.labels');
            $this->assertCount($expectedPoints, $labels);
        }
    }

    public function test_project_status_distribution_counts_and_percentages(): void
    {
        $admin = $this->createAdmin();
        $dev = $this->createUser('developer');

        $this->createProject($dev, 'approved');
        $this->createProject($dev, 'approved');
        $this->createProject($dev, 'pending');
        $this->createProject($dev, 'rejected');

        $res = $this->actingAs($admin, 'admin')
            ->getJson(route('admin.dashboard.analytics'));

        $res->assertOk()
            ->assertJsonPath('project_status.total', 4)
            ->assertJsonPath('project_status.distribution.approved.count', 2)
            ->assertJsonPath('project_status.distribution.approved.percentage', 50)
            ->assertJsonPath('project_status.distribution.pending.count', 1)
            ->assertJsonPath('project_status.distribution.pending.percentage', 25)
            ->assertJsonPath('project_status.distribution.rejected.count', 1)
            ->assertJsonPath('project_status.distribution.rejected.percentage', 25)
            ->assertJsonPath('project_status.distribution.draft.count', 0);
    }

    public function test_admin_dashboard_view_renders_with_dynamic_data(): void
    {
        $admin = $this->createAdmin();
        $dev = $this->createUser('developer');
        $buyer = $this->createUser('buyer');
        $this->createProject($dev, 'approved');
        $this->createOrder($buyer, 'paid', 2500, 'INR');

        $response = $this->actingAs($admin, 'admin')->get(route('admin.dashboard'));

        $response->assertOk()
            ->assertSee('Revenue')
            ->assertSee('Test Mode')
            ->assertSee('2,500.00');
    }
}
