<?php

namespace Tests\Feature;

use App\Models\Admin;
use App\Models\B2MultipartUpload;
use App\Models\Category;
use App\Models\Project;
use App\Models\Registration;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class AdminStorageManagementTest extends TestCase
{
    use RefreshDatabase;

    protected $admin;
    protected $developer;
    protected $developer2;
    protected $buyer;
    protected $category;

    protected function setUp(): void
    {
        parent::setUp();

        $this->admin = Admin::create([
            'name' => 'Storage Super Admin',
            'email' => 'storageadmin@devmarket.test',
            'password' => bcrypt('password123'),
        ]);

        $this->developer = Registration::create([
            'name' => 'Alice Dev',
            'email' => 'alice.dev@storage.test',
            'phone' => 9876543210,
            'password' => bcrypt('password123'),
            'role' => 'developer',
            'status' => 1,
            'country_code' => 'IN',
            'currency_code' => 'INR',
        ]);

        $this->developer2 = Registration::create([
            'name' => 'Bob Dev',
            'email' => 'bob.dev@storage.test',
            'phone' => 9876543211,
            'password' => bcrypt('password123'),
            'role' => 'developer',
            'status' => 1,
            'country_code' => 'IN',
            'currency_code' => 'INR',
        ]);

        $this->buyer = Registration::create([
            'name' => 'Charlie Buyer',
            'email' => 'charlie@buyer.test',
            'phone' => 9876543212,
            'password' => bcrypt('password123'),
            'role' => 'buyer',
            'status' => 1,
            'country_code' => 'IN',
            'currency_code' => 'INR',
        ]);

        $this->category = Category::create([
            'name' => 'Web Apps',
            'slug' => 'web-apps',
            'description' => 'Web applications category',
            'status' => 'approved',
        ]);
    }

    /** Test 1: Admin can access storage dashboard */
    public function test_1_admin_can_access_storage_dashboard(): void
    {
        $response = $this->actingAs($this->admin, 'admin')->get(route('admin.storage.index'));

        $response->assertStatus(200);
        $response->assertViewIs('admin.storage.index');
        $response->assertSee('Cloud Storage Management');
        $response->assertSee('Tracked B2 Cloud Storage');
        $response->assertSee('Tracked Local Storage');
    }

    /** Test 2: Guest cannot access storage dashboard */
    public function test_2_guest_cannot_access_storage_dashboard(): void
    {
        $response = $this->get(route('admin.storage.index'));
        $response->assertRedirect(route('admin.login'));
    }

    /** Test 3: Buyer cannot access storage dashboard */
    public function test_3_buyer_cannot_access_storage_dashboard(): void
    {
        $response = $this->actingAs($this->buyer, 'test')->get(route('admin.storage.index'));
        $response->assertRedirect(route('admin.login'));
    }

    /** Test 4: Developer cannot access storage dashboard */
    public function test_4_developer_cannot_access_storage_dashboard(): void
    {
        $response = $this->actingAs($this->developer, 'test')->get(route('admin.storage.index'));
        $response->assertRedirect(route('admin.login'));
    }

    /** Test 5: Total B2 storage calculation */
    public function test_5_total_b2_storage_calculation(): void
    {
        Project::create([
            'developer_id' => $this->developer->id,
            'category_id' => $this->category->id,
            'title' => 'B2 Project 1',
            'slug' => 'b2-project-1',
            'price' => 50,
            'status' => 'approved',
            'source_zip' => 'projects/source-zips/b2_1.zip',
            'source_zip_disk' => 'b2',
            'source_zip_size_bytes' => 10485760, // 10 MB
        ]);

        Project::create([
            'developer_id' => $this->developer2->id,
            'category_id' => $this->category->id,
            'title' => 'B2 Project 2',
            'slug' => 'b2-project-2',
            'price' => 75,
            'status' => 'approved',
            'source_zip' => 'projects/source-zips/b2_2.zip',
            'source_zip_disk' => 'b2',
            'source_zip_size_bytes' => 20971520, // 20 MB
        ]);

        $response = $this->actingAs($this->admin, 'admin')->get(route('admin.storage.index'));
        $response->assertStatus(200);
        $response->assertSee('30.00 MB'); // Total B2 size
    }

    /** Test 6: Local storage calculation */
    public function test_6_local_storage_calculation(): void
    {
        Project::create([
            'developer_id' => $this->developer->id,
            'category_id' => $this->category->id,
            'title' => 'Local Project 1',
            'slug' => 'local-project-1',
            'price' => 40,
            'status' => 'approved',
            'source_zip' => 'projects/zips/local_1.zip',
            'source_zip_disk' => 'local',
            'source_zip_size_bytes' => 5242880, // 5 MB
        ]);

        $response = $this->actingAs($this->admin, 'admin')->get(route('admin.storage.index'));
        $response->assertStatus(200);
        $response->assertSee('5.00 MB'); // Local size
    }

    /** Test 7: Developer storage aggregation */
    public function test_7_developer_storage_aggregation(): void
    {
        // Alice has 2 projects (15 MB total)
        Project::create([
            'developer_id' => $this->developer->id,
            'category_id' => $this->category->id,
            'title' => 'Alice Project A',
            'slug' => 'alice-project-a',
            'price' => 50,
            'status' => 'approved',
            'source_zip' => 'projects/zips/alice_a.zip',
            'source_zip_disk' => 'local',
            'source_zip_size_bytes' => 10485760, // 10 MB
        ]);

        Project::create([
            'developer_id' => $this->developer->id,
            'category_id' => $this->category->id,
            'title' => 'Alice Project B',
            'slug' => 'alice-project-b',
            'price' => 50,
            'status' => 'approved',
            'source_zip' => 'projects/zips/alice_b.zip',
            'source_zip_disk' => 'local',
            'source_zip_size_bytes' => 5242880, // 5 MB
        ]);

        // Bob has 1 project (2 MB)
        Project::create([
            'developer_id' => $this->developer2->id,
            'category_id' => $this->category->id,
            'title' => 'Bob Project A',
            'slug' => 'bob-project-a',
            'price' => 50,
            'status' => 'approved',
            'source_zip' => 'projects/zips/bob_a.zip',
            'source_zip_disk' => 'local',
            'source_zip_size_bytes' => 2097152, // 2 MB
        ]);

        $response = $this->actingAs($this->admin, 'admin')->get(route('admin.storage.developers'));

        $response->assertStatus(200);
        $response->assertSee('Alice Dev');
        $response->assertSee('15.00 MB');
        $response->assertSee('Bob Dev');
        $response->assertSee('2.00 MB');
    }

    /** Test 8: Project catalog search and filters */
    public function test_8_project_catalog_search_and_filters(): void
    {
        Project::create([
            'developer_id' => $this->developer->id,
            'category_id' => $this->category->id,
            'title' => 'SaaS CRM Application',
            'slug' => 'saas-crm-application',
            'price' => 100,
            'status' => 'approved',
            'source_zip' => 'projects/source-zips/saas_crm.zip',
            'source_zip_disk' => 'b2',
            'source_zip_size_bytes' => 10485760,
        ]);

        Project::create([
            'developer_id' => $this->developer2->id,
            'category_id' => $this->category->id,
            'title' => 'Mobile Food App',
            'slug' => 'mobile-food-app',
            'price' => 100,
            'status' => 'approved',
            'source_zip' => 'projects/zips/mobile_food.zip',
            'source_zip_disk' => 'local',
            'source_zip_size_bytes' => 5242880,
        ]);

        // Filter by disk = b2
        $resB2 = $this->actingAs($this->admin, 'admin')->get(route('admin.storage.projects', ['disk' => 'b2']));
        $resB2->assertSee('SaaS CRM Application');
        $resB2->assertDontSee('Mobile Food App');

        // Search by keyword
        $resSearch = $this->actingAs($this->admin, 'admin')->get(route('admin.storage.projects', ['search' => 'Food']));
        $resSearch->assertSee('Mobile Food App');
        $resSearch->assertDontSee('SaaS CRM Application');
    }

    /** Test 9: Metadata refresh for individual project */
    public function test_9_metadata_refresh_for_individual_project(): void
    {
        Storage::fake('local');

        $zipPath = 'projects/zips/refresh_test.zip';
        Storage::disk('local')->put($zipPath, str_repeat('A', 8192)); // 8 KB

        $project = Project::create([
            'developer_id' => $this->developer->id,
            'category_id' => $this->category->id,
            'title' => 'Pending Size Project',
            'slug' => 'pending-size-project',
            'price' => 50,
            'status' => 'pending',
            'source_zip' => $zipPath,
            'source_zip_disk' => 'local',
            'source_zip_size_bytes' => null, // Initially uncalculated
        ]);

        $response = $this->actingAs($this->admin, 'admin')->post(route('admin.storage.refresh', $project->id));

        $response->assertRedirect();
        $response->assertSessionHas('success');

        $project->refresh();
        $this->assertEquals(8192, $project->source_zip_size_bytes);
    }

    /** Test 10: Metadata refresh handles missing file safely */
    public function test_10_metadata_refresh_handles_missing_file_safely(): void
    {
        Storage::fake('local');

        $project = Project::create([
            'developer_id' => $this->developer->id,
            'category_id' => $this->category->id,
            'title' => 'Missing Disk Project',
            'slug' => 'missing-disk-project',
            'price' => 50,
            'status' => 'pending',
            'source_zip' => 'projects/zips/ghost.zip',
            'source_zip_disk' => 'local',
            'source_zip_size_bytes' => null,
        ]);

        $response = $this->actingAs($this->admin, 'admin')->post(route('admin.storage.refresh', $project->id));

        $response->assertRedirect();
        $response->assertSessionHas('error');
    }

    /** Test 11: Storage backfill artisan command */
    public function test_11_storage_backfill_artisan_command(): void
    {
        Storage::fake('local');

        $zipPath = 'projects/zips/command_test.zip';
        Storage::disk('local')->put($zipPath, str_repeat('X', 4096)); // 4 KB

        $project = Project::create([
            'developer_id' => $this->developer->id,
            'category_id' => $this->category->id,
            'title' => 'Artisan Test Project',
            'slug' => 'artisan-test-project',
            'price' => 50,
            'status' => 'pending',
            'source_zip' => $zipPath,
            'source_zip_disk' => 'local',
            'source_zip_size_bytes' => null,
        ]);

        $this->artisan('devmarket:storage-backfill')
            ->expectsOutputToContain('Storage Metadata Backfill Summary')
            ->assertSuccessful();

        $project->refresh();
        $this->assertEquals(4096, $project->source_zip_size_bytes);
    }

    /** Test 12: Private storage path is not exposed in HTML */
    public function test_12_private_storage_path_is_not_exposed_in_html(): void
    {
        $internalSecretPath = 'projects/source-zips/hash_secret_999888_app.zip';

        Project::create([
            'developer_id' => $this->developer->id,
            'category_id' => $this->category->id,
            'title' => 'Secret Internal Path Project',
            'slug' => 'secret-internal-path-project',
            'price' => 50,
            'status' => 'approved',
            'source_zip' => $internalSecretPath,
            'source_zip_disk' => 'b2',
            'source_zip_size_bytes' => 1048576,
        ]);

        $response = $this->actingAs($this->admin, 'admin')->get(route('admin.storage.projects'));

        $response->assertStatus(200);
        // Only basename should be shown, never the internal folder prefix
        $response->assertSee('hash_secret_999888_app.zip');
        $response->assertDontSee('projects/source-zips/hash_secret_999888_app.zip');
    }
}
