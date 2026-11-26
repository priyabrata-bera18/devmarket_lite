<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Payment;
use App\Models\Project;
use App\Models\ProjectDownload;
use App\Models\Registration;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Storage;
use Mockery;
use Tests\TestCase;

class BuyerDownloadAndOrdersTest extends TestCase
{
    use RefreshDatabase;

    protected Registration $developer;
    protected Registration $buyer;
    protected Registration $otherBuyer;
    protected Project $localProject;
    protected Project $b2Project;
    protected Project $otherProject;

    protected function setUp(): void
    {
        parent::setUp();

        $this->developer = Registration::create([
            'name' => 'Dev Author',
            'email' => 'dev@dl-test.com',
            'phone' => 9800000201,
            'password' => bcrypt('secret123'),
            'role' => 'developer',
            'status' => 1,
            'country_code' => 'IN',
            'currency_code' => 'INR',
        ]);

        $this->buyer = Registration::create([
            'name' => 'Buyer One',
            'email' => 'buyer1@dl-test.com',
            'phone' => 9800000202,
            'password' => bcrypt('secret123'),
            'role' => 'buyer',
            'status' => 1,
            'country_code' => 'IN',
            'currency_code' => 'INR',
        ]);

        $this->otherBuyer = Registration::create([
            'name' => 'Buyer Two',
            'email' => 'buyer2@dl-test.com',
            'phone' => 9800000203,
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

        $this->localProject = Project::create([
            'developer_id' => $this->developer->id,
            'category_id' => $category->id,
            'title' => 'Local Zip App',
            'slug' => 'local-zip-app',
            'price' => 1999.00,
            'currency' => 'INR',
            'status' => 'approved',
            'source_zip' => 'projects/zips/local-app.zip',
            'source_zip_disk' => 'local',
        ]);

        $this->b2Project = Project::create([
            'developer_id' => $this->developer->id,
            'category_id' => $category->id,
            'title' => 'B2 Cloud Zip App',
            'slug' => 'b2-cloud-zip-app',
            'price' => 2999.00,
            'currency' => 'INR',
            'status' => 'approved',
            'source_zip' => 'projects/zips/b2-app.zip',
            'source_zip_disk' => 'b2',
        ]);

        $this->otherProject = Project::create([
            'developer_id' => $this->developer->id,
            'category_id' => $category->id,
            'title' => 'Unpurchased App',
            'slug' => 'unpurchased-app',
            'price' => 999.00,
            'currency' => 'INR',
            'status' => 'approved',
            'source_zip' => 'projects/zips/other.zip',
            'source_zip_disk' => 'local',
        ]);
    }

    protected function createOrderFor(Registration $buyer, Project $project, string $status): Order
    {
        $order = Order::create([
            'order_number' => 'DM-' . uniqid(),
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

    public function test_guest_cannot_download_or_view_orders(): void
    {
        $order = $this->createOrderFor($this->buyer, $this->localProject, Order::STATUS_PAID);

        $this->get(route('orders.index'))->assertRedirect(route('login'));
        $this->get(route('orders.download', [$order->order_number, $this->localProject->id]))
            ->assertRedirect(route('login'));
    }

    public function test_buyer_cannot_download_another_buyers_order_or_unrelated_project(): void
    {
        $order = $this->createOrderFor($this->buyer, $this->localProject, Order::STATUS_PAID);

        // Another buyer
        $this->actingAs($this->otherBuyer, 'test')
            ->get(route('orders.download', [$order->order_number, $this->localProject->id]))
            ->assertStatus(403);

        // Developer cannot bypass buyer entitlement
        $this->actingAs($this->developer, 'test')
            ->get(route('orders.download', [$order->order_number, $this->localProject->id]))
            ->assertStatus(403);

        // Unrelated project on same order
        $this->actingAs($this->buyer, 'test')
            ->get(route('orders.download', [$order->order_number, $this->otherProject->id]))
            ->assertStatus(403);
    }

    public function test_pending_and_failed_orders_cannot_download(): void
    {
        $pending = $this->createOrderFor($this->buyer, $this->localProject, Order::STATUS_PENDING);
        $failed = $this->createOrderFor($this->buyer, $this->localProject, Order::STATUS_FAILED);

        $this->actingAs($this->buyer, 'test')
            ->get(route('orders.download', [$pending->order_number, $this->localProject->id]))
            ->assertRedirect();

        $this->actingAs($this->buyer, 'test')
            ->get(route('orders.download', [$failed->order_number, $this->localProject->id]))
            ->assertRedirect();

        $this->assertSame(0, ProjectDownload::count());
    }

    public function test_paid_buyer_can_download_from_local_storage_and_repeated_downloads_are_logged(): void
    {
        Storage::fake('local');
        Storage::disk('local')->put($this->localProject->source_zip, 'fake-zip-binary-content');

        $order = $this->createOrderFor($this->buyer, $this->localProject, Order::STATUS_PAID);

        $res1 = $this->actingAs($this->buyer, 'test')
            ->get(route('orders.download', [$order->order_number, $this->localProject->id]));
        $res1->assertStatus(200);

        $res2 = $this->actingAs($this->buyer, 'test')
            ->get(route('orders.download', [$order->order_number, $this->localProject->id]));
        $res2->assertStatus(200);

        $this->assertSame(2, ProjectDownload::where('order_id', $order->id)->count());
    }

    public function test_paid_buyer_can_download_from_b2_using_short_lived_signed_url(): void
    {
        $b2Mock = Mockery::mock();
        $b2Mock->shouldReceive('exists')->once()->with($this->b2Project->source_zip)->andReturn(true);
        $b2Mock->shouldReceive('temporaryUrl')
            ->once()
            ->andReturn('https://b2-signed.example.com/temp-zip?sig=xyz');

        Storage::shouldReceive('disk')->with('b2')->andReturn($b2Mock);

        $order = $this->createOrderFor($this->buyer, $this->b2Project, Order::STATUS_PAID);

        $response = $this->actingAs($this->buyer, 'test')
            ->get(route('orders.download', [$order->order_number, $this->b2Project->id]));

        $response->assertRedirect('https://b2-signed.example.com/temp-zip?sig=xyz');
        $this->assertSame(1, ProjectDownload::where('order_id', $order->id)->count());
    }

    public function test_my_orders_isolates_buyer_orders_and_filters_by_status(): void
    {
        $paidOrder = $this->createOrderFor($this->buyer, $this->localProject, Order::STATUS_PAID);
        $pendingOrder = $this->createOrderFor($this->buyer, $this->b2Project, Order::STATUS_PENDING);
        $otherOrder = $this->createOrderFor($this->otherBuyer, $this->otherProject, Order::STATUS_PAID);

        $allRes = $this->actingAs($this->buyer, 'test')->get(route('orders.index'));
        $allRes->assertStatus(200);
        $allRes->assertSee($paidOrder->order_number);
        $allRes->assertSee($pendingOrder->order_number);
        $allRes->assertDontSee($otherOrder->order_number);
        $allRes->assertSee('Download ZIP');

        $pendingRes = $this->actingAs($this->buyer, 'test')->get(route('orders.index', ['status' => 'pending']));
        $pendingRes->assertStatus(200);
        $pendingRes->assertSee($pendingOrder->order_number);
        $pendingRes->assertDontSee($paidOrder->order_number);
    }
}
