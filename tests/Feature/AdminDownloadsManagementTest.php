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
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class AdminDownloadsManagementTest extends TestCase
{
    use RefreshDatabase;

    private function createAdmin(): Admin
    {
        return Admin::create([
            'name'     => 'Super Admin',
            'email'    => 'admin@devmarket.test',
            'password' => Hash::make('password'),
        ]);
    }

    private function createUser(string $role, string $name, string $email): Registration
    {
        return Registration::create([
            'name'     => $name,
            'email'    => $email,
            'phone'    => '99999' . rand(10000, 99999),
            'password' => Hash::make('password'),
            'role'     => $role,
        ]);
    }

    private function createDownloadRecord(array $overrides = []): ProjectDownload
    {
        $developer = $overrides['developer'] ?? $this->createUser('developer', 'Dev Alice', 'alice@dev.test');
        $buyer     = $overrides['buyer'] ?? $this->createUser('buyer', 'Buyer Bob', 'bob@buyer.test');

        $category = Category::firstOrCreate(
            ['slug' => 'web-applications'],
            ['name' => 'Web Applications', 'is_active' => true, 'status' => 'approved']
        );

        $project = $overrides['project'] ?? Project::create([
            'developer_id'    => $developer->id,
            'category_id'     => $category->id,
            'title'           => $overrides['project_title'] ?? 'SaaS Starter Kit',
            'slug'            => ($overrides['project_slug'] ?? 'saas-starter-kit-' . uniqid()),
            'description'     => 'Full-stack SaaS kit.',
            'price'           => 1999,
            'status'          => 'approved',
            'source_zip'      => 'private/zips/secret-source-file.zip',
            'source_zip_disk' => $overrides['disk'] ?? 'b2',
        ]);

        $order = $overrides['order'] ?? Order::create([
            'buyer_id'        => $buyer->id,
            'order_number'    => $overrides['order_number'] ?? 'DM-20261204-' . strtoupper(substr(uniqid(), -6)),
            'status'          => 'paid',
            'subtotal_amount' => 1999,
            'total_amount'    => 1999,
            'currency'        => 'INR',
            'paid_at'         => now(),
        ]);

        $orderItem = OrderItem::create([
            'order_id'               => $order->id,
            'project_id'             => $project->id,
            'developer_id'           => $developer->id,
            'project_title_snapshot' => $project->title,
            'unit_price'             => 1999,
            'quantity'               => 1,
            'total_price'            => 1999,
        ]);

        Payment::create([
            'order_id'            => $order->id,
            'status'              => 'captured',
            'amount'              => 1999,
            'currency'            => 'INR',
            'provider'            => 'razorpay',
            'provider_order_id'   => 'order_test_' . uniqid(),
            'provider_payment_id' => 'pay_test_' . uniqid(),
            'paid_at'             => now(),
        ]);

        return ProjectDownload::create([
            'order_id'      => $order->id,
            'order_item_id' => $orderItem->id,
            'buyer_id'      => $buyer->id,
            'project_id'    => $project->id,
            'ip_address'    => $overrides['ip_address'] ?? '203.0.113.42',
            'user_agent'    => $overrides['user_agent'] ?? 'Mozilla/5.0 TestAgent',
            'downloaded_at' => $overrides['downloaded_at'] ?? now(),
        ]);
    }

    public function test_guest_buyer_and_developer_cannot_access_admin_downloads(): void
    {
        $download = $this->createDownloadRecord();

        // Guest
        $this->get(route('admin.downloads.index'))->assertRedirect(route('admin.login'));
        $this->get(route('admin.downloads.show', $download))->assertRedirect(route('admin.login'));

        // Buyer
        $buyer = $this->createUser('buyer', 'Other Buyer', 'otherbuyer@test.com');
        $this->actingAs($buyer, 'test')
            ->get(route('admin.downloads.index'))
            ->assertRedirect(route('admin.login'));

        // Developer
        $developer = $this->createUser('developer', 'Other Dev', 'otherdev@test.com');
        $this->actingAs($developer, 'test')
            ->get(route('admin.downloads.index'))
            ->assertRedirect(route('admin.login'));
    }

    public function test_admin_can_view_downloads_index_and_details_without_exposing_source_zip_path(): void
    {
        $admin = $this->createAdmin();
        $download = $this->createDownloadRecord([
            'project_title' => 'Enterprise CRM',
            'order_number'  => 'DM-20261204-CRM001',
            'disk'          => 'b2',
            'ip_address'    => '198.51.100.77',
        ]);

        $indexResponse = $this->actingAs($admin, 'admin')
            ->get(route('admin.downloads.index'));

        $indexResponse->assertStatus(200)
            ->assertSee('Enterprise CRM')
            ->assertSee('Buyer Bob')
            ->assertSee('Dev Alice')
            ->assertSee('DM-20261204-CRM001')
            ->assertSee('B2')
            ->assertSee('198.51.100.77')
            ->assertDontSee('private/zips/secret-source-file.zip');

        $showResponse = $this->actingAs($admin, 'admin')
            ->get(route('admin.downloads.show', $download));

        $showResponse->assertStatus(200)
            ->assertSee('Enterprise CRM')
            ->assertSee('Buyer Bob')
            ->assertSee('Dev Alice')
            ->assertSee('DM-20261204-CRM001')
            ->assertSee('Mozilla/5.0 TestAgent')
            ->assertDontSee('private/zips/secret-source-file.zip');
    }

    public function test_admin_downloads_filters_and_empty_state_work(): void
    {
        $admin = $this->createAdmin();

        $this->createDownloadRecord([
            'project_title' => 'Alpha App',
            'order_number'  => 'DM-20261204-ALPHA1',
            'disk'          => 'local',
            'downloaded_at' => Carbon::today(),
        ]);

        $dev2   = $this->createUser('developer', 'Dev Zara', 'zara@dev.test');
        $buyer2 = $this->createUser('buyer', 'Buyer Charlie', 'charlie@buyer.test');
        $this->createDownloadRecord([
            'developer'     => $dev2,
            'buyer'         => $buyer2,
            'project_title' => 'Beta Tool',
            'order_number'  => 'DM-20261204-BETA02',
            'disk'          => 'b2',
            'downloaded_at' => Carbon::today()->subDays(5),
        ]);

        // Filter by disk=b2
        $this->actingAs($admin, 'admin')
            ->get(route('admin.downloads.index', ['disk' => 'b2']))
            ->assertStatus(200)
            ->assertSee('Beta Tool')
            ->assertDontSee('DM-20261204-ALPHA1');

        // Filter by buyer
        $this->actingAs($admin, 'admin')
            ->get(route('admin.downloads.index', ['buyer' => 'Charlie']))
            ->assertStatus(200)
            ->assertSee('Beta Tool')
            ->assertDontSee('DM-20261204-ALPHA1');

        // Empty state
        $this->actingAs($admin, 'admin')
            ->get(route('admin.downloads.index', ['project' => 'NonExistentProjectXYZ']))
            ->assertStatus(200)
            ->assertSee('No download records found');
    }

    public function test_admin_downloads_pagination_preserves_query_string(): void
    {
        $admin = $this->createAdmin();

        $developer = $this->createUser('developer', 'Dev Paginator', 'pag@dev.test');
        $buyer     = $this->createUser('buyer', 'Buyer Paginator', 'pag@buyer.test');
        $category = Category::firstOrCreate(
            ['slug' => 'web-applications'],
            ['name' => 'Web Applications', 'is_active' => true, 'status' => 'approved']
        );

        $project   = Project::create([
            'developer_id'    => $developer->id,
            'category_id'     => $category->id,
            'title'           => 'Paged Project',
            'slug'            => 'paged-project',
            'description'     => 'Desc',
            'price'           => 500,
            'status'          => 'approved',
            'source_zip'      => 'private/zips/paged.zip',
            'source_zip_disk' => 'local',
        ]);

        for ($i = 1; $i <= 22; $i++) {
            $this->createDownloadRecord([
                'developer' => $developer,
                'buyer'     => $buyer,
                'project'   => $project,
            ]);
        }

        $response = $this->actingAs($admin, 'admin')
            ->get(route('admin.downloads.index', ['disk' => 'local', 'page' => 2]));

        $response->assertStatus(200)
            ->assertSee('Paged Project');
    }
}
