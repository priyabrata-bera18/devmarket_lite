<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\Project;
use App\Models\Registration;
use App\Models\Wishlist;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class WishlistTest extends TestCase
{
    use RefreshDatabase;

    protected Registration $buyer1;
    protected Registration $buyer2;
    protected Registration $developer;
    protected Category $category;
    protected Project $approvedProject;
    protected Project $pendingProject;

    protected function setUp(): void
    {
        parent::setUp();

        $this->buyer1 = Registration::create([
            'name' => 'Buyer One',
            'email' => 'b1_' . uniqid() . '@example.com',
            'phone' => '1111111111',
            'password' => Hash::make('password'),
            'role' => 'buyer',
            'status' => 'active',
        ]);

        $this->buyer2 = Registration::create([
            'name' => 'Buyer Two',
            'email' => 'b2_' . uniqid() . '@example.com',
            'phone' => '2222222222',
            'password' => Hash::make('password'),
            'role' => 'buyer',
            'status' => 'active',
        ]);

        $this->developer = Registration::create([
            'name' => 'Dev One',
            'email' => 'd1_' . uniqid() . '@example.com',
            'phone' => '3333333333',
            'password' => Hash::make('password'),
            'role' => 'developer',
            'status' => 'active',
        ]);

        $this->category = Category::create([
            'name' => 'Web Apps',
            'slug' => 'web-apps',
            'status' => 'approved',
        ]);

        $this->approvedProject = Project::create([
            'developer_id' => $this->developer->id,
            'category_id' => $this->category->id,
            'title' => 'Approved SaaS Kit',
            'slug' => 'approved-saas-kit',
            'description' => 'A great SaaS kit.',
            'price' => 49.00,
            'currency' => 'USD',
            'status' => 'approved',
        ]);

        $this->pendingProject = Project::create([
            'developer_id' => $this->developer->id,
            'category_id' => $this->category->id,
            'title' => 'Pending App',
            'slug' => 'pending-app',
            'description' => 'Pending review.',
            'price' => 29.00,
            'currency' => 'USD',
            'status' => 'pending',
        ]);
    }

    public function test_buyer_can_add_and_remove_project_via_ajax_without_duplicates(): void
    {
        // Add
        $res1 = $this->actingAs($this->buyer1, 'test')
            ->postJson(route('buyer.wishlist.store', $this->approvedProject->id));

        $res1->assertOk()
            ->assertJson([
                'success' => true,
                'is_wishlisted' => true,
                'wishlist_count' => 1,
            ]);

        // Duplicate add should not create a second row
        $res2 = $this->actingAs($this->buyer1, 'test')
            ->postJson(route('buyer.wishlist.store', $this->approvedProject->id));

        $res2->assertOk()
            ->assertJson([
                'success' => true,
                'is_wishlisted' => true,
                'wishlist_count' => 1,
            ]);

        $this->assertEquals(1, Wishlist::where('buyer_id', $this->buyer1->id)->count());

        // Remove
        $res3 = $this->actingAs($this->buyer1, 'test')
            ->deleteJson(route('buyer.wishlist.destroy', $this->approvedProject->id));

        $res3->assertOk()
            ->assertJson([
                'success' => true,
                'is_wishlisted' => false,
                'wishlist_count' => 0,
            ]);

        $this->assertEquals(0, Wishlist::where('buyer_id', $this->buyer1->id)->count());
    }

    public function test_guest_and_developer_cannot_manage_wishlists(): void
    {
        $this->postJson(route('buyer.wishlist.store', $this->approvedProject->id))
            ->assertStatus(302); // Redirects to login

        $this->actingAs($this->developer, 'test')
            ->postJson(route('buyer.wishlist.store', $this->approvedProject->id))
            ->assertStatus(403);

        $this->actingAs($this->developer, 'test')
            ->get(route('buyer.wishlist.index'))
            ->assertStatus(403);
    }

    public function test_invalid_or_unapproved_project_is_rejected(): void
    {
        $this->actingAs($this->buyer1, 'test')
            ->postJson(route('buyer.wishlist.store', 999999))
            ->assertStatus(404);

        $this->actingAs($this->buyer1, 'test')
            ->postJson(route('buyer.wishlist.store', $this->pendingProject->id))
            ->assertStatus(404);
    }

    public function test_multiple_buyers_have_isolated_wishlists(): void
    {
        $this->actingAs($this->buyer1, 'test')
            ->postJson(route('buyer.wishlist.store', $this->approvedProject->id))
            ->assertOk();

        $this->actingAs($this->buyer2, 'test')
            ->getJson(route('buyer.wishlist.count'))
            ->assertOk()
            ->assertJson(['wishlist_count' => 0]);

        $this->actingAs($this->buyer1, 'test')
            ->get(route('buyer.wishlist.index'))
            ->assertOk()
            ->assertSee('Approved SaaS Kit');

        $this->actingAs($this->buyer2, 'test')
            ->get(route('buyer.wishlist.index'))
            ->assertOk()
            ->assertDontSee('Approved SaaS Kit')
            ->assertSee('Your Wishlist is Empty');
    }

    public function test_status_and_deleted_project_handling(): void
    {
        $this->actingAs($this->buyer1, 'test')
            ->postJson(route('buyer.wishlist.store', $this->approvedProject->id))
            ->assertOk();

        $this->actingAs($this->buyer1, 'test')
            ->getJson(route('buyer.wishlist.status', $this->approvedProject->id))
            ->assertOk()
            ->assertJson(['is_wishlisted' => true, 'wishlist_count' => 1]);

        $this->approvedProject->delete();

        $this->actingAs($this->buyer1, 'test')
            ->getJson(route('buyer.wishlist.count'))
            ->assertOk()
            ->assertJson(['wishlist_count' => 0]);
    }
}
