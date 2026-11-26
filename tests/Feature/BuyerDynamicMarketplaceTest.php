<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\Project;
use App\Models\Registration;
use App\Models\Technology;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class BuyerDynamicMarketplaceTest extends TestCase
{
    use RefreshDatabase;

    protected $developer;
    protected $buyer;
    protected $categoryWeb;
    protected $categoryEcom;
    protected $techLaravel;
    protected $techVue;

    protected function setUp(): void
    {
        parent::setUp();

        // 1. Developer
        $this->developer = Registration::create([
            'name' => 'Alice Developer',
            'email' => 'alice@buyer-test.com',
            'phone' => 9876543201,
            'password' => bcrypt('password123'),
            'role' => 'developer',
            'status' => 1,
            'country_code' => 'IN',
            'currency_code' => 'INR',
        ]);

        // 2. Buyer
        $this->buyer = Registration::create([
            'name' => 'Bob Buyer',
            'email' => 'bob@buyer-test.com',
            'phone' => 9876543202,
            'password' => bcrypt('password123'),
            'role' => 'buyer',
            'status' => 1,
            'country_code' => 'IN',
            'currency_code' => 'INR',
        ]);

        // 3. Category Hierarchy (Main -> Subcategory)
        $this->categoryWeb = Category::create([
            'name' => 'Web Applications',
            'slug' => 'web-applications',
            'description' => 'Web domain category',
            'status' => 'approved',
            'parent_id' => null,
        ]);

        $this->categoryEcom = Category::create([
            'name' => 'E-Commerce Platforms',
            'slug' => 'e-commerce-platforms',
            'description' => 'Online shop subcategory',
            'status' => 'approved',
            'parent_id' => $this->categoryWeb->id,
        ]);

        // 4. Technologies
        $this->techLaravel = Technology::create([
            'name' => 'Laravel Framework',
            'slug' => 'laravel-framework',
            'category' => 'Backend',
            'is_active' => true,
        ]);

        $this->techVue = Technology::create([
            'name' => 'Vue.js',
            'slug' => 'vue-js',
            'category' => 'Frontend',
            'is_active' => true,
        ]);
    }

    /** Test 1: Homepage only displays approved projects and loads dynamic data */
    public function test_1_homepage_displays_dynamic_approved_projects_and_hides_pending(): void
    {
        $approved = Project::create([
            'developer_id' => $this->developer->id,
            'category_id' => $this->categoryEcom->id,
            'title' => 'LuxeCommerce Storefront',
            'slug' => 'luxecommerce-storefront',
            'price' => 2999.00,
            'currency' => 'INR',
            'status' => 'approved',
        ]);

        $pending = Project::create([
            'developer_id' => $this->developer->id,
            'category_id' => $this->categoryEcom->id,
            'title' => 'Unapproved Secret Project',
            'slug' => 'unapproved-secret-project',
            'price' => 1500.00,
            'currency' => 'INR',
            'status' => 'pending',
        ]);

        $response = $this->get(route('home.index'));

        $response->assertStatus(200);
        $response->assertViewIs('home.index');
        $response->assertSee('LuxeCommerce Storefront');
        $response->assertDontSee('Unapproved Secret Project');
        $response->assertSee('1 Projects'); // Total approved projects stat
    }

    /** Test 2: Marketplace catalog searches by project title */
    public function test_2_marketplace_searches_by_title(): void
    {
        $p1 = Project::create([
            'developer_id' => $this->developer->id,
            'category_id' => $this->categoryEcom->id,
            'title' => 'SaaS CRM Manager',
            'slug' => 'saas-crm-manager',
            'price' => 1999.00,
            'status' => 'approved',
        ]);

        $p2 = Project::create([
            'developer_id' => $this->developer->id,
            'category_id' => $this->categoryEcom->id,
            'title' => 'Hospital Billing System',
            'slug' => 'hospital-billing-system',
            'price' => 3999.00,
            'status' => 'approved',
        ]);

        $response = $this->get(route('projects.index', ['search' => 'Hospital']));

        $response->assertStatus(200);
        $response->assertSee('Hospital Billing System');
        $response->assertDontSee('SaaS CRM Manager');
    }

    /** Test 3: Marketplace filters by technology relationally */
    public function test_3_marketplace_filters_by_technology_relational(): void
    {
        $projWithTech = Project::create([
            'developer_id' => $this->developer->id,
            'category_id' => $this->categoryEcom->id,
            'title' => 'Laravel Enterprise Suite',
            'slug' => 'laravel-enterprise-suite',
            'price' => 4500.00,
            'status' => 'approved',
        ]);
        $projWithTech->technologies()->attach($this->techLaravel->id);

        $projWithoutTech = Project::create([
            'developer_id' => $this->developer->id,
            'category_id' => $this->categoryEcom->id,
            'title' => 'Vanilla Static Site',
            'slug' => 'vanilla-static-site',
            'price' => 500.00,
            'status' => 'approved',
        ]);

        $response = $this->get(route('projects.index', ['technology' => $this->techLaravel->slug]));

        $response->assertStatus(200);
        $response->assertSee('Laravel Enterprise Suite');
        $response->assertDontSee('Vanilla Static Site');
    }

    /** Test 4: Main Category details aggregates projects from child subcategories */
    public function test_4_main_category_aggregates_child_subcategory_projects(): void
    {
        $childProject = Project::create([
            'developer_id' => $this->developer->id,
            'category_id' => $this->categoryEcom->id, // Subcategory of categoryWeb
            'title' => 'Child Subcategory Project',
            'slug' => 'child-subcategory-project',
            'price' => 1200.00,
            'status' => 'approved',
        ]);

        // Visit Main Category Page
        $response = $this->get(route('categories.show', $this->categoryWeb->slug));

        $response->assertStatus(200);
        $response->assertSee('Child Subcategory Project');
    }

    /** Test 5: Subcategory page shows only matching projects */
    public function test_5_subcategory_page_shows_only_matching_projects(): void
    {
        $subProject = Project::create([
            'developer_id' => $this->developer->id,
            'category_id' => $this->categoryEcom->id,
            'title' => 'Ecom Only Project',
            'slug' => 'ecom-only-project',
            'price' => 2000.00,
            'status' => 'approved',
        ]);

        $otherCat = Category::create([
            'name' => 'Mobile Apps',
            'slug' => 'mobile-apps',
            'status' => 'approved',
        ]);

        $otherProject = Project::create([
            'developer_id' => $this->developer->id,
            'category_id' => $otherCat->id,
            'title' => 'Mobile Only Project',
            'slug' => 'mobile-only-project',
            'price' => 2000.00,
            'status' => 'approved',
        ]);

        $response = $this->get(route('categories.show', $this->categoryEcom->slug));

        $response->assertStatus(200);
        $response->assertSee('Ecom Only Project');
        $response->assertDontSee('Mobile Only Project');
    }

    /** Test 6: Project details page loads developer, confirmed tech stack and related projects */
    public function test_6_project_details_displays_developer_and_related_projects(): void
    {
        $mainProject = Project::create([
            'developer_id' => $this->developer->id,
            'category_id' => $this->categoryEcom->id,
            'title' => 'Flagship Marketplace Solution',
            'slug' => 'flagship-marketplace-solution',
            'description' => 'A comprehensive marketplace codebase.',
            'price' => 5000.00,
            'currency' => 'INR',
            'status' => 'approved',
            'source_zip' => 'projects/zips/flagship.zip',
        ]);
        $mainProject->technologies()->attach([$this->techLaravel->id, $this->techVue->id]);

        $relatedProject = Project::create([
            'developer_id' => $this->developer->id,
            'category_id' => $this->categoryEcom->id,
            'title' => 'Related Mini Solution',
            'slug' => 'related-mini-solution',
            'price' => 1500.00,
            'status' => 'approved',
        ]);

        $response = $this->get(route('project.show', $mainProject->slug));

        $response->assertStatus(200);
        $response->assertSee('Flagship Marketplace Solution');
        $response->assertSee('Alice Developer');
        $response->assertSee('Laravel Framework');
        $response->assertSee('Vue.js');
        $response->assertSee('Related Mini Solution');
        // Ensure private ZIP path is not leaked in the HTML response
        $response->assertDontSee('projects/zips/flagship.zip');
    }

    /** Test 7: Unapproved project cannot be accessed on public project details page */
    public function test_7_pending_project_cannot_be_viewed_publicly(): void
    {
        $pending = Project::create([
            'developer_id' => $this->developer->id,
            'category_id' => $this->categoryEcom->id,
            'title' => 'Secret Project Draft',
            'slug' => 'secret-project-draft',
            'price' => 50.00,
            'status' => 'pending',
        ]);

        $response = $this->get(route('project.show', $pending->slug));

        $response->assertStatus(404);
    }
}

