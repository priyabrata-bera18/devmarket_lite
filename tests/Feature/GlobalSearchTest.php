<?php

namespace Tests\Feature;

use App\Models\Admin;
use App\Models\Category;
use App\Models\Project;
use App\Models\Registration;
use App\Models\Technology;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class GlobalSearchTest extends TestCase
{
    use RefreshDatabase;

    private function createUser(string $role = 'buyer'): Registration
    {
        return Registration::create([
            'name' => ucfirst($role) . ' ' . uniqid(),
            'email' => $role . '_' . uniqid() . '@test.com',
            'phone' => '98' . rand(10000000, 99999999),
            'password' => Hash::make('password123'),
            'role' => $role,
        ]);
    }

    private function createAdmin(): Admin
    {
        return Admin::create([
            'name' => 'Admin User',
            'email' => 'admin_' . uniqid() . '@test.com',
            'password' => Hash::make('password123'),
        ]);
    }

    private function createProject(Registration $dev, string $title, string $status = 'approved', ?Category $category = null): Project
    {
        $category ??= Category::first() ?? Category::create([
            'name' => 'Web Development',
            'slug' => 'web-development',
        ]);

        return Project::create([
            'developer_id' => $dev->id,
            'category_id' => $category->id,
            'title' => $title,
            'slug' => strtolower(str_replace(' ', '-', $title)) . '-' . uniqid(),
            'description' => 'Full stack marketplace project description.',
            'price' => 1999,
            'currency' => 'INR',
            'status' => $status,
        ]);
    }

    public function test_guest_searches_approved_projects(): void
    {
        $dev = $this->createUser('developer');
        $this->createProject($dev, 'Laravel SaaS Starter', 'approved');

        $res = $this->getJson(route('api.global-search', ['q' => 'Laravel']));

        $res->assertOk()
            ->assertJsonCount(1, 'projects')
            ->assertJsonPath('projects.0.title', 'Laravel SaaS Starter');
    }

    public function test_pending_and_rejected_projects_never_appear_publicly(): void
    {
        $dev = $this->createUser('developer');
        $this->createProject($dev, 'Secret Pending App', 'pending');
        $this->createProject($dev, 'Secret Rejected App', 'rejected');
        $this->createProject($dev, 'Visible Approved App', 'approved');

        $res = $this->getJson(route('api.global-search', ['q' => 'App']));

        $res->assertOk()
            ->assertJsonCount(1, 'projects')
            ->assertJsonPath('projects.0.title', 'Visible Approved App');
    }

    public function test_category_and_technology_searches_work(): void
    {
        Category::create(['name' => 'Mobile Commerce', 'slug' => 'mobile-commerce']);
        Technology::create(['name' => 'Flutter', 'slug' => 'flutter']);

        $catRes = $this->getJson(route('api.global-search', ['q' => 'Mobile']));
        $catRes->assertOk()->assertJsonPath('categories.0.name', 'Mobile Commerce');

        $techRes = $this->getJson(route('api.global-search', ['q' => 'Flut']));
        $techRes->assertOk()->assertJsonPath('technologies.0.name', 'Flutter');
    }

    public function test_partial_and_case_insensitive_matching_works(): void
    {
        $dev = $this->createUser('developer');
        $this->createProject($dev, 'Electro Ecommerce', 'approved');

        $res = $this->getJson(route('api.global-search', ['q' => 'eLeCtR']));

        $res->assertOk()
            ->assertJsonCount(1, 'projects')
            ->assertJsonPath('projects.0.title', 'Electro Ecommerce');
    }

    public function test_developer_only_navigation_is_not_exposed_to_guests_or_buyers(): void
    {
        $guestRes = $this->getJson(route('api.global-search', ['q' => 'Earnings']));
        $guestRes->assertOk()->assertJsonCount(0, 'navigation')->assertJsonCount(0, 'actions');

        $buyer = $this->createUser('buyer');
        $buyerRes = $this->actingAs($buyer, 'test')
            ->getJson(route('api.global-search', ['q' => 'Earnings']));
        $buyerRes->assertOk()->assertJsonCount(0, 'navigation')->assertJsonCount(0, 'actions');

        $dev = $this->createUser('developer');
        $devRes = $this->actingAs($dev, 'test')
            ->getJson(route('api.global-search', ['q' => 'Earnings']));
        $devRes->assertOk()->assertJsonCount(1, 'navigation');
    }

    public function test_admin_only_navigation_is_protected(): void
    {
        $buyer = $this->createUser('buyer');
        $buyerRes = $this->actingAs($buyer, 'test')
            ->getJson(route('api.global-search', ['q' => 'Admin']));
        $buyerRes->assertOk()->assertJsonCount(0, 'navigation');

        auth()->guard('test')->logout();

        $admin = $this->createAdmin();
        $adminRes = $this->actingAs($admin, 'admin')
            ->getJson(route('api.global-search', ['q' => 'Admin']));
        $adminRes->assertOk()->assertJsonPath('navigation.0.label', 'Admin Dashboard');
    }

    public function test_empty_and_overlong_queries_are_handled_correctly(): void
    {
        $emptyRes = $this->getJson(route('api.global-search', ['q' => '']));
        $emptyRes->assertOk()
            ->assertJsonPath('query', '')
            ->assertJsonCount(0, 'projects');

        $tooLongRes = $this->getJson(route('api.global-search', ['q' => str_repeat('a', 150)]));
        $tooLongRes->assertStatus(422);
    }

    public function test_search_result_limits_are_respected(): void
    {
        $dev = $this->createUser('developer');
        for ($i = 1; $i <= 10; $i++) {
            $this->createProject($dev, "Limit Project $i", 'approved');
        }

        $res = $this->getJson(route('api.global-search', ['q' => 'Limit Project']));
        $res->assertOk();
        $this->assertLessThanOrEqual(6, count($res->json('projects')));
    }

    public function test_repeated_search_requests_return_consistent_results(): void
    {
        $dev = $this->createUser('developer');
        $this->createProject($dev, 'Repeated Query Kit', 'approved');

        for ($i = 0; $i < 3; $i++) {
            $this->getJson(route('api.global-search', ['q' => 'Repeated']))
                ->assertOk()
                ->assertJsonCount(1, 'projects');
        }
    }

    public function test_forged_role_and_guard_parameters_cannot_escalate_access(): void
    {
        $res = $this->getJson(route('api.global-search', [
            'q' => 'Admin',
            'role' => 'admin',
            'guard' => 'admin',
            'user_id' => 1,
        ]));

        $res->assertOk()
            ->assertJsonPath('role', 'guest')
            ->assertJsonCount(0, 'navigation')
            ->assertJsonCount(0, 'quick_actions');

        $dev = $this->createUser('developer');
        $devRes = $this->actingAs($dev, 'test')->getJson(route('api.global-search', [
            'q' => 'Admin',
            'role' => 'admin',
            'guard' => 'admin',
        ]));

        $devRes->assertOk()
            ->assertJsonPath('role', 'developer')
            ->assertJsonCount(0, 'navigation')
            ->assertJsonCount(0, 'quick_actions');
    }

    public function test_buyer_cannot_receive_developer_or_admin_navigation(): void
    {
        $buyer = $this->createUser('buyer');

        $this->actingAs($buyer, 'test')
            ->getJson(route('api.global-search', ['q' => 'Withdrawals']))
            ->assertOk()
            ->assertJsonCount(0, 'navigation')
            ->assertJsonCount(0, 'quick_actions');

        $this->actingAs($buyer, 'test')
            ->getJson(route('api.global-search', ['q' => 'Manage']))
            ->assertOk()
            ->assertJsonCount(0, 'navigation')
            ->assertJsonCount(0, 'quick_actions');
    }

    public function test_developer_cannot_receive_buyer_dashboard_or_admin_management(): void
    {
        $dev = $this->createUser('developer');

        $this->actingAs($dev, 'test')
            ->getJson(route('api.global-search', ['q' => 'Buyer Dashboard']))
            ->assertOk()
            ->assertJsonCount(0, 'navigation');

        $this->actingAs($dev, 'test')
            ->getJson(route('api.global-search', ['q' => 'Manage Orders']))
            ->assertOk()
            ->assertJsonCount(0, 'navigation');
    }

    public function test_old_admin_session_cannot_classify_developer_as_admin(): void
    {
        $admin = $this->createAdmin();
        $dev = $this->createUser('developer');

        $res = $this->actingAs($admin, 'admin')
            ->actingAs($dev, 'test')
            ->getJson(route('api.global-search', ['q' => '']));

        $res->assertOk()
            ->assertJsonPath('role', 'developer');

        $navUrls = collect($res->json('navigation'))->pluck('url')->all();
        $actionUrls = collect($res->json('quick_actions'))->pluck('url')->all();
        $allUrls = array_merge($navUrls, $actionUrls);

        $this->assertNotContains(route('admin.dashboard'), $allUrls);
        $this->assertNotContains(route('admin.orders.index'), $allUrls);
        $this->assertNotContains(route('admin.withdrawals.index'), $allUrls);
        $this->assertNotContains(route('admin.projects.index'), $allUrls);

        $this->assertContains(route('developer.earnings'), $actionUrls);
        $this->assertContains(route('developer.withdrawals.index'), $actionUrls);
        $this->assertContains(route('developer.projects.index'), $actionUrls);
    }
}
