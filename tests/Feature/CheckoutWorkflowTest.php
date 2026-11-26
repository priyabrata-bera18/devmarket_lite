<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Project;
use App\Models\Registration;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class CheckoutWorkflowTest extends TestCase
{
    use RefreshDatabase;

    protected Registration $developer;
    protected Registration $buyer;
    protected Category $category;
    protected Project $approvedProject;

    protected function setUp(): void
    {
        parent::setUp();

        $this->developer = Registration::create([
            'name' => 'Dev Seller',
            'email' => 'dev@checkout-test.com',
            'phone' => 9811111111,
            'password' => bcrypt('secret123'),
            'role' => 'developer',
            'status' => 1,
            'country_code' => 'IN',
            'currency_code' => 'INR',
        ]);

        $this->buyer = Registration::create([
            'name' => 'Buyer User',
            'email' => 'buyer@checkout-test.com',
            'phone' => 9822222222,
            'password' => bcrypt('secret123'),
            'role' => 'buyer',
            'status' => 1,
            'country_code' => 'IN',
            'currency_code' => 'INR',
        ]);

        $this->category = Category::create([
            'name' => 'SaaS Kits',
            'slug' => 'saas-kits',
            'status' => 'approved',
        ]);

        $this->approvedProject = Project::create([
            'developer_id' => $this->developer->id,
            'category_id' => $this->category->id,
            'title' => 'SaaS Billing Starter',
            'slug' => 'saas-billing-starter',
            'price' => 3499.00,
            'currency' => 'INR',
            'status' => 'approved',
            'source_zip' => 'projects/zips/saas.zip',
            'source_zip_disk' => 'b2',
        ]);
    }

    public function test_guest_is_redirected_to_login_on_checkout(): void
    {
        $this->get(route('checkout.show', $this->approvedProject->slug))
            ->assertRedirect(route('login'));

        $this->post(route('checkout.store', $this->approvedProject->slug))
            ->assertRedirect(route('login'));
    }

    public function test_authenticated_buyer_can_view_checkout_page(): void
    {
        $response = $this->actingAs($this->buyer, 'test')
            ->get(route('checkout.show', $this->approvedProject->slug));

        $response->assertStatus(200);
        $response->assertSee('SaaS Billing Starter');
        $response->assertSee('Dev Seller');
        $response->assertSee('3,499');
        $response->assertSee('INR');
        $response->assertSee('Payment processing will be available after Razorpay integration.');
        $response->assertSee('dm-checkout-layout');
    }

    public function test_developer_cannot_purchase_own_project(): void
    {
        $this->actingAs($this->developer, 'test')
            ->get(route('checkout.show', $this->approvedProject->slug))
            ->assertRedirect(route('project.show', $this->approvedProject->slug));

        $this->actingAs($this->developer, 'test')
            ->post(route('checkout.store', $this->approvedProject->slug))
            ->assertRedirect(route('project.show', $this->approvedProject->slug));

        $this->assertSame(0, Order::count());
    }

    public function test_pending_and_rejected_projects_cannot_enter_checkout(): void
    {
        $pending = Project::create([
            'developer_id' => $this->developer->id,
            'category_id' => $this->category->id,
            'title' => 'Pending App',
            'slug' => 'pending-app',
            'price' => 1000.00,
            'currency' => 'INR',
            'status' => 'pending',
        ]);

        $this->actingAs($this->buyer, 'test')
            ->get(route('checkout.show', $pending->slug))
            ->assertStatus(404);

        $this->actingAs($this->buyer, 'test')
            ->post(route('checkout.store', $pending->slug))
            ->assertStatus(404);
    }

    public function test_checkout_creates_pending_order_with_server_side_price_and_snapshot(): void
    {
        // Attempt to tamper with price and currency from client
        $response = $this->actingAs($this->buyer, 'test')
            ->post(route('checkout.store', $this->approvedProject->slug), [
                'price' => 1.00,
                'currency' => 'USD',
            ]);

        $response->assertRedirect(route('checkout.show', $this->approvedProject->slug));

        $order = Order::first();
        $this->assertNotNull($order);
        $this->assertSame($this->buyer->id, $order->buyer_id);
        $this->assertSame(Order::STATUS_PENDING, $order->status);
        $this->assertNull($order->paid_at);
        $this->assertSame('3499.00', $order->subtotal_amount);
        $this->assertSame('INR', $order->currency);

        $item = OrderItem::first();
        $this->assertNotNull($item);
        $this->assertSame($order->id, $item->order_id);
        $this->assertSame($this->approvedProject->id, $item->project_id);
        $this->assertSame('SaaS Billing Starter', $item->project_title_snapshot);
        $this->assertSame('3499.00', $item->unit_price);
        $this->assertSame('INR', $item->currency);
    }

    public function test_duplicate_checkout_submission_reuses_existing_pending_order(): void
    {
        $this->actingAs($this->buyer, 'test')
            ->post(route('checkout.store', $this->approvedProject->slug));

        $this->actingAs($this->buyer, 'test')
            ->post(route('checkout.store', $this->approvedProject->slug));

        $this->assertSame(1, Order::count());
        $this->assertSame(1, OrderItem::count());
    }

    public function test_invalid_project_slug_returns_404(): void
    {
        $this->actingAs($this->buyer, 'test')
            ->get(route('checkout.show', 'non-existent-project-slug'))
            ->assertStatus(404);
    }
}
