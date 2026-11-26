<?php

namespace Tests\Feature;

use App\Models\Admin;
use App\Models\Category;
use App\Models\Project;
use App\Models\Registration;
use App\Models\Technology;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class TechnologyCatalogFullSuiteTest extends TestCase
{
    use RefreshDatabase;

    protected $admin;
    protected $developer;
    protected $buyer;
    protected $category;

    protected function setUp(): void
    {
        parent::setUp();

        // 1. Create Admin
        $this->admin = Admin::create([
            'name' => 'Super Admin',
            'email' => 'admin@devmarket.test',
            'password' => bcrypt('password123'),
        ]);

        // 2. Create Developer
        $this->developer = Registration::create([
            'role' => 'developer',
            'name' => 'Dev Alice',
            'email' => 'alice@devmarket.test',
            'phone' => 9998887776,
            'password' => bcrypt('secret123'),
            'status' => 1,
            'email_verified_at' => now(),
        ]);

        // 3. Create Buyer
        $this->buyer = Registration::create([
            'role' => 'buyer',
            'name' => 'Buyer Bob',
            'email' => 'bob@devmarket.test',
            'phone' => 9998887775,
            'password' => bcrypt('secret123'),
            'status' => 1,
            'email_verified_at' => now(),
        ]);

        // 4. Create Category
        $this->category = Category::create([
            'name' => 'E-Commerce Platforms',
            'slug' => 'e-commerce-platforms',
            'status' => 'approved',
        ]);
    }

    /** Test 1: Admin can create a technology */
    public function test_1_admin_can_create_technology()
    {
        $response = $this->actingAs($this->admin, 'admin')->post(route('admin.technologies.store'), [
            'name' => 'FastAPI',
            'category' => 'Backend',
            'icon' => 'fa-solid fa-bolt',
            'description' => 'Modern, fast web framework for building APIs with Python.',
            'status' => 'active',
        ]);

        $response->assertRedirect(route('admin.technologies.index'));
        $this->assertDatabaseHas('technologies', [
            'name' => 'FastAPI',
            'slug' => 'fastapi',
            'status' => 'active',
        ]);
    }

    /** Test 2: Admin can edit a technology */
    public function test_2_admin_can_edit_technology()
    {
        $tech = Technology::create([
            'name' => 'Vue.js',
            'slug' => 'vue-js',
            'category' => 'Frontend',
            'status' => 'active',
        ]);

        $response = $this->actingAs($this->admin, 'admin')->put(route('admin.technologies.update', $tech->id), [
            'name' => 'Vue 3',
            'category' => 'Frontend Framework',
            'status' => 'active',
        ]);

        $response->assertRedirect(route('admin.technologies.index'));
        $this->assertDatabaseHas('technologies', [
            'id' => $tech->id,
            'name' => 'Vue 3',
            'slug' => 'vue-3',
        ]);
    }

    /** Test 3: Admin can toggle technology status */
    public function test_3_admin_can_toggle_technology_status()
    {
        $tech = Technology::create([
            'name' => 'AngularJS',
            'slug' => 'angularjs',
            'status' => 'active',
        ]);

        $response = $this->actingAs($this->admin, 'admin')->postJson(route('admin.technologies.update-status', $tech->id), [
            'status' => 'inactive',
        ]);

        $response->assertOk();
        $this->assertDatabaseHas('technologies', [
            'id' => $tech->id,
            'status' => 'inactive',
        ]);
    }

    /** Test 4: Developer and Buyer cannot create or manage technologies */
    public function test_4_developer_and_buyer_cannot_create_or_manage_technologies()
    {
        // Unauthenticated
        $this->get(route('admin.technologies.index'))->assertRedirect(route('admin.login'));
        $this->post(route('admin.technologies.store'), ['name' => 'HackTech'])->assertRedirect(route('admin.login'));

        // Developer
        $this->actingAs($this->developer, 'test')
            ->post(route('admin.technologies.store'), ['name' => 'HackTech'])
            ->assertRedirect(route('admin.login'));

        // Buyer
        $this->actingAs($this->buyer, 'test')
            ->post(route('admin.technologies.store'), ['name' => 'HackTech'])
            ->assertRedirect(route('admin.login'));
    }

    /** Test 5: Developer can select multiple active technologies during project upload */
    public function test_5_developer_can_select_multiple_active_technologies()
    {
        $php = Technology::create(['name' => 'PHP', 'slug' => 'php', 'status' => 'active']);
        $laravel = Technology::create(['name' => 'Laravel', 'slug' => 'laravel', 'status' => 'active']);
        $mysql = Technology::create(['name' => 'MySQL', 'slug' => 'mysql', 'status' => 'active']);
        $inactiveTech = Technology::create(['name' => 'Cobol', 'slug' => 'cobol', 'status' => 'inactive']);

        $response = $this->actingAs($this->developer, 'test')->post(route('projects.store'), [
            'title' => 'SaaS Starter Kit',
            'category_id' => $this->category->id,
            'description' => 'Production-ready SaaS boilerplate with authentication and billing.',
            'price' => 49.99,
            'currency' => 'USD',
            'technologies' => [$php->id, $laravel->id, $mysql->id],
        ]);

        $response->assertRedirect(route('developer.projects.index'));

        $project = Project::where('title', 'SaaS Starter Kit')->first();
        $this->assertNotNull($project);
        $this->assertCount(3, $project->technologies);
        $this->assertTrue($project->technologies->contains($php));
        $this->assertTrue($project->technologies->contains($laravel));
        $this->assertTrue($project->technologies->contains($mysql));
    }

    /** Test 6: Inactive technologies cannot be selected for new project associations */
    public function test_6_inactive_technologies_cannot_be_selected_for_new_project()
    {
        $inactiveTech = Technology::create(['name' => 'Silverlight', 'slug' => 'silverlight', 'status' => 'inactive']);

        $response = $this->actingAs($this->developer, 'test')->post(route('projects.store'), [
            'title' => 'Invalid Tech Project',
            'category_id' => $this->category->id,
            'description' => 'Test project with invalid tech.',
            'price' => 20,
            'currency' => 'USD',
            'technologies' => [$inactiveTech->id],
        ]);

        $response->assertSessionHasErrors('technologies.0');
    }

    /** Test 7: Developer can edit their own project technologies and sync changes */
    public function test_7_developer_can_edit_own_project_technologies()
    {
        $react = Technology::create(['name' => 'React', 'slug' => 'react', 'status' => 'active']);
        $vue = Technology::create(['name' => 'Vue', 'slug' => 'vue', 'status' => 'active']);

        $project = Project::create([
            'developer_id' => $this->developer->id,
            'category_id' => $this->category->id,
            'title' => 'Frontend UI Template',
            'slug' => 'frontend-ui-template',
            'description' => 'A clean dashboard UI built with modern frontend tools.',
            'price' => 19.00,
            'currency' => 'USD',
            'status' => 'approved',
        ]);
        $project->technologies()->sync([$react->id]);

        // Developer updates project to replace React with Vue
        $response = $this->actingAs($this->developer, 'test')->put(route('projects.update', $project->id), [
            'title' => 'Frontend UI Template Updated',
            'category_id' => $this->category->id,
            'description' => 'A clean dashboard UI built with modern frontend tools updated.',
            'price' => 19.00,
            'currency' => 'USD',
            'technologies' => [$vue->id],
        ]);

        $response->assertRedirect(route('developer.projects.index'));
        $project->refresh();

        $this->assertCount(1, $project->technologies);
        $this->assertTrue($project->technologies->contains($vue));
        $this->assertFalse($project->technologies->contains($react));
    }

    /** Test 8: Developer cannot edit another developer's project technologies */
    public function test_8_developer_cannot_edit_another_developers_project()
    {
        $otherDev = Registration::create([
            'role' => 'developer',
            'name' => 'Dev Other',
            'email' => 'other@devmarket.test',
            'phone' => 1234567890,
            'password' => bcrypt('password'),
            'status' => 1,
        ]);

        $project = Project::create([
            'developer_id' => $otherDev->id,
            'category_id' => $this->category->id,
            'title' => 'Other Dev System',
            'slug' => 'other-dev-system',
            'description' => 'Protected system.',
            'price' => 50,
            'currency' => 'USD',
            'status' => 'approved',
        ]);

        $response = $this->actingAs($this->developer, 'test')->put(route('projects.update', $project->id), [
            'title' => 'Hacked System',
            'category_id' => $this->category->id,
            'description' => 'Attempted hijack.',
            'price' => 1,
            'currency' => 'USD',
            'technologies' => [],
        ]);

        $response->assertStatus(403);
    }

    /** Test 9: Public marketplace filters projects by technology */
    public function test_9_public_marketplace_filters_by_technology()
    {
        $python = Technology::create(['name' => 'Python', 'slug' => 'python', 'status' => 'active']);
        $node = Technology::create(['name' => 'Node.js', 'slug' => 'node-js', 'status' => 'active']);

        $pyProject = Project::create([
            'developer_id' => $this->developer->id,
            'category_id' => $this->category->id,
            'title' => 'AI Scraper',
            'slug' => 'ai-scraper',
            'description' => 'Python web scraping bot.',
            'price' => 29,
            'currency' => 'USD',
            'status' => 'approved',
        ]);
        $pyProject->technologies()->sync([$python->id]);

        $nodeProject = Project::create([
            'developer_id' => $this->developer->id,
            'category_id' => $this->category->id,
            'title' => 'Realtime Chat Server',
            'slug' => 'realtime-chat-server',
            'description' => 'Node JS socket server.',
            'price' => 35,
            'currency' => 'USD',
            'status' => 'approved',
        ]);
        $nodeProject->technologies()->sync([$node->id]);

        // Filter by Python technology
        $response = $this->get(route('projects.index', ['technology' => 'python']));
        $response->assertOk();
        $response->assertSee('AI Scraper');
        $response->assertDontSee('Realtime Chat Server');

        // Filter by Node technology
        $responseNode = $this->get(route('projects.index', ['technology' => 'node-js']));
        $responseNode->assertOk();
        $responseNode->assertSee('Realtime Chat Server');
        $responseNode->assertDontSee('AI Scraper');
    }

    /** Test 10: Project details page renders technology stack */
    public function test_10_project_details_renders_technology_stack()
    {
        $laravel = Technology::create(['name' => 'Laravel', 'slug' => 'laravel', 'icon' => 'fa-brands fa-laravel', 'status' => 'active']);

        $project = Project::create([
            'developer_id' => $this->developer->id,
            'category_id' => $this->category->id,
            'title' => 'DevMarket Lite Core',
            'slug' => 'devmarket-lite-core',
            'description' => 'Marketplace engine.',
            'price' => 99,
            'currency' => 'USD',
            'status' => 'approved',
        ]);
        $project->technologies()->sync([$laravel->id]);

        $response = $this->get(route('project.show', $project->slug));
        $response->assertOk();
        $response->assertSee('Technology Stack');
        $response->assertSee('Laravel');
        $response->assertSee('fa-brands fa-laravel');
    }

    /** Test 11: Admin cannot delete a technology that is in use by a project */
    public function test_11_admin_cannot_delete_technology_in_use()
    {
        $tech = Technology::create(['name' => 'PostgreSQL', 'slug' => 'postgresql', 'status' => 'active']);

        $project = Project::create([
            'developer_id' => $this->developer->id,
            'category_id' => $this->category->id,
            'title' => 'Database Project',
            'slug' => 'database-project',
            'description' => 'Project using postgres.',
            'price' => 50,
            'currency' => 'USD',
            'status' => 'approved',
        ]);
        $project->technologies()->sync([$tech->id]);

        $response = $this->actingAs($this->admin, 'admin')->delete(route('admin.technologies.destroy', $tech->id));
        $response->assertRedirect();
        $response->assertSessionHas('failed');

        $this->assertDatabaseHas('technologies', ['id' => $tech->id]);
    }

    /** Test 12: Admin can search and filter the technology catalog */
    public function test_12_admin_can_search_and_filter_technologies()
    {
        Technology::create(['name' => 'Docker', 'slug' => 'docker', 'category' => 'DevOps', 'status' => 'active']);
        Technology::create(['name' => 'Kubernetes', 'slug' => 'kubernetes', 'category' => 'DevOps', 'status' => 'inactive']);
        Technology::create(['name' => 'Tailwind CSS', 'slug' => 'tailwind-css', 'category' => 'Frontend', 'status' => 'active']);

        // Search by name
        $searchRes = $this->actingAs($this->admin, 'admin')->get(route('admin.technologies.index', ['search' => 'Docker']));
        $searchRes->assertOk();
        $searchRes->assertSee('Docker');
        $searchRes->assertDontSee('Kubernetes');

        // Filter by status
        $statusRes = $this->actingAs($this->admin, 'admin')->get(route('admin.technologies.index', ['status' => 'inactive']));
        $statusRes->assertOk();
        $statusRes->assertSee('Kubernetes');
        $statusRes->assertDontSee('Tailwind CSS');

        // Filter by category
        $catRes = $this->actingAs($this->admin, 'admin')->get(route('admin.technologies.index', ['category' => 'Frontend']));
        $catRes->assertOk();
        $catRes->assertSee('Tailwind CSS');
        $catRes->assertDontSee('Docker');
    }

    /** Test 13: Admin can view technology details and associated projects */
    public function test_13_admin_can_view_associated_projects_for_technology()
    {
        $tech = Technology::create(['name' => 'Redis', 'slug' => 'redis', 'category' => 'Database', 'status' => 'active']);

        $proj = Project::create([
            'developer_id' => $this->developer->id,
            'category_id' => $this->category->id,
            'title' => 'High Speed Cache Engine',
            'slug' => 'high-speed-cache-engine',
            'description' => 'Fast caching implementation using Redis.',
            'price' => 75,
            'currency' => 'USD',
            'status' => 'approved',
        ]);
        $proj->technologies()->sync([$tech->id]);

        $response = $this->actingAs($this->admin, 'admin')->get(route('admin.technologies.show', $tech->id));
        $response->assertOk();
        $response->assertSee('Redis');
        $response->assertSee('High Speed Cache Engine');
        $response->assertSee('Dev Alice');
    }

    /** Test 14: Developer can remove all assigned technologies from their own project */
    public function test_14_developer_can_remove_all_technologies_from_project()
    {
        $tech = Technology::create(['name' => 'GraphQL', 'slug' => 'graphql', 'status' => 'active']);

        $project = Project::create([
            'developer_id' => $this->developer->id,
            'category_id' => $this->category->id,
            'title' => 'API Hub',
            'slug' => 'api-hub',
            'description' => 'API project.',
            'price' => 30,
            'currency' => 'USD',
            'status' => 'approved',
        ]);
        $project->technologies()->sync([$tech->id]);
        $this->assertCount(1, $project->technologies);

        // Developer updates project submitting empty technologies array
        $response = $this->actingAs($this->developer, 'test')->put(route('projects.update', $project->id), [
            'title' => 'API Hub Updated',
            'category_id' => $this->category->id,
            'description' => 'API project without technologies.',
            'price' => 30,
            'currency' => 'USD',
            'technologies' => [],
        ]);

        $response->assertRedirect(route('developer.projects.index'));
        $project->refresh();
        $this->assertCount(0, $project->technologies);
    }

    /** Test 15: Developer cannot assign newly inactive technologies when editing project */
    public function test_15_developer_cannot_assign_new_inactive_tech_on_update()
    {
        $inactive = Technology::create(['name' => 'Flash', 'slug' => 'flash', 'status' => 'inactive']);

        $project = Project::create([
            'developer_id' => $this->developer->id,
            'category_id' => $this->category->id,
            'title' => 'Legacy Web App',
            'slug' => 'legacy-web-app',
            'description' => 'Legacy application.',
            'price' => 15,
            'currency' => 'USD',
            'status' => 'approved',
        ]);

        $response = $this->actingAs($this->developer, 'test')->put(route('projects.update', $project->id), [
            'title' => 'Legacy Web App Updated',
            'category_id' => $this->category->id,
            'description' => 'Legacy application.',
            'price' => 15,
            'currency' => 'USD',
            'technologies' => [$inactive->id],
        ]);

        $response->assertSessionHasErrors('technologies.0');
    }

    /** Test 16: Buyer can view the public Technology Catalog */
    public function test_16_buyer_can_view_public_technology_catalog()
    {
        Technology::create(['name' => 'Spring Boot', 'slug' => 'spring-boot', 'category' => 'Backend', 'status' => 'active']);
        Technology::create(['name' => 'Deprecated Tool', 'slug' => 'deprecated-tool', 'status' => 'inactive']);

        $response = $this->actingAs($this->buyer, 'test')->get(route('technologies.index'));
        $response->assertOk();
        $response->assertSee('Spring Boot');
        // Inactive tech should NOT appear in public catalog
        $response->assertDontSee('Deprecated Tool');
    }

    /** Test 17: Buyer and guest can search projects by technology name */
    public function test_17_buyer_and_guest_can_search_projects_by_technology_name()
    {
        $flutter = Technology::create(['name' => 'Flutter', 'slug' => 'flutter', 'status' => 'active']);

        $project = Project::create([
            'developer_id' => $this->developer->id,
            'category_id' => $this->category->id,
            'title' => 'Cross-Platform Mobile App',
            'slug' => 'cross-platform-mobile-app',
            'description' => 'A clean mobile shopping experience.',
            'price' => 89,
            'currency' => 'USD',
            'status' => 'approved',
        ]);
        $project->technologies()->sync([$flutter->id]);

        // Buyer searches "Flutter"
        $responseBuyer = $this->actingAs($this->buyer, 'test')->get(route('projects.index', ['search' => 'Flutter']));
        $responseBuyer->assertOk();
        $responseBuyer->assertSee('Cross-Platform Mobile App');

        // Guest searches "Flutter"
        $responseGuest = $this->get(route('projects.index', ['search' => 'Flutter']));
        $responseGuest->assertOk();
        $responseGuest->assertSee('Cross-Platform Mobile App');
    }

    /** Test 18: Buyer and guest can filter projects by multiple technologies */
    public function test_18_buyer_and_guest_can_filter_projects_by_multiple_technologies()
    {
        $nextjs = Technology::create(['name' => 'Next.js', 'slug' => 'next-js', 'status' => 'active']);
        $tailwind = Technology::create(['name' => 'Tailwind', 'slug' => 'tailwind', 'status' => 'active']);
        $django = Technology::create(['name' => 'Django', 'slug' => 'django', 'status' => 'active']);

        $p1 = Project::create([
            'developer_id' => $this->developer->id,
            'category_id' => $this->category->id,
            'title' => 'Next + Tailwind Template',
            'slug' => 'next-tailwind-template',
            'description' => 'Modern SSR stack.',
            'price' => 45,
            'currency' => 'USD',
            'status' => 'approved',
        ]);
        $p1->technologies()->sync([$nextjs->id, $tailwind->id]);

        $p2 = Project::create([
            'developer_id' => $this->developer->id,
            'category_id' => $this->category->id,
            'title' => 'Python Django Portal',
            'slug' => 'python-django-portal',
            'description' => 'Backend enterprise portal.',
            'price' => 60,
            'currency' => 'USD',
            'status' => 'approved',
        ]);
        $p2->technologies()->sync([$django->id]);

        // Filter by comma-separated technologies: next-js,tailwind
        $response = $this->actingAs($this->buyer, 'test')->get(route('projects.index', ['technology' => 'next-js,tailwind']));
        $response->assertOk();
        $response->assertSee('Next + Tailwind Template');
        $response->assertDontSee('Python Django Portal');
    }

    /** Test 19: Buyer cannot access developer project create/store or admin technology routes */
    public function test_19_buyer_cannot_access_developer_project_crud()
    {
        // Buyer attempts to access developer create project
        $this->actingAs($this->buyer, 'test')
            ->get(route('projects.create'))
            ->assertStatus(403);

        // Buyer attempts to store project
        $this->actingAs($this->buyer, 'test')
            ->post(route('projects.store'), ['title' => 'Buyer Project'])
            ->assertStatus(403);

        // Buyer attempts to toggle admin technology status
        $tech = Technology::create(['name' => 'Ruby', 'slug' => 'ruby', 'status' => 'active']);
        $this->actingAs($this->buyer, 'test')
            ->post(route('admin.technologies.update-status', $tech->id), ['status' => 'inactive'])
            ->assertRedirect(route('admin.login'));
    }

    /** Test 20: Guest can browse public technology catalog without authentication */
    public function test_20_guest_can_browse_technology_catalog_and_marketplace()
    {
        $tech = Technology::create(['name' => 'Go', 'slug' => 'go', 'status' => 'active']);

        $response = $this->get(route('technologies.index'));
        $response->assertOk();
        $response->assertSee('Go');

        $marketRes = $this->get(route('projects.index', ['technology' => 'go']));
        $marketRes->assertOk();
    }
}
