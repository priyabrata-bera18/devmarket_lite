<?php

namespace Tests\Feature;

use App\Models\Admin;
use App\Models\Category;
use App\Models\Project;
use App\Models\Registration;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Auth;
use Tests\TestCase;

class CategorySubcategoryHierarchyTest extends TestCase
{
    use RefreshDatabase;

    protected function createAdmin(): Admin
    {
        return Admin::firstOrCreate(
            ['email' => 'admin_test_hierarchy@devmarket.lite'],
            [
                'name' => 'Hierarchy Admin',
                'password' => bcrypt('AdminPassword123!'),
            ]
        );
    }

    protected function createDeveloper(): Registration
    {
        return Registration::firstOrCreate(
            ['email' => 'dev_test_hierarchy@devmarket.lite'],
            [
                'name' => 'Hierarchy Developer',
                'password' => bcrypt('DevPassword123!'),
                'phone' => '9876543210',
                'role' => 'developer',
                'country' => 'India',
                'currency' => 'INR',
                'status' => 'approved',
            ]
        );
    }

    /** @test */
    public function it_can_create_a_main_category_with_null_parent_id()
    {
        $admin = $this->createAdmin();

        $response = $this->actingAs($admin, 'admin')->post(route('admin.categories.store'), [
            'name' => 'Desktop Software Domain',
            'description' => 'Native applications for desktop systems',
            'parent_id' => null,
        ]);

        $response->assertRedirect(route('admin.categories.index'));

        $category = Category::where('name', 'Desktop Software Domain')->first();
        $this->assertNotNull($category);
        $this->assertNull($category->parent_id);
        $this->assertTrue($category->isParent());
        $this->assertFalse($category->isSubcategory());
    }

    /** @test */
    public function it_can_create_a_subcategory_under_an_approved_main_category()
    {
        $admin = $this->createAdmin();

        $mainCategory = Category::create([
            'name' => 'Main Cloud Systems',
            'slug' => 'main-cloud-systems',
            'status' => 'approved',
            'parent_id' => null,
        ]);

        $response = $this->actingAs($admin, 'admin')->post(route('admin.categories.store'), [
            'name' => 'Serverless Functions',
            'description' => 'AWS Lambda and Cloudflare workers',
            'parent_id' => $mainCategory->id,
        ]);

        $response->assertRedirect(route('admin.categories.index'));

        $subcategory = Category::where('name', 'Serverless Functions')->first();
        $this->assertNotNull($subcategory);
        $this->assertEquals($mainCategory->id, $subcategory->parent_id);
        $this->assertTrue($subcategory->isSubcategory());
        $this->assertFalse($subcategory->isParent());
        $this->assertEquals('Main Cloud Systems', $subcategory->parent->name);
    }

    /** @test */
    public function it_rejects_creating_a_sub_subcategory_enforcing_one_level_depth()
    {
        $admin = $this->createAdmin();

        $main = Category::create([
            'name' => 'Domain Web',
            'slug' => 'domain-web',
            'status' => 'approved',
            'parent_id' => null,
        ]);

        $sub = Category::create([
            'name' => 'Framework Subcat',
            'slug' => 'framework-subcat',
            'status' => 'approved',
            'parent_id' => $main->id,
        ]);

        // Attempt to create a 3rd level subcategory using $sub->id as parent_id
        $response = $this->actingAs($admin, 'admin')->post(route('admin.categories.store'), [
            'name' => 'Nested Sub Sub',
            'description' => 'Invalid third-level nesting',
            'parent_id' => $sub->id,
        ]);

        $response->assertSessionHasErrors('parent_id');
        $this->assertDatabaseMissing('categories', ['name' => 'Nested Sub Sub']);
    }

    /** @test */
    public function it_rejects_self_parenting_on_update()
    {
        $admin = $this->createAdmin();

        $cat = Category::create([
            'name' => 'Self Parenting Category',
            'slug' => 'self-parenting-category',
            'status' => 'approved',
            'parent_id' => null,
        ]);

        $response = $this->actingAs($admin, 'admin')->put(route('admin.categories.update', $cat->id), [
            'name' => 'Self Parenting Category',
            'slug' => 'self-parenting-category',
            'parent_id' => $cat->id,
        ]);

        $response->assertSessionHasErrors('parent_id');
        $this->assertNull($cat->fresh()->parent_id);
    }

    /** @test */
    public function it_prevents_converting_a_parent_category_with_children_into_a_subcategory()
    {
        $admin = $this->createAdmin();

        $main1 = Category::create([
            'name' => 'Parent Alpha',
            'slug' => 'parent-alpha',
            'status' => 'approved',
            'parent_id' => null,
        ]);

        $child = Category::create([
            'name' => 'Child Beta',
            'slug' => 'child-beta',
            'status' => 'approved',
            'parent_id' => $main1->id,
        ]);

        $main2 = Category::create([
            'name' => 'Parent Gamma',
            'slug' => 'parent-gamma',
            'status' => 'approved',
            'parent_id' => null,
        ]);

        // Try to turn main1 into a subcategory under main2
        $response = $this->actingAs($admin, 'admin')->put(route('admin.categories.update', $main1->id), [
            'name' => 'Parent Alpha',
            'slug' => 'parent-alpha',
            'parent_id' => $main2->id,
        ]);

        $response->assertSessionHasErrors('parent_id');
        $this->assertNull($main1->fresh()->parent_id);
    }

    /** @test */
    public function it_prevents_admin_from_deleting_a_category_that_has_active_child_subcategories()
    {
        $admin = $this->createAdmin();

        $parent = Category::create([
            'name' => 'Indestructible Parent',
            'slug' => 'indestructible-parent',
            'status' => 'approved',
            'parent_id' => null,
        ]);

        $child = Category::create([
            'name' => 'Active Child',
            'slug' => 'active-child',
            'status' => 'approved',
            'parent_id' => $parent->id,
        ]);

        $response = $this->actingAs($admin, 'admin')->delete(route('admin.categories.destroy', $parent->id));

        $response->assertSessionHas('error');
        $this->assertDatabaseHas('categories', ['id' => $parent->id]);
    }

    /** @test */
    public function it_returns_subcategories_via_api_endpoint()
    {
        $main = Category::create([
            'name' => 'API Domain',
            'slug' => 'api-domain',
            'status' => 'approved',
            'parent_id' => null,
        ]);

        $sub1 = Category::create([
            'name' => 'API Child 1',
            'slug' => 'api-child-1',
            'status' => 'approved',
            'parent_id' => $main->id,
        ]);

        $sub2 = Category::create([
            'name' => 'API Child 2',
            'slug' => 'api-child-2',
            'status' => 'approved',
            'parent_id' => $main->id,
        ]);

        // Inactive child should not be returned
        $subInactive = Category::create([
            'name' => 'API Child Inactive',
            'slug' => 'api-child-inactive',
            'status' => 'inactive',
            'parent_id' => $main->id,
        ]);

        $response = $this->getJson(route('categories.subcategories', $main->id));

        $response->assertOk();
        $response->assertJsonStructure([
            'success',
            'parent' => ['id', 'name', 'slug'],
            'subcategories' => [['id', 'name', 'slug']],
        ]);

        $data = $response->json();
        $this->assertCount(2, $data['subcategories']);
        $names = array_column($data['subcategories'], 'name');
        $this->assertContains('API Child 1', $names);
        $this->assertContains('API Child 2', $names);
        $this->assertNotContains('API Child Inactive', $names);
    }

    /** @test */
    public function developer_can_suggest_a_subcategory_under_an_approved_main_category()
    {
        $dev = $this->createDeveloper();

        $main = Category::create([
            'name' => 'Developer Hub Domain',
            'slug' => 'developer-hub-domain',
            'status' => 'approved',
            'parent_id' => null,
        ]);

        $response = $this->actingAs($dev, 'test')
            ->from(route('developer.categories.suggest'))
            ->post(route('developer.categories.suggest.store'), [
                'name' => 'Suggested Subcategory',
                'parent_id' => $main->id,
            ]);

        $response->assertRedirect(route('developer.categories.suggest'));

        $suggested = Category::where('name', 'Suggested Subcategory')->first();
        $this->assertNotNull($suggested);
        $this->assertEquals('pending', $suggested->status);
        $this->assertEquals($main->id, $suggested->parent_id);
    }

    /** @test */
    public function developer_project_creation_validates_category_belongs_to_selected_main_category()
    {
        $dev = $this->createDeveloper();

        $mainWeb = Category::create([
            'name' => 'Web Domain',
            'slug' => 'web-domain',
            'status' => 'approved',
            'parent_id' => null,
        ]);

        $subWeb = Category::create([
            'name' => 'Web Sub',
            'slug' => 'web-sub',
            'status' => 'approved',
            'parent_id' => $mainWeb->id,
        ]);

        $mainMobile = Category::create([
            'name' => 'Mobile Domain',
            'slug' => 'mobile-domain',
            'status' => 'approved',
            'parent_id' => null,
        ]);

        $subMobile = Category::create([
            'name' => 'Mobile Sub',
            'slug' => 'mobile-sub',
            'status' => 'approved',
            'parent_id' => $mainMobile->id,
        ]);

        // Attempt to create a project with mainWeb but passing subMobile (mismatched)
        $response = $this->actingAs($dev, 'test')->post(route('projects.store'), [
            'title' => 'Mismatched Category Project',
            'main_category_id' => $mainWeb->id,
            'category_id' => $subMobile->id,
            'description' => 'Test description with sufficient length',
            'price' => 49.99,
            'currency' => 'USD',
        ]);

        $response->assertSessionHasErrors('category_id');
        $this->assertDatabaseMissing('projects', ['title' => 'Mismatched Category Project']);
    }

    /** @test */
    public function marketplace_filtering_by_main_category_includes_projects_in_its_child_subcategories()
    {
        $dev = $this->createDeveloper();

        $main = Category::create([
            'name' => 'Marketplace Domain',
            'slug' => 'marketplace-domain',
            'status' => 'approved',
            'parent_id' => null,
        ]);

        $sub = Category::create([
            'name' => 'Marketplace Subcat',
            'slug' => 'marketplace-subcat',
            'status' => 'approved',
            'parent_id' => $main->id,
        ]);

        $project = Project::create([
            'developer_id' => $dev->id,
            'category_id' => $sub->id,
            'title' => 'Special Child Project',
            'slug' => 'special-child-project',
            'description' => 'Marketplace test project description',
            'price' => 99,
            'currency' => 'USD',
            'status' => 'approved',
        ]);

        // Query catalog by main category slug
        $response = $this->get(route('projects.index', ['category' => 'marketplace-domain']));

        $response->assertOk();
        $response->assertSee('Special Child Project');

        // Query catalog by subcategory slug
        $responseSub = $this->get(route('projects.index', ['subcategory' => 'marketplace-subcat']));
        $responseSub->assertOk();
        $responseSub->assertSee('Special Child Project');
    }

    /** @test */
    public function developer_can_view_project_create_page_with_main_categories()
    {
        $dev = $this->createDeveloper();

        $main = Category::create([
            'name' => 'Web App Domain',
            'slug' => 'web-app-domain',
            'status' => 'approved',
            'parent_id' => null,
        ]);

        $response = $this->actingAs($dev, 'test')->get(route('projects.create'));

        $response->assertOk();
        $response->assertViewHas('mainCategories');
        $response->assertSee('Web App Domain');
    }

    /** @test */
    public function developer_can_view_project_edit_page_with_main_categories()
    {
        $dev = $this->createDeveloper();

        $main = Category::create([
            'name' => 'Mobile App Domain',
            'slug' => 'mobile-app-domain',
            'status' => 'approved',
            'parent_id' => null,
        ]);

        $sub = Category::create([
            'name' => 'iOS Application',
            'slug' => 'ios-application',
            'status' => 'approved',
            'parent_id' => $main->id,
        ]);

        $project = Project::create([
            'developer_id' => $dev->id,
            'category_id' => $sub->id,
            'title' => 'Project for Edit Test',
            'slug' => 'project-for-edit-test',
            'description' => 'Test description',
            'price' => 19.99,
            'currency' => 'USD',
            'status' => 'pending',
        ]);

        $response = $this->actingAs($dev, 'test')->get(route('projects.edit', $project->id));

        $response->assertOk();
        $response->assertViewHas('mainCategories');
        $response->assertSee('Mobile App Domain');
        $response->assertSee('iOS Application');
    }

    /** @test */
    public function public_category_catalog_page_renders_cleanly_without_undefined_variable_errors()
    {
        $main = Category::create([
            'name' => 'Public Domain Test',
            'slug' => 'public-domain-test',
            'status' => 'approved',
            'parent_id' => null,
        ]);

        $sub = Category::create([
            'name' => 'Public Sub Test',
            'slug' => 'public-sub-test',
            'status' => 'approved',
            'parent_id' => $main->id,
        ]);

        $response = $this->get(route('categories'));

        $response->assertOk();
        $response->assertViewHas('categories');
        $response->assertViewHas('mainCategories');
        $response->assertSee('Public Domain Test');
    }

    /** @test */
    public function developer_projects_index_page_renders_cleanly_with_categories_filter()
    {
        $dev = $this->createDeveloper();

        $main = Category::create([
            'name' => 'Dev Index Domain',
            'slug' => 'dev-index-domain',
            'status' => 'approved',
            'parent_id' => null,
        ]);

        $response = $this->actingAs($dev, 'test')->get(route('developer.projects.index'));

        $response->assertOk();
        $response->assertViewHas('categories');
    }
}
