<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Project;
use App\Models\ProjectDocumentation;
use App\Models\ProjectDocumentationFile;
use App\Models\Registration;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class BuyerDocumentationCenterTest extends TestCase
{
    use RefreshDatabase;

    protected Registration $developer;
    protected Registration $buyer;
    protected Registration $otherBuyer;
    protected Project $project;
    protected Project $otherProject;

    protected function setUp(): void
    {
        parent::setUp();

        Storage::fake('local');

        $this->developer = Registration::create([
            'name' => 'Dev Author',
            'email' => 'dev@bdc-test.com',
            'phone' => 9800000701,
            'password' => bcrypt('secret123'),
            'role' => 'developer',
            'status' => 1,
            'country_code' => 'IN',
            'currency_code' => 'INR',
        ]);

        $this->buyer = Registration::create([
            'name' => 'Buyer One',
            'email' => 'buyer1@bdc-test.com',
            'phone' => 9800000702,
            'password' => bcrypt('secret123'),
            'role' => 'buyer',
            'status' => 1,
            'country_code' => 'IN',
            'currency_code' => 'INR',
        ]);

        $this->otherBuyer = Registration::create([
            'name' => 'Buyer Two',
            'email' => 'buyer2@bdc-test.com',
            'phone' => 9800000703,
            'password' => bcrypt('secret123'),
            'role' => 'buyer',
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
            'title' => 'Purchased SaaS App',
            'slug' => 'purchased-saas-app',
            'description' => 'Desc',
            'price' => 2499.00,
            'currency' => 'INR',
            'status' => 'approved',
            'source_zip' => 'projects/zips/saas.zip',
            'source_zip_disk' => 'local',
        ]);
        Storage::disk('local')->put($this->project->source_zip, 'zip-bytes');

        $this->otherProject = Project::create([
            'developer_id' => $this->developer->id,
            'category_id' => $category->id,
            'title' => 'Unpurchased App',
            'slug' => 'unpurchased-app',
            'description' => 'Desc',
            'price' => 999.00,
            'currency' => 'INR',
            'status' => 'approved',
        ]);
    }

    protected function createOrder(Registration $buyer, Project $project, string $status): Order
    {
        $order = Order::create([
            'order_number' => 'DM-BDC-' . uniqid(),
            'buyer_id' => $buyer->id,
            'subtotal_amount' => $project->price,
            'currency' => $project->currency,
            'status' => $status,
            'paid_at' => $status === Order::STATUS_PAID ? now() : null,
        ]);

        OrderItem::create([
            'order_id' => $order->id,
            'project_id' => $project->id,
            'developer_id' => $this->developer->id,
            'project_title_snapshot' => $project->title,
            'unit_price' => $project->price,
            'currency' => $project->currency,
        ]);

        return $order;
    }

    public function test_buyer_dashboard_shows_empty_state_and_then_purchased_projects(): void
    {
        $this->actingAs($this->buyer, 'test')
            ->get(route('buyer.dashboard'))
            ->assertStatus(200)
            ->assertSee("You haven't purchased any projects yet.", false);

        $order = $this->createOrder($this->buyer, $this->project, Order::STATUS_PAID);

        $this->actingAs($this->buyer, 'test')
            ->get(route('buyer.dashboard'))
            ->assertStatus(200)
            ->assertSee('Purchased SaaS App')
            ->assertSee($order->order_number)
            ->assertSee('Documentation Center');

        // Other buyer cannot see it
        $this->actingAs($this->otherBuyer, 'test')
            ->get(route('buyer.dashboard'))
            ->assertDontSee('Purchased SaaS App');
    }

    public function test_purchase_authorization_blocks_guests_developers_and_unpaid_orders(): void
    {
        $this->get(route('buyer.purchased-projects.show', $this->project->id))
            ->assertRedirect(route('login'));

        $this->actingAs($this->developer, 'test')
            ->get(route('buyer.purchased-projects.show', $this->project->id))
            ->assertStatus(403);

        // Pending order does not grant access
        $this->createOrder($this->buyer, $this->project, Order::STATUS_PENDING);
        $this->actingAs($this->buyer, 'test')
            ->get(route('buyer.purchased-projects.show', $this->project->id))
            ->assertStatus(403);

        // Failed order does not grant access
        $this->createOrder($this->otherBuyer, $this->project, Order::STATUS_FAILED);
        $this->actingAs($this->otherBuyer, 'test')
            ->get(route('buyer.purchased-projects.show', $this->project->id))
            ->assertStatus(403);
    }

    public function test_paid_buyer_can_access_documentation_center_and_download_private_files(): void
    {
        $this->createOrder($this->buyer, $this->project, Order::STATUS_PAID);

        ProjectDocumentation::create([
            'project_id' => $this->project->id,
            'installation_guide' => '<p>Run php artisan migrate</p>',
            'technical_requirements' => [
                'language' => 'PHP',
                'php_version' => '8.2+',
                'framework' => 'Laravel',
                'framework_version' => '12.x',
            ],
            'user_guide' => '<p>Open /admin</p>',
            'setup_video_url' => 'https://www.youtube.com/watch?v=dQw4w9WgXcQ',
            'known_issues' => 'None',
        ]);

        $readme = ProjectDocumentationFile::create([
            'project_id' => $this->project->id,
            'file_type' => 'readme',
            'original_name' => 'README.md',
            'file_path' => "project-documentation/{$this->project->id}/readme.md",
            'mime_type' => 'text/markdown',
            'file_size' => 50,
        ]);
        Storage::disk('local')->put($readme->file_path, '# Docs');

        $res = $this->actingAs($this->buyer, 'test')
            ->get(route('buyer.purchased-projects.show', $this->project->id));

        $res->assertStatus(200);
        $res->assertSee('Run php artisan migrate');
        $res->assertSee('PHP 8.2+');
        $res->assertSee('README.md');
        $res->assertSee('Download Source Code');
        $res->assertDontSee($readme->file_path);

        // Authorized download
        $this->actingAs($this->buyer, 'test')
            ->get(route('buyer.purchased-projects.documentation-files.download', [$this->project->id, $readme->id]))
            ->assertStatus(200);

        // Unauthorized buyer cannot download
        $this->actingAs($this->otherBuyer, 'test')
            ->get(route('buyer.purchased-projects.documentation-files.download', [$this->project->id, $readme->id]))
            ->assertStatus(403);

        // Cross-project IDOR blocked
        $this->createOrder($this->buyer, $this->otherProject, Order::STATUS_PAID);
        $this->actingAs($this->buyer, 'test')
            ->get(route('buyer.purchased-projects.documentation-files.download', [$this->otherProject->id, $readme->id]))
            ->assertStatus(404);
    }
}
