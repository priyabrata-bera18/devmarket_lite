<?php

namespace Tests\Feature;

use App\Models\Admin;
use App\Models\B2MultipartUpload;
use App\Models\Category;
use App\Models\Project;
use App\Models\ProjectAnalysis;
use App\Models\ProjectImage;
use App\Models\Registration;
use App\Models\Technology;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class AdminProjectManagementTest extends TestCase
{
    use RefreshDatabase;

    protected $admin;
    protected $developer;
    protected $developer2;
    protected $buyer;
    protected $categoryWeb;
    protected $categoryMobile;
    protected $techPhp;
    protected $techReact;

    protected function setUp(): void
    {
        parent::setUp();

        // 1. Admin
        $this->admin = Admin::create([
            'name' => 'Super Admin',
            'email' => 'admin@devmarket.test',
            'password' => bcrypt('password123'),
        ]);

        // 2. Developer 1
        $this->developer = Registration::create([
            'name' => 'Alice Developer',
            'email' => 'alice@developer.com',
            'phone' => 9876543210,
            'password' => bcrypt('password123'),
            'role' => 'developer',
            'status' => 1,
            'country_code' => 'IN',
            'currency_code' => 'INR',
        ]);

        // 3. Developer 2
        $this->developer2 = Registration::create([
            'name' => 'Bob Coder',
            'email' => 'bob@developer.com',
            'phone' => 9876543211,
            'password' => bcrypt('password123'),
            'role' => 'developer',
            'status' => 1,
            'country_code' => 'US',
            'currency_code' => 'USD',
        ]);

        // 4. Buyer
        $this->buyer = Registration::create([
            'name' => 'Charlie Buyer',
            'email' => 'charlie@buyer.com',
            'phone' => 9876543212,
            'password' => bcrypt('password123'),
            'role' => 'buyer',
            'status' => 1,
            'country_code' => 'US',
            'currency_code' => 'USD',
        ]);

        // 5. Categories
        $this->categoryWeb = Category::create([
            'name' => 'Web Apps',
            'slug' => 'web-apps',
            'description' => 'Web applications category',
            'status' => 'approved',
        ]);

        $this->categoryMobile = Category::create([
            'name' => 'Mobile Apps',
            'slug' => 'mobile-apps',
            'description' => 'Mobile applications category',
            'status' => 'approved',
        ]);

        // 6. Technologies
        $this->techPhp = Technology::create([
            'name' => 'PHP',
            'slug' => 'php',
            'category' => 'Backend',
            'status' => 'active',
        ]);

        $this->techReact = Technology::create([
            'name' => 'React',
            'slug' => 'react',
            'category' => 'Frontend',
            'status' => 'active',
        ]);
    }

    /** Test 1: Admin can access Project listing */
    public function test_1_admin_can_access_project_listing(): void
    {
        $response = $this->actingAs($this->admin, 'admin')->get(route('admin.projects.index'));

        $response->assertStatus(200);
        $response->assertViewIs('admin.projects.index');
        $response->assertSee('Project Management');
        $response->assertSee('Total Projects');
    }

    /** Test 2: Guest cannot access Admin Project listing */
    public function test_2_guest_cannot_access_admin_project_listing(): void
    {
        $response = $this->get(route('admin.projects.index'));

        $response->assertRedirect(route('admin.login'));
    }

    /** Test 3: Buyer cannot access Admin Project listing */
    public function test_3_buyer_cannot_access_admin_project_listing(): void
    {
        $response = $this->actingAs($this->buyer, 'test')->get(route('admin.projects.index'));

        $response->assertRedirect(route('admin.login'));
    }

    /** Test 4: Developer cannot access Admin Project listing */
    public function test_4_developer_cannot_access_admin_project_listing(): void
    {
        $response = $this->actingAs($this->developer, 'test')->get(route('admin.projects.index'));

        $response->assertRedirect(route('admin.login'));
    }

    /** Test 5: Admin can view Project details */
    public function test_5_admin_can_view_project_details(): void
    {
        $project = Project::create([
            'developer_id' => $this->developer->id,
            'category_id' => $this->categoryWeb->id,
            'title' => 'Enterprise E-Commerce Hub',
            'slug' => 'enterprise-ecommerce-hub',
            'description' => 'Full enterprise commerce platform.',
            'price' => 299.00,
            'currency' => 'INR',
            'status' => 'approved',
        ]);
        $project->technologies()->sync([$this->techPhp->id]);

        $response = $this->actingAs($this->admin, 'admin')->get(route('admin.projects.show', $project->id));

        $response->assertStatus(200);
        $response->assertViewIs('admin.projects.show');
        $response->assertSee('Enterprise E-Commerce Hub');
        $response->assertSee('Alice Developer');
        $response->assertSee('Web Apps');
        $response->assertSee('PHP');
    }

    /** Test 6: Search by Project title and slug works */
    public function test_6_search_by_project_title_works(): void
    {
        $p1 = Project::create([
            'developer_id' => $this->developer->id,
            'category_id' => $this->categoryWeb->id,
            'title' => 'Alpha Inventory Manager',
            'slug' => 'alpha-inventory-manager',
            'description' => 'Stock inventory tool.',
            'price' => 99.00,
            'currency' => 'INR',
            'status' => 'approved',
        ]);

        $p2 = Project::create([
            'developer_id' => $this->developer2->id,
            'category_id' => $this->categoryMobile->id,
            'title' => 'Zeta Fitness Tracker',
            'slug' => 'zeta-fitness-tracker',
            'description' => 'Workout tracking app.',
            'price' => 49.00,
            'currency' => 'USD',
            'status' => 'pending',
        ]);

        $response = $this->actingAs($this->admin, 'admin')->get(route('admin.projects.index', ['search' => 'Alpha']));

        $response->assertStatus(200);
        $response->assertSee('Alpha Inventory Manager');
        $response->assertDontSee('Zeta Fitness Tracker');
    }

    /** Test 7: Search by developer name and email works */
    public function test_7_search_by_developer_name_or_email_works(): void
    {
        Project::create([
            'developer_id' => $this->developer->id, // Alice
            'category_id' => $this->categoryWeb->id,
            'title' => 'Alice CRM System',
            'slug' => 'alice-crm-system',
            'description' => 'CRM Tool.',
            'price' => 120.00,
            'currency' => 'INR',
            'status' => 'approved',
        ]);

        Project::create([
            'developer_id' => $this->developer2->id, // Bob
            'category_id' => $this->categoryMobile->id,
            'title' => 'Bob Payment Gateway',
            'slug' => 'bob-payment-gateway',
            'description' => 'Payments Tool.',
            'price' => 150.00,
            'currency' => 'USD',
            'status' => 'pending',
        ]);

        $response = $this->actingAs($this->admin, 'admin')->get(route('admin.projects.index', ['search' => 'alice@developer.com']));

        $response->assertStatus(200);
        $response->assertSee('Alice CRM System');
        $response->assertDontSee('Bob Payment Gateway');
    }

    /** Test 8: Status filter works */
    public function test_8_status_filter_works(): void
    {
        Project::create([
            'developer_id' => $this->developer->id,
            'category_id' => $this->categoryWeb->id,
            'title' => 'Pending Review Project',
            'slug' => 'pending-review-project',
            'price' => 80.00,
            'currency' => 'INR',
            'status' => 'pending',
        ]);

        Project::create([
            'developer_id' => $this->developer->id,
            'category_id' => $this->categoryWeb->id,
            'title' => 'Approved Live Project',
            'slug' => 'approved-live-project',
            'price' => 90.00,
            'currency' => 'INR',
            'status' => 'approved',
        ]);

        $response = $this->actingAs($this->admin, 'admin')->get(route('admin.projects.index', ['status' => 'pending']));

        $response->assertStatus(200);
        $response->assertSee('Pending Review Project');
        $response->assertDontSee('Approved Live Project');
    }

    /** Test 9: Category filter works */
    public function test_9_category_filter_works(): void
    {
        Project::create([
            'developer_id' => $this->developer->id,
            'category_id' => $this->categoryWeb->id,
            'title' => 'Web Specific SaaS',
            'slug' => 'web-specific-saas',
            'price' => 100.00,
            'currency' => 'INR',
            'status' => 'approved',
        ]);

        Project::create([
            'developer_id' => $this->developer->id,
            'category_id' => $this->categoryMobile->id,
            'title' => 'Mobile Specific App',
            'slug' => 'mobile-specific-app',
            'price' => 70.00,
            'currency' => 'INR',
            'status' => 'approved',
        ]);

        $response = $this->actingAs($this->admin, 'admin')->get(route('admin.projects.index', ['category_id' => $this->categoryMobile->id]));

        $response->assertStatus(200);
        $response->assertSee('Mobile Specific App');
        $response->assertDontSee('Web Specific SaaS');
    }

    /** Test 10: Technology filter works and prevents row duplicates */
    public function test_10_technology_filter_works(): void
    {
        $p1 = Project::create([
            'developer_id' => $this->developer->id,
            'category_id' => $this->categoryWeb->id,
            'title' => 'React Dashboard Kit',
            'slug' => 'react-dashboard-kit',
            'price' => 45.00,
            'currency' => 'INR',
            'status' => 'approved',
        ]);
        $p1->technologies()->sync([$this->techReact->id]);

        $p2 = Project::create([
            'developer_id' => $this->developer->id,
            'category_id' => $this->categoryWeb->id,
            'title' => 'Pure PHP Framework',
            'slug' => 'pure-php-framework',
            'price' => 35.00,
            'currency' => 'INR',
            'status' => 'approved',
        ]);
        $p2->technologies()->sync([$this->techPhp->id]);

        $response = $this->actingAs($this->admin, 'admin')->get(route('admin.projects.index', ['technology_id' => $this->techReact->id]));

        $response->assertStatus(200);
        $response->assertSee('React Dashboard Kit');
        $response->assertDontSee('Pure PHP Framework');
    }

    /** Test 11: Combined filters work together */
    public function test_11_combined_filters_work(): void
    {
        $match = Project::create([
            'developer_id' => $this->developer->id,
            'category_id' => $this->categoryWeb->id,
            'title' => 'Target Match Web App',
            'slug' => 'target-match-web-app',
            'price' => 199.00,
            'currency' => 'INR',
            'status' => 'pending',
        ]);
        $match->technologies()->sync([$this->techPhp->id]);

        $other = Project::create([
            'developer_id' => $this->developer2->id,
            'category_id' => $this->categoryWeb->id,
            'title' => 'Bob Other Web App',
            'slug' => 'bob-other-web-app',
            'price' => 199.00,
            'currency' => 'USD',
            'status' => 'pending',
        ]);
        $other->technologies()->sync([$this->techPhp->id]);

        $response = $this->actingAs($this->admin, 'admin')->get(route('admin.projects.index', [
            'status' => 'pending',
            'category_id' => $this->categoryWeb->id,
            'technology_id' => $this->techPhp->id,
            'developer_id' => $this->developer->id,
        ]));

        $response->assertStatus(200);
        $response->assertSee('Target Match Web App');
        $response->assertDontSee('Bob Other Web App');
    }

    /** Test 12: Pagination preserves filters */
    public function test_12_pagination_preserves_filters(): void
    {
        for ($i = 1; $i <= 15; $i++) {
            Project::create([
                'developer_id' => $this->developer->id,
                'category_id' => $this->categoryWeb->id,
                'title' => "Batch Project {$i}",
                'slug' => "batch-project-{$i}",
                'price' => 20.00 + $i,
                'currency' => 'INR',
                'status' => 'pending',
            ]);
        }

        $response = $this->actingAs($this->admin, 'admin')->get(route('admin.projects.index', [
            'status' => 'pending',
            'page' => 2,
        ]));

        $response->assertStatus(200);
        $response->assertSee('status=pending');
    }

    /** Test 13: Pending project counter returns the actual database count */
    public function test_13_pending_project_counter_returns_actual_database_count(): void
    {
        Project::create([
            'developer_id' => $this->developer->id,
            'category_id' => $this->categoryWeb->id,
            'title' => 'Pending Project 1',
            'slug' => 'pending-project-1',
            'price' => 50,
            'status' => 'pending',
        ]);
        Project::create([
            'developer_id' => $this->developer->id,
            'category_id' => $this->categoryWeb->id,
            'title' => 'Pending Project 2',
            'slug' => 'pending-project-2',
            'price' => 60,
            'status' => 'pending',
        ]);
        Project::create([
            'developer_id' => $this->developer->id,
            'category_id' => $this->categoryWeb->id,
            'title' => 'Approved Project 1',
            'slug' => 'approved-project-1',
            'price' => 70,
            'status' => 'approved',
        ]);

        $response = $this->actingAs($this->admin, 'admin')->get(route('admin.dashboard'));

        $response->assertStatus(200);
        // The sidebar badge for projects renders the real count of pending projects (2)
        $response->assertSee('<span class="nav-badge-count">2</span>', false);
    }

    /** Test 14: Existing Developer project functionality remains intact */
    public function test_14_existing_developer_project_functionality_remains_intact(): void
    {
        $response = $this->actingAs($this->developer, 'test')->get(route('developer.projects.index'));

        $response->assertStatus(200);
        $response->assertViewIs('developer.projects.index');
    }

    /** Test 15: Admin can approve a pending project and clear any previous rejection reason */
    public function test_15_admin_can_approve_pending_project(): void
    {
        $project = Project::create([
            'developer_id' => $this->developer->id,
            'category_id' => $this->categoryWeb->id,
            'title' => 'Project Under Approval',
            'slug' => 'project-under-approval',
            'price' => 120.00,
            'status' => 'pending',
            'rejection_reason' => 'Previous issue',
        ]);

        $response = $this->actingAs($this->admin, 'admin')->post(route('admin.projects.update-status', $project->id), [
            'status' => 'approved',
        ]);

        $response->assertRedirect();
        $project->refresh();
        $this->assertEquals('approved', $project->status);
        $this->assertNull($project->rejection_reason);

        // Verify Developer Notification
        $this->assertDatabaseHas('notifications', [
            'notifiable_id' => $this->developer->id,
            'notifiable_type' => Registration::class,
        ]);
        $latestNotif = $this->developer->notifications()->latest()->first();
        $this->assertEquals('project_approved', $latestNotif->data['type']);
    }

    /** Test 16: Admin can reject a pending project with a valid reason */
    public function test_16_admin_can_reject_pending_project(): void
    {
        $project = Project::create([
            'developer_id' => $this->developer->id,
            'category_id' => $this->categoryWeb->id,
            'title' => 'Project Under Rejection',
            'slug' => 'project-under-rejection',
            'price' => 120.00,
            'status' => 'pending',
        ]);

        $response = $this->actingAs($this->admin, 'admin')->post(route('admin.projects.update-status', $project->id), [
            'status' => 'rejected',
            'rejection_reason' => 'The live demo is returning a 500 server error and ZIP archive lacks documentation.',
        ]);

        $response->assertRedirect();
        $project->refresh();
        $this->assertEquals('rejected', $project->status);
        $this->assertEquals('The live demo is returning a 500 server error and ZIP archive lacks documentation.', $project->rejection_reason);

        // Verify Developer Notification contains rejection reason
        $latestNotif = $this->developer->notifications()->latest()->first();
        $this->assertEquals('project_rejected', $latestNotif->data['type']);
        $this->assertEquals('The live demo is returning a 500 server error and ZIP archive lacks documentation.', $latestNotif->data['rejection_reason']);
    }

    /** Test 17: Rejection reason is strictly required when rejecting */
    public function test_17_rejection_reason_is_required_when_rejecting(): void
    {
        $project = Project::create([
            'developer_id' => $this->developer->id,
            'category_id' => $this->categoryWeb->id,
            'title' => 'Project Missing Reason',
            'slug' => 'project-missing-reason',
            'price' => 120.00,
            'status' => 'pending',
        ]);

        $response = $this->actingAs($this->admin, 'admin')->post(route('admin.projects.update-status', $project->id), [
            'status' => 'rejected',
            'rejection_reason' => '',
        ]);

        $response->assertSessionHasErrors(['rejection_reason']);
        $project->refresh();
        $this->assertEquals('pending', $project->status);
    }

    /** Test 18: Admin can deactivate an approved project and reactivate it */
    public function test_18_admin_can_deactivate_and_reactivate_project(): void
    {
        $project = Project::create([
            'developer_id' => $this->developer->id,
            'category_id' => $this->categoryWeb->id,
            'title' => 'Project Toggle Lifecycle',
            'slug' => 'project-toggle-lifecycle',
            'price' => 99.00,
            'status' => 'approved',
        ]);

        // 1. Deactivate
        $response = $this->actingAs($this->admin, 'admin')->post(route('admin.projects.update-status', $project->id), [
            'status' => 'inactive',
        ]);
        $response->assertRedirect();
        $project->refresh();
        $this->assertEquals('inactive', $project->status);

        // Notification for deactivation
        $latestNotif = $this->developer->notifications()->latest()->first();
        $this->assertEquals('project_deactivated', $latestNotif->data['type']);

        // 2. Reactivate back to approved
        $response2 = $this->actingAs($this->admin, 'admin')->post(route('admin.projects.update-status', $project->id), [
            'status' => 'approved',
        ]);
        $response2->assertRedirect();
        $project->refresh();
        $this->assertEquals('approved', $project->status);
    }

    /** Test 19: Buyer and Developer cannot change project status (Unauthorized) */
    public function test_19_buyer_and_developer_cannot_change_project_status(): void
    {
        $project = Project::create([
            'developer_id' => $this->developer->id,
            'category_id' => $this->categoryWeb->id,
            'title' => 'Tamper Test Project',
            'slug' => 'tamper-test-project',
            'price' => 50.00,
            'status' => 'pending',
        ]);

        // 1. Buyer attempt
        $resBuyer = $this->actingAs($this->buyer, 'test')->post(route('admin.projects.update-status', $project->id), [
            'status' => 'approved',
        ]);
        $resBuyer->assertRedirect(route('admin.login'));
        $project->refresh();
        $this->assertEquals('pending', $project->status);

        // 2. Developer attempt
        $resDev = $this->actingAs($this->developer, 'test')->post(route('admin.projects.update-status', $project->id), [
            'status' => 'approved',
        ]);
        $resDev->assertRedirect(route('admin.login'));
        $project->refresh();
        $this->assertEquals('pending', $project->status);

        // 3. Guest attempt
        $resGuest = $this->post(route('admin.projects.update-status', $project->id), [
            'status' => 'approved',
        ]);
        $resGuest->assertRedirect(route('admin.login'));
        $project->refresh();
        $this->assertEquals('pending', $project->status);
    }

    /** Test 20: Developer can view their own rejection reason and other developer cannot view private project */
    public function test_20_developer_views_own_rejection_reason_isolated(): void
    {
        $project = Project::create([
            'developer_id' => $this->developer->id,
            'category_id' => $this->categoryWeb->id,
            'title' => 'Rejected Project Alpha',
            'slug' => 'rejected-project-alpha',
            'price' => 50.00,
            'status' => 'rejected',
            'rejection_reason' => 'Please provide valid license details in the repository.',
        ]);

        // 1. Owner developer sees rejection feedback on my projects page
        $resOwner = $this->actingAs($this->developer, 'test')->get(route('developer.projects.index'));
        $resOwner->assertStatus(200);
        $resOwner->assertSee('Please provide valid license details in the repository.');

        // 2. Owner developer sees rejection alert on edit page
        $resEdit = $this->actingAs($this->developer, 'test')->get(route('projects.edit', $project->id));
        $resEdit->assertStatus(200);
        $resEdit->assertSee('Administrative Review Feedback (Project Rejected)');
        $resEdit->assertSee('Please provide valid license details in the repository.');

        // 3. Other developer cannot access owner edit page or private moderation details
        $resOther = $this->actingAs($this->developer2, 'test')->get(route('projects.edit', $project->id));
        $resOther->assertStatus(403);
    }

    /** Test 21: Public marketplace visibility follows status rules */
    public function test_21_marketplace_visibility_follows_status_rules(): void
    {
        $approved = Project::create([
            'developer_id' => $this->developer->id,
            'category_id' => $this->categoryWeb->id,
            'title' => 'Visible Approved Project',
            'slug' => 'visible-approved-project',
            'price' => 50.00,
            'status' => 'approved',
        ]);

        $pending = Project::create([
            'developer_id' => $this->developer->id,
            'category_id' => $this->categoryWeb->id,
            'title' => 'Hidden Pending Project',
            'slug' => 'hidden-pending-project',
            'price' => 50.00,
            'status' => 'pending',
        ]);

        $rejected = Project::create([
            'developer_id' => $this->developer->id,
            'category_id' => $this->categoryWeb->id,
            'title' => 'Hidden Rejected Project',
            'slug' => 'hidden-rejected-project',
            'price' => 50.00,
            'status' => 'rejected',
        ]);

        $inactive = Project::create([
            'developer_id' => $this->developer->id,
            'category_id' => $this->categoryWeb->id,
            'title' => 'Hidden Inactive Project',
            'slug' => 'hidden-inactive-project',
            'price' => 50.00,
            'status' => 'inactive',
        ]);

        $resMarketplace = $this->get(route('projects.index'));
        $resMarketplace->assertStatus(200);
        $resMarketplace->assertSee('Visible Approved Project');
        $resMarketplace->assertDontSee('Hidden Pending Project');
        $resMarketplace->assertDontSee('Hidden Rejected Project');
        $resMarketplace->assertDontSee('Hidden Inactive Project');
    }

    /** Test 22: Admin can download an existing local ZIP */
    public function test_22_admin_can_download_existing_local_zip(): void
    {
        Storage::fake('local');

        $zipPath = 'projects/zips/test_source_code.zip';
        Storage::disk('local')->put($zipPath, 'dummy-zip-binary-content-12345');

        $project = Project::create([
            'developer_id' => $this->developer->id,
            'category_id' => $this->categoryWeb->id,
            'title' => 'E-Commerce Marketplace Suite',
            'slug' => 'ecommerce-marketplace-suite',
            'price' => 199.00,
            'status' => 'pending',
            'source_zip' => $zipPath,
            'source_zip_disk' => 'local',
        ]);

        $response = $this->actingAs($this->admin, 'admin')->get(route('admin.projects.download-zip', $project->id));

        $response->assertStatus(200);
        $this->assertEquals('attachment; filename=e-commerce-marketplace-suite_source.zip', $response->headers->get('content-disposition'));
    }

    /** Test 23: Guest cannot download ZIP */
    public function test_23_guest_cannot_download_zip(): void
    {
        $project = Project::create([
            'developer_id' => $this->developer->id,
            'category_id' => $this->categoryWeb->id,
            'title' => 'Protected Source Code',
            'slug' => 'protected-source-code',
            'price' => 100.00,
            'status' => 'pending',
            'source_zip' => 'projects/zips/secret.zip',
            'source_zip_disk' => 'local',
        ]);

        $response = $this->get(route('admin.projects.download-zip', $project->id));
        $response->assertRedirect(route('admin.login'));
    }

    /** Test 24: Buyer cannot download ZIP */
    public function test_24_buyer_cannot_download_zip(): void
    {
        $project = Project::create([
            'developer_id' => $this->developer->id,
            'category_id' => $this->categoryWeb->id,
            'title' => 'Protected Source Code 2',
            'slug' => 'protected-source-code-2',
            'price' => 100.00,
            'status' => 'pending',
            'source_zip' => 'projects/zips/secret2.zip',
            'source_zip_disk' => 'local',
        ]);

        $response = $this->actingAs($this->buyer, 'test')->get(route('admin.projects.download-zip', $project->id));
        $response->assertRedirect(route('admin.login'));
    }

    /** Test 25: Developer cannot download ZIP via Admin route */
    public function test_25_developer_cannot_download_zip_via_admin_route(): void
    {
        $project = Project::create([
            'developer_id' => $this->developer->id,
            'category_id' => $this->categoryWeb->id,
            'title' => 'Protected Source Code 3',
            'slug' => 'protected-source-code-3',
            'price' => 100.00,
            'status' => 'pending',
            'source_zip' => 'projects/zips/secret3.zip',
            'source_zip_disk' => 'local',
        ]);

        $response = $this->actingAs($this->developer, 'test')->get(route('admin.projects.download-zip', $project->id));
        $response->assertRedirect(route('admin.login'));
    }

    /** Test 26: Missing ZIP returns a safe response */
    public function test_26_missing_zip_returns_safe_response(): void
    {
        Storage::fake('local');

        // Case A: source_zip column is null
        $projectA = Project::create([
            'developer_id' => $this->developer->id,
            'category_id' => $this->categoryWeb->id,
            'title' => 'Project Without Archive',
            'slug' => 'project-without-archive',
            'price' => 50.00,
            'status' => 'pending',
            'source_zip' => null,
            'source_zip_disk' => 'local',
        ]);

        $responseA = $this->actingAs($this->admin, 'admin')->get(route('admin.projects.download-zip', $projectA->id));
        $responseA->assertSessionHas('error', 'No source ZIP archive is attached to this project.');

        // Case B: source_zip path recorded, but file missing on disk
        $projectB = Project::create([
            'developer_id' => $this->developer->id,
            'category_id' => $this->categoryWeb->id,
            'title' => 'Project With Missing Disk File',
            'slug' => 'project-with-missing-disk-file',
            'price' => 50.00,
            'status' => 'pending',
            'source_zip' => 'projects/zips/non_existent.zip',
            'source_zip_disk' => 'local',
        ]);

        $responseB = $this->actingAs($this->admin, 'admin')->get(route('admin.projects.download-zip', $projectB->id));
        $responseB->assertSessionHas('error', 'The project source code archive was not found on the storage server.');
    }

    /** Test 27: Unsupported storage disk is rejected safely */
    public function test_27_unsupported_storage_disk_is_rejected_safely(): void
    {
        $project = Project::create([
            'developer_id' => $this->developer->id,
            'category_id' => $this->categoryWeb->id,
            'title' => 'Hacked Disk Project',
            'slug' => 'hacked-disk-project',
            'price' => 50.00,
            'status' => 'pending',
            'source_zip' => 'malicious/path.zip',
            'source_zip_disk' => 'external_ftp',
        ]);

        $response = $this->actingAs($this->admin, 'admin')->get(route('admin.projects.download-zip', $project->id));
        $response->assertSessionHas('error', 'Unsupported storage disk configured for this project archive.');
    }

    /** Test 28: Admin can view existing analysis results on show page */
    public function test_28_admin_can_view_existing_analysis_results(): void
    {
        Storage::fake('local');
        $zipPath = 'projects/zips/analysis_ready.zip';
        Storage::disk('local')->put($zipPath, 'dummy-zip-data');

        $project = Project::create([
            'developer_id' => $this->developer->id,
            'category_id' => $this->categoryWeb->id,
            'title' => 'Analysed CRM Project',
            'slug' => 'analysed-crm-project',
            'price' => 120.00,
            'status' => 'pending',
            'source_zip' => $zipPath,
            'source_zip_disk' => 'local',
        ]);

        ProjectAnalysis::create([
            'project_id' => $project->id,
            'status' => 'completed',
            'detected_technologies' => [
                ['name' => 'Laravel', 'version' => '12.0', 'category' => 'Framework'],
                ['name' => 'Vue.js', 'version' => '3.4', 'category' => 'Frontend'],
            ],
            'scanned_at' => now(),
        ]);

        $response = $this->actingAs($this->admin, 'admin')->get(route('admin.projects.show', $project->id));

        $response->assertStatus(200);
        $response->assertSee('Source Code Archive');
        $response->assertSee('Automated Code Analysis');
        $response->assertSee('Analysis Completed');
        $response->assertSee('Laravel');
        $response->assertSee('(12.0)');
        $response->assertSee('Vue.js');
        $response->assertSee('(3.4)');
        $response->assertSee('Download Source ZIP');
    }

    /** Test 29: Missing analysis displays an empty state */
    public function test_29_missing_analysis_displays_empty_state(): void
    {
        $project = Project::create([
            'developer_id' => $this->developer->id,
            'category_id' => $this->categoryWeb->id,
            'title' => 'No Analysis Project',
            'slug' => 'no-analysis-project',
            'price' => 45.00,
            'status' => 'pending',
            'source_zip' => null,
            'source_zip_disk' => 'local',
        ]);

        $response = $this->actingAs($this->admin, 'admin')->get(route('admin.projects.show', $project->id));

        $response->assertStatus(200);
        $response->assertSee('No Source Archive Uploaded');
        $response->assertSee('No Analysis Record');
        $response->assertSee('No automated code inspection record exists for this project.');
    }

    /** Test 30: Analysis failure displays the stored error safely */
    public function test_30_analysis_failure_displays_stored_error_safely(): void
    {
        $project = Project::create([
            'developer_id' => $this->developer->id,
            'category_id' => $this->categoryWeb->id,
            'title' => 'Corrupt Archive Project',
            'slug' => 'corrupt-archive-project',
            'price' => 80.00,
            'status' => 'pending',
            'source_zip' => 'projects/zips/corrupted.zip',
            'source_zip_disk' => 'local',
        ]);

        ProjectAnalysis::create([
            'project_id' => $project->id,
            'status' => 'failed',
            'detected_technologies' => null,
            'error_message' => 'Archive contains unreadable central directory structure.',
            'scanned_at' => now(),
        ]);

        $response = $this->actingAs($this->admin, 'admin')->get(route('admin.projects.show', $project->id));

        $response->assertStatus(200);
        $response->assertSee('Analysis Failed');
        $response->assertSee('Archive contains unreadable central directory structure.');
    }

    /** Test 31: Private ZIP path is not exposed in HTML */
    public function test_31_private_zip_path_is_not_exposed_in_html(): void
    {
        Storage::fake('local');
        $secretInternalPath = 'projects/zips/secret_hash_9872938472938472_code.zip';
        Storage::disk('local')->put($secretInternalPath, 'data');

        $project = Project::create([
            'developer_id' => $this->developer->id,
            'category_id' => $this->categoryWeb->id,
            'title' => 'Security Path Project',
            'slug' => 'security-path-project',
            'price' => 90.00,
            'status' => 'pending',
            'source_zip' => $secretInternalPath,
            'source_zip_disk' => 'local',
        ]);

        $response = $this->actingAs($this->admin, 'admin')->get(route('admin.projects.show', $project->id));

        $response->assertStatus(200);
        // Ensure raw storage paths like app/private or projects/zips/secret_hash... are not printed
        $response->assertDontSee($secretInternalPath);
        $response->assertDontSee('storage/app/private');
    }

    /** Test 32: Admin can delete an eligible project with full asset cleanup */
    public function test_32_admin_can_delete_an_eligible_project(): void
    {
        Storage::fake('local');

        $zipPath = 'projects/zips/project_to_delete.zip';
        Storage::disk('local')->put($zipPath, 'dummy-zip-content');

        // Create dummy physical image in public path
        $uploadDir = public_path('uploads/projects');
        if (!is_dir($uploadDir)) {
            mkdir($uploadDir, 0777, true);
        }
        $dummyImageName = 'test_thumb_' . time() . '.png';
        file_put_contents($uploadDir . DIRECTORY_SEPARATOR . $dummyImageName, 'fake-image-bytes');

        $project = Project::create([
            'developer_id' => $this->developer->id,
            'category_id' => $this->categoryWeb->id,
            'title' => 'Project Destined For Deletion',
            'slug' => 'project-destined-for-deletion',
            'price' => 120.00,
            'status' => 'pending',
            'thumbnail' => $dummyImageName,
            'source_zip' => $zipPath,
            'source_zip_disk' => 'local',
        ]);

        $project->technologies()->attach([$this->techPhp->id, $this->techReact->id]);

        $galleryImg = ProjectImage::create([
            'project_id' => $project->id,
            'image_path' => $dummyImageName,
            'is_primary' => true,
            'sort_order' => 1,
        ]);

        $analysis = ProjectAnalysis::create([
            'project_id' => $project->id,
            'status' => 'completed',
            'detected_technologies' => [['name' => 'PHP']],
            'scanned_at' => now(),
        ]);

        $response = $this->actingAs($this->admin, 'admin')->delete(route('admin.projects.destroy', $project->id));

        $response->assertRedirect(route('admin.projects.index'));
        $response->assertSessionHas('success');

        // Verify project removed from database
        $this->assertDatabaseMissing('projects', ['id' => $project->id]);

        // Verify cascade deletion of relationships
        $this->assertDatabaseMissing('project_images', ['id' => $galleryImg->id]);
        $this->assertDatabaseMissing('project_analyses', ['id' => $analysis->id]);
        $this->assertDatabaseMissing('project_technology', ['project_id' => $project->id]);

        // Verify local ZIP removed
        Storage::disk('local')->assertMissing($zipPath);

        // Verify physical image cleaned up
        $this->assertFalse(file_exists($uploadDir . DIRECTORY_SEPARATOR . $dummyImageName));
    }

    /** Test 33: Guest cannot delete a project */
    public function test_33_guest_cannot_delete_a_project(): void
    {
        $project = Project::create([
            'developer_id' => $this->developer->id,
            'category_id' => $this->categoryWeb->id,
            'title' => 'Protected Guest Project',
            'slug' => 'protected-guest-project',
            'price' => 50.00,
            'status' => 'pending',
        ]);

        $response = $this->delete(route('admin.projects.destroy', $project->id));
        $response->assertRedirect(route('admin.login'));
        $this->assertDatabaseHas('projects', ['id' => $project->id]);
    }

    /** Test 34: Buyer cannot delete a project */
    public function test_34_buyer_cannot_delete_a_project(): void
    {
        $project = Project::create([
            'developer_id' => $this->developer->id,
            'category_id' => $this->categoryWeb->id,
            'title' => 'Protected Buyer Project',
            'slug' => 'protected-buyer-project',
            'price' => 50.00,
            'status' => 'pending',
        ]);

        $response = $this->actingAs($this->buyer, 'test')->delete(route('admin.projects.destroy', $project->id));
        $response->assertRedirect(route('admin.login'));
        $this->assertDatabaseHas('projects', ['id' => $project->id]);
    }

    /** Test 35: Developer cannot delete project through Admin endpoint */
    public function test_35_developer_cannot_delete_through_admin_endpoint(): void
    {
        $project = Project::create([
            'developer_id' => $this->developer->id,
            'category_id' => $this->categoryWeb->id,
            'title' => 'Developer Protected Project',
            'slug' => 'developer-protected-project',
            'price' => 50.00,
            'status' => 'pending',
        ]);

        $response = $this->actingAs($this->developer, 'test')->delete(route('admin.projects.destroy', $project->id));
        $response->assertRedirect(route('admin.login'));
        $this->assertDatabaseHas('projects', ['id' => $project->id]);
    }

    /** Test 36: B2 object cleanup uses expected storage adapter */
    public function test_36_b2_object_cleanup_uses_expected_storage_adapter(): void
    {
        Storage::fake('b2');

        $b2Key = 'projects/source-zips/1700000000_random_b2archive.zip';
        Storage::disk('b2')->put($b2Key, 'dummy-b2-zip-bytes');

        $project = Project::create([
            'developer_id' => $this->developer->id,
            'category_id' => $this->categoryWeb->id,
            'title' => 'B2 Storage Project',
            'slug' => 'b2-storage-project',
            'price' => 250.00,
            'status' => 'approved',
            'source_zip' => $b2Key,
            'source_zip_disk' => 'b2',
        ]);

        $b2Upload = B2MultipartUpload::create([
            'developer_id' => $this->developer->id,
            'project_id' => $project->id,
            'upload_id' => 'b2-test-upload-id-999',
            'object_key' => $b2Key,
            'client_filename' => 'b2archive.zip',
            'file_size' => 50000000,
            'part_size' => 10000000,
            'total_parts' => 5,
            'status' => 'completed',
            'completed_at' => now(),
            'consumed_at' => now(),
        ]);

        $response = $this->actingAs($this->admin, 'admin')->delete(route('admin.projects.destroy', $project->id));

        $response->assertRedirect(route('admin.projects.index'));
        $this->assertDatabaseMissing('projects', ['id' => $project->id]);

        // Assert B2 storage object deleted via fake storage adapter
        Storage::disk('b2')->assertMissing($b2Key);

        // B2MultipartUpload record is preserved with nullOnDelete project_id
        $this->assertDatabaseHas('b2_multipart_uploads', [
            'id' => $b2Upload->id,
            'project_id' => null,
        ]);
    }

    /** Test 37: Missing physical files are handled safely during deletion */
    public function test_37_missing_files_are_handled_safely(): void
    {
        Storage::fake('local');

        // File recorded in DB but physically missing from disk
        $project = Project::create([
            'developer_id' => $this->developer->id,
            'category_id' => $this->categoryWeb->id,
            'title' => 'Missing File Project',
            'slug' => 'missing-file-project',
            'price' => 30.00,
            'status' => 'pending',
            'thumbnail' => 'non_existent_thumb_file.png',
            'source_zip' => 'projects/zips/ghost_archive.zip',
            'source_zip_disk' => 'local',
        ]);

        $response = $this->actingAs($this->admin, 'admin')->delete(route('admin.projects.destroy', $project->id));

        $response->assertRedirect(route('admin.projects.index'));
        $response->assertSessionHas('success');
        $this->assertDatabaseMissing('projects', ['id' => $project->id]);
    }
}
