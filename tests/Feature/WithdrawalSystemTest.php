<?php

namespace Tests\Feature;

use App\Models\Admin;
use App\Models\Category;
use App\Models\DeveloperPayoutAccount;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\PayoutTransaction;
use App\Models\Project;
use App\Models\Registration;
use App\Models\WithdrawalRequest;
use App\Services\DeveloperBalanceService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class WithdrawalSystemTest extends TestCase
{
    use RefreshDatabase;

    protected Registration $developer;
    protected Registration $otherDeveloper;
    protected Registration $buyer;
    protected Admin $admin;
    protected DeveloperPayoutAccount $payoutAccount;

    protected function setUp(): void
    {
        parent::setUp();

        $this->developer = Registration::create([
            'name' => 'Dev One',
            'email' => 'dev1_' . uniqid() . '@example.com',
            'phone' => '1111111111',
            'password' => Hash::make('password'),
            'role' => 'developer',
            'status' => 'active',
        ]);

        $this->otherDeveloper = Registration::create([
            'name' => 'Dev Two',
            'email' => 'dev2_' . uniqid() . '@example.com',
            'phone' => '2222222222',
            'password' => Hash::make('password'),
            'role' => 'developer',
            'status' => 'active',
        ]);

        $this->buyer = Registration::create([
            'name' => 'Buyer One',
            'email' => 'buyer_' . uniqid() . '@example.com',
            'phone' => '3333333333',
            'password' => Hash::make('password'),
            'role' => 'buyer',
            'status' => 'active',
        ]);

        $this->admin = Admin::create([
            'name' => 'Admin User',
            'email' => 'admin_' . uniqid() . '@example.com',
            'password' => Hash::make('password'),
        ]);

        $this->payoutAccount = DeveloperPayoutAccount::create([
            'developer_id' => $this->developer->id,
            'provider' => 'razorpayx',
            'account_holder_name' => 'Dev One',
            'account_type' => 'bank_account',
            'masked_account_reference' => 'XXXX-4321',
            'verification_status' => 'verified',
        ]);

        $category = Category::create(['name' => 'Web', 'slug' => 'web', 'status' => 'approved']);
        $project = Project::create([
            'developer_id' => $this->developer->id,
            'category_id' => $category->id,
            'title' => 'SaaS Kit',
            'slug' => 'saas-kit',
            'description' => 'Desc',
            'price' => 1000.00,
            'currency' => 'INR',
            'status' => 'approved',
        ]);

        $order = Order::create([
            'order_number' => 'DM-TEST-1001',
            'buyer_id' => $this->buyer->id,
            'subtotal_amount' => 1000.00,
            'currency' => 'INR',
            'status' => 'paid',
            'paid_at' => now(),
        ]);

        OrderItem::create([
            'order_id' => $order->id,
            'project_id' => $project->id,
            'developer_id' => $this->developer->id,
            'project_title_snapshot' => 'SaaS Kit',
            'unit_price' => 1000.00,
            'currency' => 'INR',
        ]);

        app(DeveloperBalanceService::class)->recordSaleEarningsForOrder($order);
    }

    public function test_developer_earnings_and_balance_reservation_prevents_over_withdrawal(): void
    {
        $balanceService = app(DeveloperBalanceService::class);
        $summary = $balanceService->getBalanceSummary($this->developer->id, 'INR');

        // 1000 - 15% commission = 850.00 net
        $this->assertEquals(850.00, $summary['available_balance']);

        // Cannot withdraw more than available
        $this->actingAs($this->developer, 'test')
            ->post(route('developer.withdrawals.store'), [
                'amount' => 900.00,
                'currency' => 'INR',
                'payout_account_id' => $this->payoutAccount->id,
            ])
            ->assertSessionHasErrors('amount');

        // Valid withdrawal reserves balance
        $this->actingAs($this->developer, 'test')
            ->post(route('developer.withdrawals.store'), [
                'amount' => 500.00,
                'currency' => 'INR',
                'payout_account_id' => $this->payoutAccount->id,
            ])
            ->assertRedirect();

        $afterReserve = $balanceService->getBalanceSummary($this->developer->id, 'INR');
        $this->assertEquals(500.00, $afterReserve['reserved_balance']);
        $this->assertEquals(350.00, $afterReserve['available_balance']);

        // Duplicate request for remaining 500 fails
        $this->actingAs($this->developer, 'test')
            ->post(route('developer.withdrawals.store'), [
                'amount' => 500.00,
                'currency' => 'INR',
                'payout_account_id' => $this->payoutAccount->id,
            ])
            ->assertSessionHasErrors('amount');
    }

    public function test_authorization_isolates_buyer_and_other_developers(): void
    {
        $w = app(DeveloperBalanceService::class)->createWithdrawalRequest($this->developer, 200.00, 'INR', $this->payoutAccount->id);

        $this->actingAs($this->buyer, 'test')->get(route('developer.earnings'))->assertStatus(403);
        $this->actingAs($this->otherDeveloper, 'test')->get(route('developer.withdrawals.show', $w->id))->assertStatus(404);
        $this->actingAs($this->developer, 'test')->get(route('admin.withdrawals.index'))->assertStatus(302);
    }

    public function test_admin_reject_releases_reserved_balance(): void
    {
        $balanceService = app(DeveloperBalanceService::class);
        $w = $balanceService->createWithdrawalRequest($this->developer, 300.00, 'INR', $this->payoutAccount->id);

        $this->actingAs($this->admin, 'admin')
            ->post(route('admin.withdrawals.reject', $w->id), ['rejection_reason' => 'Invalid details'])
            ->assertRedirect();

        $w->refresh();
        $this->assertEquals('rejected', $w->status);
        $this->assertEquals(850.00, $balanceService->getBalanceSummary($this->developer->id, 'INR')['available_balance']);
    }

    public function test_admin_approve_process_and_idempotent_webhook_lifecycle(): void
    {
        $balanceService = app(DeveloperBalanceService::class);
        $w = $balanceService->createWithdrawalRequest($this->developer, 400.00, 'INR', $this->payoutAccount->id);

        // Approve does NOT mark completed
        $this->actingAs($this->admin, 'admin')
            ->post(route('admin.withdrawals.approve', $w->id))
            ->assertRedirect();
        $w->refresh();
        $this->assertEquals('approved', $w->status);

        // Process initiates sandbox payout -> processing
        $this->actingAs($this->admin, 'admin')
            ->post(route('admin.withdrawals.process', $w->id))
            ->assertRedirect();
        $w->refresh();
        $this->assertEquals('processing', $w->status);

        $tx = PayoutTransaction::where('withdrawal_request_id', $w->id)->first();
        $this->assertNotNull($tx);

        // Invalid webhook signature rejected
        $payload = json_encode(['event' => 'payout.processed', 'provider_payout_id' => $tx->provider_payout_id]);
        $this->postJson(route('webhooks.razorpay-payout'), json_decode($payload, true), ['X-Razorpay-Signature' => 'bad_sig'])
            ->assertStatus(403);

        // Valid webhook marks completed idempotently
        $sig = hash_hmac('sha256', $payload, (string) config('services.razorpay_payout.webhook_secret'));
        $this->call('POST', route('webhooks.razorpay-payout'), [], [], [], [
            'HTTP_X-Razorpay-Signature' => $sig,
            'CONTENT_TYPE' => 'application/json',
        ], $payload)->assertOk();

        $w->refresh();
        $this->assertEquals('completed', $w->status);
        $this->assertEquals(450.00, $balanceService->getBalanceSummary($this->developer->id, 'INR')['available_balance']);
    }

    public function test_payout_account_encrypts_reference_and_hides_from_serialization(): void
    {
        $this->actingAs($this->developer, 'test')
            ->post(route('developer.payout-accounts.store'), [
                'account_holder_name' => 'Dev User',
                'account_type' => 'bank_account',
                'account_number_or_vpa' => '987654321012',
                'ifsc_or_routing' => 'HDFC0001234',
            ])
            ->assertRedirect();

        $account = DeveloperPayoutAccount::where('developer_id', $this->developer->id)->latest('id')->first();
        $this->assertNotNull($account);
        $this->assertEquals('XXXX-1012', $account->masked_account_reference);
        $this->assertEquals('987654321012', $account->encrypted_account_reference);

        $rawDbValue = \Illuminate\Support\Facades\DB::table('developer_payout_accounts')
            ->where('id', $account->id)
            ->value('encrypted_account_reference');
        $this->assertNotEquals('987654321012', $rawDbValue);
        $this->assertArrayNotHasKey('encrypted_account_reference', $account->toArray());
    }

    public function test_payout_webhook_rejects_amount_and_currency_mismatches(): void
    {
        $balanceService = app(DeveloperBalanceService::class);
        $order = Order::create([
            'order_number' => 'ORD-WH-MISMATCH-' . uniqid(),
            'buyer_id' => $this->buyer->id,
            'subtotal_amount' => 1000.00,
            'currency' => 'INR',
            'status' => 'paid',
            'paid_at' => now(),
        ]);
        $project = Project::first();
        OrderItem::create([
            'order_id' => $order->id,
            'project_id' => $project->id,
            'developer_id' => $this->developer->id,
            'project_title_snapshot' => $project->title,
            'unit_price' => 1000.00,
            'currency' => 'INR',
        ]);
        $balanceService->recordSaleEarningsForOrder($order);

        $w = WithdrawalRequest::create([
            'withdrawal_number' => 'WD-WH-' . uniqid(),
            'developer_id' => $this->developer->id,
            'payout_account_id' => $this->payoutAccount->id,
            'amount' => 400.00,
            'currency' => 'INR',
            'status' => 'approved',
            'requested_at' => now(),
        ]);

        $this->actingAs($this->admin, 'admin')
            ->post(route('admin.withdrawals.process', $w->id))
            ->assertRedirect();

        $tx = PayoutTransaction::where('withdrawal_request_id', $w->id)->firstOrFail();
        $secret = (string) config('services.razorpay_payout.webhook_secret');

        // Amount mismatch (e.g. 50000 paise instead of 40000 paise)
        $badAmountPayload = json_encode([
            'event' => 'payout.processed',
            'provider_payout_id' => $tx->provider_payout_id,
            'amount' => 50000,
            'currency' => 'INR',
        ]);
        $this->call('POST', route('webhooks.razorpay-payout'), [], [], [], [
            'HTTP_X-Razorpay-Signature' => hash_hmac('sha256', $badAmountPayload, $secret),
            'CONTENT_TYPE' => 'application/json',
        ], $badAmountPayload)->assertStatus(422);

        // Currency mismatch
        $badCurrencyPayload = json_encode([
            'event' => 'payout.processed',
            'provider_payout_id' => $tx->provider_payout_id,
            'amount' => 40000,
            'currency' => 'USD',
        ]);
        $this->call('POST', route('webhooks.razorpay-payout'), [], [], [], [
            'HTTP_X-Razorpay-Signature' => hash_hmac('sha256', $badCurrencyPayload, $secret),
            'CONTENT_TYPE' => 'application/json',
        ], $badCurrencyPayload)->assertStatus(422);

        $tx->refresh();
        $w->refresh();
        $this->assertNotEquals('completed', $tx->status);
        $this->assertNotEquals('completed', $w->status);
    }

    public function test_payment_verification_and_webhook_record_developer_earnings_idempotently(): void
    {
        config(['services.razorpay.secret' => 'test_secret_123']);

        $order = Order::create([
            'order_number' => 'ORD-PAY-EARN-' . uniqid(),
            'buyer_id' => $this->buyer->id,
            'subtotal_amount' => 1000.00,
            'currency' => 'INR',
            'status' => 'pending',
        ]);
        $project = Project::first();
        $item = OrderItem::create([
            'order_id' => $order->id,
            'project_id' => $project->id,
            'developer_id' => $this->developer->id,
            'project_title_snapshot' => $project->title,
            'unit_price' => 1000.00,
            'currency' => 'INR',
        ]);
        $payment = \App\Models\Payment::create([
            'order_id' => $order->id,
            'provider' => 'razorpay',
            'provider_order_id' => 'order_rzp_' . uniqid(),
            'amount' => 1000.00,
            'currency' => 'INR',
            'status' => 'created',
        ]);

        $rzpPaymentId = 'pay_rzp_' . uniqid();
        $signature = hash_hmac('sha256', $payment->provider_order_id . '|' . $rzpPaymentId, 'test_secret_123');

        $this->actingAs($this->buyer, 'test')
            ->postJson(route('payments.razorpay.verify'), [
                'order_number' => $order->order_number,
                'razorpay_order_id' => $payment->provider_order_id,
                'razorpay_payment_id' => $rzpPaymentId,
                'razorpay_signature' => $signature,
            ])
            ->assertOk()
            ->assertJson(['success' => true]);

        $this->assertEquals(1, \App\Models\DeveloperEarning::where('order_item_id', $item->id)->where('entry_type', 'sale')->count());
        $earning = \App\Models\DeveloperEarning::where('order_item_id', $item->id)->where('entry_type', 'sale')->first();
        $this->assertEquals(850.00, (float) $earning->net_amount);

        // Calling recordSaleEarningsForOrder again does not duplicate
        app(DeveloperBalanceService::class)->recordSaleEarningsForOrder($order->fresh());
        $this->assertEquals(1, \App\Models\DeveloperEarning::where('order_item_id', $item->id)->where('entry_type', 'sale')->count());
    }

    public function test_developer_navigation_and_dashboard_contain_earnings_and_withdrawals_links(): void
    {
        // Guest & Buyer cannot access developer earnings
        $this->get(route('developer.earnings'))->assertRedirect();
        $this->actingAs($this->buyer, 'test')
            ->get(route('developer.earnings'))
            ->assertStatus(403);

        // Developer can access Earnings and Withdrawals pages
        $this->actingAs($this->developer, 'test')
            ->get(route('developer.earnings'))
            ->assertStatus(200)
            ->assertSee('Developer Earnings')
            ->assertSee(route('developer.withdrawals.index'))
            ->assertSee(route('developer.withdrawals.create'));

        $this->actingAs($this->developer, 'test')
            ->get(route('developer.withdrawals.index'))
            ->assertStatus(200);

        // Dashboard & Header contain Earnings and Withdrawals links for developer
        $this->actingAs($this->developer, 'test')
            ->get(route('developer.dashboard'))
            ->assertStatus(200)
            ->assertSee(route('developer.earnings'))
            ->assertSee(route('developer.withdrawals.index'))
            ->assertSee(route('developer.withdrawals.create'));

        // Buyer dashboard does NOT contain developer earnings links
        $this->actingAs($this->buyer, 'test')
            ->get(route('buyer.dashboard'))
            ->assertStatus(200)
            ->assertDontSee(route('developer.earnings'));
    }

    public function test_admin_sandbox_simulation_success_failure_and_security(): void
    {
        config(['services.razorpay_payout.mode' => 'sandbox']);
        \App\Models\DeveloperEarning::updateOrCreate(
            ['order_item_id' => 1, 'entry_type' => 'sale'],
            [
                'developer_id' => $this->developer->id,
                'order_id' => 1,
                'gross_amount' => 2352.94,
                'commission_rate' => 15.00,
                'commission_amount' => 352.94,
                'net_amount' => 2000.00,
                'currency' => 'INR',
                'reference' => 'SIM-TEST-' . uniqid(),
            ]
        );
        $account = $this->payoutAccount;

        $service = app(DeveloperBalanceService::class);
        $w = $service->createWithdrawalRequest($this->developer, 800.00, 'INR', $account->id);

        // Non-admin users cannot access simulation route
        $this->post(route('admin.withdrawals.simulate-sandbox', $w->id), ['outcome' => 'processed'])->assertRedirect();
        $this->actingAs($this->developer, 'test')
            ->post(route('admin.withdrawals.simulate-sandbox', $w->id), ['outcome' => 'processed'])
            ->assertRedirect();
        $this->actingAs($this->buyer, 'test')
            ->post(route('admin.withdrawals.simulate-sandbox', $w->id), ['outcome' => 'processed'])
            ->assertRedirect();

        // Non-processing withdrawal cannot be simulated
        $this->actingAs($this->admin, 'admin')
            ->post(route('admin.withdrawals.simulate-sandbox', $w->id), ['outcome' => 'processed'])
            ->assertSessionHas('failed');

        // Approve and initiate sandbox payout
        $this->actingAs($this->admin, 'admin')->post(route('admin.withdrawals.approve', $w->id));
        $this->actingAs($this->admin, 'admin')->post(route('admin.withdrawals.process', $w->id));
        $w->refresh();
        $this->assertEquals('processing', $w->status);

        // Live mode blocks simulation
        config(['services.razorpay_payout.mode' => 'live']);
        $this->actingAs($this->admin, 'admin')
            ->post(route('admin.withdrawals.simulate-sandbox', $w->id), ['outcome' => 'processed'])
            ->assertSessionHas('failed');
        config(['services.razorpay_payout.mode' => 'sandbox']);

        // Simulate Success completes withdrawal & duplicate simulation is idempotent
        $this->actingAs($this->admin, 'admin')
            ->post(route('admin.withdrawals.simulate-sandbox', $w->id), ['outcome' => 'processed'])
            ->assertSessionHas('success');

        $w->refresh();
        $this->assertEquals('completed', $w->status);
        $this->assertNotNull($w->payoutTransactions()->first()->completed_at);

        // Duplicate simulation on completed withdrawal is blocked
        $this->actingAs($this->admin, 'admin')
            ->post(route('admin.withdrawals.simulate-sandbox', $w->id), ['outcome' => 'processed'])
            ->assertSessionHas('failed');

        $summaryAfterSuccess = $service->getBalanceSummary($this->developer->id, 'INR');
        $this->assertEquals(1200.00, $summaryAfterSuccess['available_balance']);
        $this->assertEquals(800.00, $summaryAfterSuccess['completed_payouts']);

        // Simulate Failure releases reserved balance
        $w2 = $service->createWithdrawalRequest($this->developer, 500.00, 'INR', $account->id);
        $this->actingAs($this->admin, 'admin')->post(route('admin.withdrawals.approve', $w2->id));
        $this->actingAs($this->admin, 'admin')->post(route('admin.withdrawals.process', $w2->id));

        $this->actingAs($this->admin, 'admin')
            ->post(route('admin.withdrawals.simulate-sandbox', $w2->id), ['outcome' => 'failed'])
            ->assertSessionHas('success');

        $w2->refresh();
        $this->assertEquals('failed', $w2->status);
        $summaryAfterFail = $service->getBalanceSummary($this->developer->id, 'INR');
        $this->assertEquals(1200.00, $summaryAfterFail['available_balance']);
        $this->assertEquals(0.00, $summaryAfterFail['reserved_balance']);

        // Non-sandbox payout IDs are rejected
        $w3 = $service->createWithdrawalRequest($this->developer, 300.00, 'INR', $account->id);
        $this->actingAs($this->admin, 'admin')->post(route('admin.withdrawals.approve', $w3->id));
        $this->actingAs($this->admin, 'admin')->post(route('admin.withdrawals.process', $w3->id));
        $tx3 = $w3->payoutTransactions()->first();
        $tx3->update(['provider_payout_id' => 'pout_live_fake123']);

        $this->actingAs($this->admin, 'admin')
            ->post(route('admin.withdrawals.simulate-sandbox', $w3->id), ['outcome' => 'processed'])
            ->assertSessionHas('failed');
    }
}
