<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Payment;
use App\Models\Project;
use App\Models\ProjectDownload;
use App\Models\Registration;
use Illuminate\Database\QueryException;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class CommerceDatabaseArchitectureTest extends TestCase
{
    use RefreshDatabase;

    protected Registration $developer;
    protected Registration $buyer;
    protected Category $category;
    protected Project $project;

    protected function setUp(): void
    {
        parent::setUp();

        $this->developer = Registration::create([
            'name' => 'Dev One',
            'email' => 'dev1@commerce-test.com',
            'phone' => 9800000001,
            'password' => bcrypt('secret123'),
            'role' => 'developer',
            'status' => 1,
            'country_code' => 'IN',
            'currency_code' => 'INR',
        ]);

        $this->buyer = Registration::create([
            'name' => 'Buyer One',
            'email' => 'buyer1@commerce-test.com',
            'phone' => 9800000002,
            'password' => bcrypt('secret123'),
            'role' => 'buyer',
            'status' => 1,
            'country_code' => 'IN',
            'currency_code' => 'INR',
        ]);

        $this->category = Category::create([
            'name' => 'Web Apps',
            'slug' => 'web-apps',
            'status' => 'approved',
        ]);

        $this->project = Project::create([
            'developer_id' => $this->developer->id,
            'category_id' => $this->category->id,
            'title' => 'Commerce Test Project',
            'slug' => 'commerce-test-project',
            'price' => 2499.50,
            'currency' => 'INR',
            'status' => 'approved',
            'source_zip' => 'projects/zips/test.zip',
            'source_zip_disk' => 'b2',
            'source_zip_size_bytes' => 5242880,
        ]);
    }

    public function test_order_relationships_and_snapshots(): void
    {
        $order = Order::create([
            'order_number' => 'DM-20261125-0001',
            'buyer_id' => $this->buyer->id,
            'subtotal_amount' => '2499.50',
            'currency' => 'INR',
            'status' => Order::STATUS_PENDING,
        ]);

        $item = OrderItem::create([
            'order_id' => $order->id,
            'project_id' => $this->project->id,
            'developer_id' => $this->developer->id,
            'project_title_snapshot' => $this->project->title,
            'unit_price' => '2499.50',
            'currency' => 'INR',
        ]);

        $payment = Payment::create([
            'order_id' => $order->id,
            'provider' => 'razorpay',
            'provider_order_id' => 'order_RzpTest001',
            'provider_payment_id' => null,
            'amount' => '2499.50',
            'currency' => 'INR',
            'status' => Payment::STATUS_INITIATED,
        ]);

        $download = ProjectDownload::create([
            'order_id' => $order->id,
            'order_item_id' => $item->id,
            'buyer_id' => $this->buyer->id,
            'project_id' => $this->project->id,
            'ip_address' => '127.0.0.1',
            'downloaded_at' => now(),
        ]);

        $this->assertEquals($this->buyer->id, $order->buyer->id);
        $this->assertCount(1, $order->items);
        $this->assertCount(1, $order->payments);
        $this->assertCount(1, $order->downloads);
        $this->assertEquals($this->project->id, $item->project->id);
        $this->assertEquals($this->developer->id, $item->developer->id);
        $this->assertEquals($order->id, $payment->order->id);
        $this->assertEquals($item->id, $download->orderItem->id);
        $this->assertSame('2499.50', $order->subtotal_amount);
        $this->assertSame('2499.50', $item->unit_price);
        $this->assertSame('INR', $item->currency);
        $this->assertCount(1, $this->buyer->orders);
        $this->assertCount(1, $this->project->orderItems);
    }

    public function test_unique_order_number_is_enforced(): void
    {
        Order::create([
            'order_number' => 'DM-UNIQUE-001',
            'buyer_id' => $this->buyer->id,
            'subtotal_amount' => '100.00',
            'currency' => 'INR',
            'status' => Order::STATUS_PENDING,
        ]);

        $this->expectException(QueryException::class);

        Order::create([
            'order_number' => 'DM-UNIQUE-001',
            'buyer_id' => $this->buyer->id,
            'subtotal_amount' => '100.00',
            'currency' => 'INR',
            'status' => Order::STATUS_PENDING,
        ]);
    }

    public function test_payment_provider_identifiers_allow_null_payment_id_and_reject_duplicates(): void
    {
        $order1 = Order::create([
            'order_number' => 'DM-PAY-001',
            'buyer_id' => $this->buyer->id,
            'subtotal_amount' => '500.00',
            'currency' => 'INR',
            'status' => Order::STATUS_PENDING,
        ]);

        $order2 = Order::create([
            'order_number' => 'DM-PAY-002',
            'buyer_id' => $this->buyer->id,
            'subtotal_amount' => '500.00',
            'currency' => 'INR',
            'status' => Order::STATUS_PENDING,
        ]);

        Payment::create([
            'order_id' => $order1->id,
            'provider' => 'razorpay',
            'provider_order_id' => 'order_RzpA',
            'provider_payment_id' => null,
            'amount' => '500.00',
            'currency' => 'INR',
            'status' => Payment::STATUS_INITIATED,
        ]);

        Payment::create([
            'order_id' => $order2->id,
            'provider' => 'razorpay',
            'provider_order_id' => 'order_RzpB',
            'provider_payment_id' => null,
            'amount' => '500.00',
            'currency' => 'INR',
            'status' => Payment::STATUS_INITIATED,
        ]);

        $this->expectException(QueryException::class);

        Payment::create([
            'order_id' => $order2->id,
            'provider' => 'razorpay',
            'provider_order_id' => 'order_RzpA',
            'provider_payment_id' => null,
            'amount' => '500.00',
            'currency' => 'INR',
            'status' => Payment::STATUS_INITIATED,
        ]);
    }

    public function test_foreign_key_prevents_orphan_order(): void
    {
        $this->expectException(QueryException::class);

        Order::create([
            'order_number' => 'DM-ORPHAN-001',
            'buyer_id' => 999999,
            'subtotal_amount' => '100.00',
            'currency' => 'INR',
            'status' => Order::STATUS_PENDING,
        ]);
    }
}
