<?php

namespace Tests\Feature;

use App\Models\Admin;
use App\Models\Category;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Project;
use App\Models\ProjectReview;
use App\Models\Registration;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ProjectReviewTest extends TestCase
{
    use RefreshDatabase;

    protected Admin $admin;
    protected Registration $developer;
    protected Registration $buyer;
    protected Registration $otherBuyer;
    protected Project $project;

    protected function setUp(): void
    {
        parent::setUp();

        $this->admin = Admin::create([
            'name' => 'Admin',
            'email' => 'admin@rev-test.com',
            'password' => bcrypt('admin123'),
        ]);

        $this->developer = Registration::create([
            'name' => 'Dev User',
            'email' => 'dev@rev-test.com',
            'phone' => 9800000401,
            'password' => bcrypt('secret123'),
            'role' => 'developer',
            'status' => 1,
            'country_code' => 'IN',
            'currency_code' => 'INR',
        ]);

        $this->buyer = Registration::create([
            'name' => 'Buyer One',
            'email' => 'buyer1@rev-test.com',
            'phone' => 9800000402,
            'password' => bcrypt('secret123'),
            'role' => 'buyer',
            'status' => 1,
            'country_code' => 'IN',
            'currency_code' => 'INR',
        ]);

        $this->otherBuyer = Registration::create([
            'name' => 'Buyer Two',
            'email' => 'buyer2@rev-test.com',
            'phone' => 9800000403,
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
            'title' => 'Reviewable SaaS App',
            'slug' => 'reviewable-saas-app',
            'price' => 1999.00,
            'currency' => 'INR',
            'status' => 'approved',
        ]);
    }

    protected function createOrder(Registration $buyer, string $status): Order
    {
        $order = Order::create([
            'order_number' => 'DM-REV-' . uniqid(),
            'buyer_id' => $buyer->id,
            'subtotal_amount' => 1999.00,
            'currency' => 'INR',
            'status' => $status,
            'paid_at' => $status === Order::STATUS_PAID ? now() : null,
        ]);

        OrderItem::create([
            'order_id' => $order->id,
            'project_id' => $this->project->id,
            'developer_id' => $this->developer->id,
            'project_title_snapshot' => $this->project->title,
            'unit_price' => 1999.00,
            'currency' => 'INR',
        ]);

        return $order;
    }

    public function test_guest_and_unpaid_buyers_cannot_submit_review(): void
    {
        $this->post(route('reviews.store', $this->project->id), ['rating' => 5])
            ->assertRedirect(route('login'));

        // Buyer without any order
        $this->actingAs($this->buyer, 'test')
            ->post(route('reviews.store', $this->project->id), ['rating' => 5])
            ->assertStatus(403);

        // Pending order
        $this->createOrder($this->buyer, Order::STATUS_PENDING);
        $this->actingAs($this->buyer, 'test')
            ->post(route('reviews.store', $this->project->id), ['rating' => 5])
            ->assertStatus(403);

        // Failed order
        $this->createOrder($this->otherBuyer, Order::STATUS_FAILED);
        $this->actingAs($this->otherBuyer, 'test')
            ->post(route('reviews.store', $this->project->id), ['rating' => 5])
            ->assertStatus(403);
    }

    public function test_developer_cannot_review_own_project(): void
    {
        $this->actingAs($this->developer, 'test')
            ->post(route('reviews.store', $this->project->id), ['rating' => 5])
            ->assertStatus(403);
    }

    public function test_paid_buyer_can_review_and_duplicate_or_invalid_reviews_are_blocked(): void
    {
        $this->createOrder($this->buyer, Order::STATUS_PAID);

        // Invalid ratings
        $this->actingAs($this->buyer, 'test')
            ->post(route('reviews.store', $this->project->id), ['rating' => 0])
            ->assertSessionHasErrors('rating');

        $this->actingAs($this->buyer, 'test')
            ->post(route('reviews.store', $this->project->id), ['rating' => 6])
            ->assertSessionHasErrors('rating');

        // Valid review
        $this->actingAs($this->buyer, 'test')
            ->post(route('reviews.store', $this->project->id), [
                'rating' => 5,
                'comment' => 'Clean architecture and great docs!',
            ])
            ->assertRedirect();

        $this->assertDatabaseHas('project_reviews', [
            'project_id' => $this->project->id,
            'buyer_id' => $this->buyer->id,
            'rating' => 5,
        ]);

        // Duplicate review blocked
        $this->actingAs($this->buyer, 'test')
            ->post(route('reviews.store', $this->project->id), ['rating' => 4])
            ->assertSessionHas('error');
        $this->assertSame(1, ProjectReview::count());

        // Appears on project details page with real average
        $res = $this->get(route('project.show', $this->project->slug));
        $res->assertStatus(200);
        $res->assertSee('5.0');
        $res->assertSee('Clean architecture and great docs!');
        $res->assertSee('Buyer One');
    }

    public function test_buyer_cannot_edit_another_buyers_review(): void
    {
        $order = $this->createOrder($this->buyer, Order::STATUS_PAID);
        $review = ProjectReview::create([
            'project_id' => $this->project->id,
            'buyer_id' => $this->buyer->id,
            'order_id' => $order->id,
            'rating' => 5,
            'comment' => 'Original comment',
        ]);

        $this->actingAs($this->otherBuyer, 'test')
            ->put(route('reviews.update', $review->id), ['rating' => 1, 'comment' => 'Hacked'])
            ->assertStatus(403);
    }

    public function test_admin_review_moderation_authorization_and_hide_toggle(): void
    {
        $order = $this->createOrder($this->buyer, Order::STATUS_PAID);
        $review = ProjectReview::create([
            'project_id' => $this->project->id,
            'buyer_id' => $this->buyer->id,
            'order_id' => $order->id,
            'rating' => 4,
            'comment' => 'Moderated comment',
        ]);

        $this->actingAs($this->buyer, 'test')
            ->get(route('admin.reviews.index'))
            ->assertRedirect(route('admin.login'));

        $this->actingAs($this->admin, 'admin')
            ->get(route('admin.reviews.index'))
            ->assertStatus(200)
            ->assertSee('Moderated comment');

        $this->actingAs($this->admin, 'admin')
            ->patch(route('admin.reviews.toggle', $review->id))
            ->assertRedirect();

        $this->assertTrue($review->fresh()->is_hidden);
        $this->app['auth']->guard('test')->logout();
        $this->get(route('project.show', $this->project->slug))
            ->assertDontSee('Moderated comment');
    }
}
