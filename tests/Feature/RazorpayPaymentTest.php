<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Payment;
use App\Models\Project;
use App\Models\Registration;
use App\Services\RazorpayPaymentService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Mockery;
use Tests\TestCase;

class RazorpayPaymentTest extends TestCase
{
    use RefreshDatabase;

    protected Registration $developer;
    protected Registration $buyer;
    protected Registration $otherBuyer;
    protected Project $project;
    protected Order $order;

    protected function setUp(): void
    {
        parent::setUp();

        config([
            'services.razorpay.key' => 'rzp_test_public_123',
            'services.razorpay.secret' => 'rzp_test_secret_abc',
            'services.razorpay.webhook_secret' => 'rzp_webhook_secret_xyz',
        ]);

        $this->developer = Registration::create([
            'name' => 'Dev One',
            'email' => 'dev@rzp-test.com',
            'phone' => 9800000101,
            'password' => bcrypt('secret123'),
            'role' => 'developer',
            'status' => 1,
            'country_code' => 'IN',
            'currency_code' => 'INR',
        ]);

        $this->buyer = Registration::create([
            'name' => 'Buyer One',
            'email' => 'buyer@rzp-test.com',
            'phone' => 9800000102,
            'password' => bcrypt('secret123'),
            'role' => 'buyer',
            'status' => 1,
            'country_code' => 'IN',
            'currency_code' => 'INR',
        ]);

        $this->otherBuyer = Registration::create([
            'name' => 'Other Buyer',
            'email' => 'other@rzp-test.com',
            'phone' => 9800000103,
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
            'title' => 'Razorpay Test App',
            'slug' => 'razorpay-test-app',
            'price' => 2499.00,
            'currency' => 'INR',
            'status' => 'approved',
        ]);

        $this->order = Order::create([
            'order_number' => 'DM-20261125-RZP001',
            'buyer_id' => $this->buyer->id,
            'subtotal_amount' => 2499.00,
            'currency' => 'INR',
            'status' => Order::STATUS_PENDING,
        ]);

        OrderItem::create([
            'order_id' => $this->order->id,
            'project_id' => $this->project->id,
            'developer_id' => $this->developer->id,
            'project_title_snapshot' => $this->project->title,
            'unit_price' => 2499.00,
            'currency' => 'INR',
        ]);
    }

    public function test_razorpay_order_initiation_uses_server_amount_and_never_exposes_secrets(): void
    {
        $mock = Mockery::mock(RazorpayPaymentService::class)->makePartial();
        $mock->shouldReceive('createOrder')
            ->once()
            ->andReturn([
                'id' => 'order_RzpMock001',
                'amount' => 249900,
                'currency' => 'INR',
            ]);
        $this->app->instance(RazorpayPaymentService::class, $mock);

        $response = $this->actingAs($this->buyer, 'test')
            ->postJson(route('payments.razorpay.initiate', $this->order->order_number));

        $response->assertStatus(200)
            ->assertJson([
                'success' => true,
                'key_id' => 'rzp_test_public_123',
                'razorpay_order_id' => 'order_RzpMock001',
                'amount' => 249900,
                'currency' => 'INR',
            ]);

        $this->assertStringNotContainsString('rzp_test_secret_abc', $response->getContent());
        $this->assertStringNotContainsString('rzp_webhook_secret_xyz', $response->getContent());

        $this->assertDatabaseHas('payments', [
            'order_id' => $this->order->id,
            'provider' => 'razorpay',
            'provider_order_id' => 'order_RzpMock001',
            'status' => Payment::STATUS_INITIATED,
        ]);
    }

    public function test_valid_signature_marks_payment_verified_and_order_paid(): void
    {
        Payment::create([
            'order_id' => $this->order->id,
            'provider' => 'razorpay',
            'provider_order_id' => 'order_RzpValid01',
            'amount' => 2499.00,
            'currency' => 'INR',
            'status' => Payment::STATUS_INITIATED,
        ]);

        $signature = hash_hmac('sha256', 'order_RzpValid01|pay_RzpValid01', 'rzp_test_secret_abc');

        $response = $this->actingAs($this->buyer, 'test')
            ->postJson(route('payments.razorpay.verify'), [
                'order_number' => $this->order->order_number,
                'razorpay_order_id' => 'order_RzpValid01',
                'razorpay_payment_id' => 'pay_RzpValid01',
                'razorpay_signature' => $signature,
            ]);

        $response->assertStatus(200)->assertJson(['success' => true, 'status' => 'paid']);

        $this->order->refresh();
        $this->assertSame(Order::STATUS_PAID, $this->order->status);
        $this->assertNotNull($this->order->paid_at);
        $this->assertDatabaseHas('payments', [
            'provider_order_id' => 'order_RzpValid01',
            'provider_payment_id' => 'pay_RzpValid01',
            'status' => Payment::STATUS_VERIFIED,
        ]);

        // Duplicate callback is idempotent
        $dup = $this->actingAs($this->buyer, 'test')
            ->postJson(route('payments.razorpay.verify'), [
                'order_number' => $this->order->order_number,
                'razorpay_order_id' => 'order_RzpValid01',
                'razorpay_payment_id' => 'pay_RzpValid01',
                'razorpay_signature' => $signature,
            ]);
        $dup->assertStatus(200)->assertJson(['success' => true, 'status' => 'already_paid']);
    }

    public function test_invalid_signature_and_wrong_order_id_are_rejected(): void
    {
        Payment::create([
            'order_id' => $this->order->id,
            'provider' => 'razorpay',
            'provider_order_id' => 'order_RzpReal01',
            'amount' => 2499.00,
            'currency' => 'INR',
            'status' => Payment::STATUS_INITIATED,
        ]);

        // Wrong order ID
        $this->actingAs($this->buyer, 'test')
            ->postJson(route('payments.razorpay.verify'), [
                'order_number' => $this->order->order_number,
                'razorpay_order_id' => 'order_Wrong999',
                'razorpay_payment_id' => 'pay_123',
                'razorpay_signature' => 'bad_sig',
            ])
            ->assertStatus(422);

        // Invalid signature
        $this->actingAs($this->buyer, 'test')
            ->postJson(route('payments.razorpay.verify'), [
                'order_number' => $this->order->order_number,
                'razorpay_order_id' => 'order_RzpReal01',
                'razorpay_payment_id' => 'pay_123',
                'razorpay_signature' => 'tampered_signature',
            ])
            ->assertStatus(422);

        $this->order->refresh();
        $this->assertSame(Order::STATUS_FAILED, $this->order->status);
    }

    public function test_unauthorized_buyer_cannot_verify_another_buyers_order(): void
    {
        $this->actingAs($this->otherBuyer, 'test')
            ->postJson(route('payments.razorpay.verify'), [
                'order_number' => $this->order->order_number,
                'razorpay_order_id' => 'order_Any',
                'razorpay_payment_id' => 'pay_Any',
                'razorpay_signature' => 'sig_Any',
            ])
            ->assertStatus(403);
    }

    public function test_webhook_verifies_signature_and_handles_duplicates_and_failures(): void
    {
        Payment::create([
            'order_id' => $this->order->id,
            'provider' => 'razorpay',
            'provider_order_id' => 'order_RzpHook01',
            'amount' => 2499.00,
            'currency' => 'INR',
            'status' => Payment::STATUS_INITIATED,
        ]);

        $payload = json_encode([
            'event' => 'payment.captured',
            'payload' => [
                'payment' => [
                    'entity' => [
                        'id' => 'pay_Hook01',
                        'order_id' => 'order_RzpHook01',
                        'amount' => 249900,
                        'currency' => 'INR',
                    ],
                ],
            ],
        ]);

        // Invalid webhook signature rejected
        $this->postJson(route('webhooks.razorpay'), json_decode($payload, true), [
            'X-Razorpay-Signature' => 'invalid_hook_sig',
        ])->assertStatus(400);

        $validHookSig = hash_hmac('sha256', $payload, 'rzp_webhook_secret_xyz');

        // Valid webhook marks paid
        $this->call('POST', route('webhooks.razorpay'), [], [], [], [
            'HTTP_X_RAZORPAY_SIGNATURE' => $validHookSig,
            'CONTENT_TYPE' => 'application/json',
        ], $payload)->assertStatus(200);

        $this->order->refresh();
        $this->assertSame(Order::STATUS_PAID, $this->order->status);

        // Duplicate webhook is safe & idempotent
        $this->call('POST', route('webhooks.razorpay'), [], [], [], [
            'HTTP_X_RAZORPAY_SIGNATURE' => $validHookSig,
            'CONTENT_TYPE' => 'application/json',
        ], $payload)->assertStatus(200);

        $this->assertSame(1, Payment::where('order_id', $this->order->id)->count());
    }

    public function test_checkout_html_never_exposes_razorpay_secrets(): void
    {
        $response = $this->actingAs($this->buyer, 'test')
            ->get(route('checkout.show', $this->project->slug));

        $response->assertStatus(200);
        $response->assertDontSee('rzp_test_secret_abc');
        $response->assertDontSee('rzp_webhook_secret_xyz');
    }
}
