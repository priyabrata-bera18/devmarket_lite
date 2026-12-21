<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\DeveloperEarning;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Project;
use App\Models\Registration;
use App\Models\Technology;
use App\Services\AI\MarketplaceAssistantTools;
use App\Services\DeveloperBalanceService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Http;
use Tests\TestCase;

class AiMarketplaceAssistantTest extends TestCase
{
    use RefreshDatabase;

    private Registration $buyer;
    private Registration $developer;
    private Category $category;
    private Technology $laravel;
    private Project $approvedProject;
    private Project $pendingProject;

    protected function setUp(): void
    {
        parent::setUp();

        config([
            'services.gemini.api_key' => 'test-gemini-secret-key-xyz',
            'services.gemini.model' => 'gemini-2.5-flash',
            'services.gemini.daily_limit' => 50,
        ]);

        $this->buyer = Registration::create([
            'name' => 'Buyer One',
            'email' => 'buyer_' . uniqid() . '@test.com',
            'phone' => '9999900011',
            'password' => Hash::make('password'),
            'role' => 'buyer',
        ]);

        $this->developer = Registration::create([
            'name' => 'Dev One',
            'email' => 'dev_' . uniqid() . '@test.com',
            'phone' => '9999900012',
            'password' => Hash::make('password'),
            'role' => 'developer',
        ]);

        $this->category = Category::create([
            'name' => 'Web Apps',
            'slug' => 'web-apps',
            'status' => 'approved',
            'is_active' => true,
        ]);

        $this->laravel = Technology::create([
            'name' => 'Laravel',
            'slug' => 'laravel',
            'status' => 'active',
        ]);

        $this->approvedProject = Project::create([
            'developer_id' => $this->developer->id,
            'category_id' => $this->category->id,
            'title' => 'Laravel CRM Pro',
            'slug' => 'laravel-crm-pro',
            'description' => 'Full CRM.',
            'price' => 2500,
            'currency' => 'INR',
            'status' => 'approved',
            'demo_url' => 'https://demo.example.com',
        ]);
        $this->approvedProject->technologies()->attach($this->laravel->id);

        $this->pendingProject = Project::create([
            'developer_id' => $this->developer->id,
            'category_id' => $this->category->id,
            'title' => 'Secret Pending App',
            'slug' => 'secret-pending-app',
            'description' => 'Pending.',
            'price' => 999,
            'currency' => 'INR',
            'status' => 'pending',
        ]);
    }

    public function test_guest_can_chat_and_gemini_function_calling_searches_only_approved_projects(): void
    {
        Http::fake([
            'generativelanguage.googleapis.com/*' => Http::sequence()
                ->push([
                    'candidates' => [[
                        'content' => [
                            'parts' => [[
                                'functionCall' => [
                                    'name' => 'search_projects',
                                    'args' => ['technology' => 'Laravel'],
                                ],
                            ]],
                        ],
                    ]],
                ])
                ->push([
                    'candidates' => [[
                        'content' => [
                            'parts' => [[
                                'text' => 'I found Laravel CRM Pro for INR 2,500.00.',
                            ]],
                        ],
                    ]],
                ]),
        ]);

        $createRes = $this->postJson(route('ai.conversations.store'));
        $createRes->assertStatus(201);
        $convId = $createRes->json('conversation.id');

        $msgRes = $this->postJson(route('ai.messages.store', $convId), [
            'message' => 'Find Laravel projects',
        ]);

        $msgRes->assertStatus(200)
            ->assertJsonPath('assistant_message.message', 'I found Laravel CRM Pro for INR 2,500.00.');

        $projects = $msgRes->json('assistant_message.metadata.projects');
        $this->assertCount(1, $projects);
        $this->assertSame('Laravel CRM Pro', $projects[0]['title']);
        $this->assertStringNotContainsString('test-gemini-secret-key-xyz', $msgRes->getContent());
    }

    public function test_conversation_ownership_prevents_cross_user_access(): void
    {
        $convId = $this->actingAs($this->buyer, 'test')
            ->postJson(route('ai.conversations.store'))
            ->assertStatus(201)
            ->json('conversation.id');

        // Developer cannot view, message, or delete Buyer's conversation
        $this->actingAs($this->developer, 'test')
            ->getJson(route('ai.conversations.show', $convId))
            ->assertStatus(403);

        $this->actingAs($this->developer, 'test')
            ->postJson(route('ai.messages.store', $convId), ['message' => 'Hi'])
            ->assertStatus(403);

        $this->actingAs($this->developer, 'test')
            ->deleteJson(route('ai.conversations.destroy', $convId))
            ->assertStatus(403);
    }

    public function test_tool_level_role_authorization_and_developer_balance_accuracy(): void
    {
        $order = Order::create([
            'order_number' => 'DM-AI-1001',
            'buyer_id' => $this->buyer->id,
            'subtotal_amount' => 2500,
            'currency' => 'INR',
            'status' => 'paid',
            'paid_at' => now(),
        ]);
        $item = OrderItem::create([
            'order_id' => $order->id,
            'project_id' => $this->approvedProject->id,
            'developer_id' => $this->developer->id,
            'project_title_snapshot' => $this->approvedProject->title,
            'unit_price' => 2500,
            'currency' => 'INR',
        ]);
        DeveloperEarning::create([
            'developer_id' => $this->developer->id,
            'order_id' => $order->id,
            'order_item_id' => $item->id,
            'entry_type' => 'sale',
            'gross_amount' => 2500,
            'commission_rate' => 15,
            'commission_amount' => 375,
            'net_amount' => 2125,
            'currency' => 'INR',
            'reference' => 'DM-AI-1001',
        ]);

        $tools = app(MarketplaceAssistantTools::class);

        // Buyer cannot call developer earnings tool
        $buyerDenied = $tools->execute('get_developer_earnings', [], $this->buyer->id, 'test', 'buyer');
        $this->assertArrayHasKey('error', $buyerDenied['result']);

        // Developer cannot call buyer orders tool
        $devDenied = $tools->execute('get_buyer_orders', [], $this->developer->id, 'test', 'developer');
        $this->assertArrayHasKey('error', $devDenied['result']);

        // Developer gets exact DeveloperBalanceService summary
        $devEarnings = $tools->execute('get_developer_earnings', ['currency' => 'INR'], $this->developer->id, 'test', 'developer');
        $expected = app(DeveloperBalanceService::class)->getBalanceSummary($this->developer->id, 'INR');
        $this->assertSame($expected, $devEarnings['result']);
    }

    public function test_api_failure_returns_graceful_fallback_and_daily_limit_is_enforced(): void
    {
        config(['services.gemini.daily_limit' => 1]);

        Http::fake([
            'generativelanguage.googleapis.com/*' => Http::response(['error' => 'Server error'], 500),
        ]);

        $convId = $this->actingAs($this->buyer, 'test')
            ->postJson(route('ai.conversations.store'))
            ->json('conversation.id');

        $this->actingAs($this->buyer, 'test')
            ->postJson(route('ai.messages.store', $convId), ['message' => 'Hello'])
            ->assertStatus(200)
            ->assertJsonPath('assistant_message.message', 'Devora is temporarily unable to process your request. Please try again shortly.');

        // Second message hits daily limit (429)
        $this->actingAs($this->buyer, 'test')
            ->postJson(route('ai.messages.store', $convId), ['message' => 'Hello again'])
            ->assertStatus(429);
    }

    public function test_knowledge_base_covers_all_eleven_topics_and_retrieves_accurately(): void
    {
        $kb = app(\App\Services\AI\MarketplaceKnowledgeBase::class);
        $topics = $kb->allTopics();

        $this->assertCount(11, $topics);
        foreach ([
            'platform_overview',
            'buyer_guide',
            'developer_guide',
            'project_approval',
            'categories_technologies',
            'payment_checkout',
            'download_system',
            'commission_earnings',
            'withdrawals_payouts',
            'reviews_ratings',
            'support_messaging',
        ] as $expectedTopic) {
            $this->assertArrayHasKey($expectedTopic, $topics);
        }

        $commissionDocs = $kb->retrieve('How is platform commission and developer earnings calculated?');
        $this->assertNotEmpty($commissionDocs);
        $this->assertSame('commission_earnings', $commissionDocs[0]['topic']);

        $tools = app(MarketplaceAssistantTools::class);
        $faqResult = $tools->execute('get_platform_faq', ['topic' => 'withdrawals_payouts'], null, 'guest', 'guest');
        $this->assertSame('withdrawals_payouts', $faqResult['result']['article']['topic']);
    }

    public function test_gemini_receives_domain_instructions_and_retrieved_knowledge_on_chat(): void
    {
        Http::fake([
            'generativelanguage.googleapis.com/*' => Http::response([
                'candidates' => [[
                    'content' => [
                        'parts' => [[
                            'text' => 'Hello! I can help you find projects or answer DevMarket Lite questions.',
                        ]],
                    ],
                ]],
            ], 200),
        ]);

        $convId = $this->postJson(route('ai.conversations.store'))->json('conversation.id');

        $this->postJson(route('ai.messages.store', $convId), [
            'message' => 'Hi, how do Razorpay checkout and source ZIP downloads work?',
        ])->assertStatus(200);

        Http::assertSent(function ($request) {
            $body = $request->data();
            $sysText = $body['systemInstruction']['parts'][0]['text'] ?? '';
            return str_contains($sysText, 'DevMarket Lite')
                && str_contains($sysText, 'untrusted data')
                && str_contains($sysText, '<reference_knowledge>');
        });
    }

    public function test_unknown_question_returns_empty_articles_and_invalid_price_range_is_rejected(): void
    {
        $kb = app(\App\Services\AI\MarketplaceKnowledgeBase::class);
        $this->assertSame([], $kb->retrieve('quantum teleportation banana recipe'));

        $tools = app(MarketplaceAssistantTools::class);
        $faq = $tools->execute('get_platform_faq', ['topic' => 'quantum teleportation'], null, 'guest', 'guest');
        $this->assertSame([], $faq['result']['articles']);

        $badPrice = $tools->execute('search_projects', ['min_price' => 5000, 'max_price' => 1000], null, 'guest', 'guest');
        $this->assertArrayHasKey('error', $badPrice['result']);
    }

    public function test_gemini_prevents_duplicate_user_message_retries_503_and_handles_blocked_response(): void
    {
        Http::fake([
            'generativelanguage.googleapis.com/*' => Http::sequence()
                ->push(['error' => ['code' => 503]], 503)
                ->push([
                    'candidates' => [[
                        'content' => ['parts' => [['text' => 'Recovered after 503 retry.']]],
                    ]],
                ], 200)
                ->push([
                    'promptFeedback' => ['blockReason' => 'SAFETY'],
                ], 200),
        ]);

        $gemini = app(\App\Services\AI\GeminiService::class);

        // Duplicate last user message in history should not be sent twice, and 503 retries once
        $res = $gemini->chat(
            [['sender_type' => 'user', 'message' => 'Hello']],
            'Hello',
            null,
            'guest',
            'guest'
        );
        $this->assertSame('Recovered after 503 retry.', $res['reply']);
        $this->assertFalse($res['fallback']);

        // Blocked response returns safe fallback
        $blocked = $gemini->chat([], 'Blocked prompt', null, 'guest', 'guest');
        $this->assertTrue($blocked['fallback']);
        $this->assertSame('I cannot respond to that request. Please ask a marketplace-related question.', $blocked['reply']);
    }

    public function test_conversation_messages_and_project_cards_restore_in_order_and_handle_deletion(): void
    {
        Http::fake([
            'generativelanguage.googleapis.com/*' => Http::sequence()
                ->push([
                    'candidates' => [[
                        'content' => [
                            'parts' => [[
                                'functionCall' => [
                                    'name' => 'search_projects',
                                    'args' => ['technology' => 'Laravel'],
                                ],
                            ]],
                        ],
                    ]],
                ])
                ->push([
                    'candidates' => [[
                        'content' => [
                            'parts' => [['text' => 'Here is Laravel CRM Pro.']],
                        ],
                    ]],
                ]),
        ]);

        // Buyer starts conversation and sends message
        $convId = $this->actingAs($this->buyer, 'test')
            ->postJson(route('ai.conversations.store'))
            ->assertStatus(201)
            ->json('conversation.id');

        $this->actingAs($this->buyer, 'test')
            ->postJson(route('ai.messages.store', $convId), ['message' => 'Find Laravel projects'])
            ->assertStatus(200);

        // Simulate page navigation: fetch conversation messages + project metadata
        $showRes = $this->actingAs($this->buyer, 'test')
            ->getJson(route('ai.conversations.show', $convId))
            ->assertStatus(200);

        $messages = $showRes->json('messages');
        $this->assertCount(2, $messages);
        $this->assertSame('user', $messages[0]['sender_type']);
        $this->assertSame('Find Laravel projects', $messages[0]['message']);
        $this->assertSame('assistant', $messages[1]['sender_type']);
        $this->assertSame('Here is Laravel CRM Pro.', $messages[1]['message']);
        $this->assertSame('Laravel CRM Pro', $messages[1]['metadata']['projects'][0]['title']);

        // Switching accounts (developer) cannot restore buyer's conversation
        $this->actingAs($this->developer, 'test')
            ->getJson(route('ai.conversations.show', $convId))
            ->assertStatus(403);

        // Deleting conversation returns 404 on subsequent restore
        $this->actingAs($this->buyer, 'test')
            ->deleteJson(route('ai.conversations.destroy', $convId))
            ->assertStatus(200);

        $this->actingAs($this->buyer, 'test')
            ->getJson(route('ai.conversations.show', $convId))
            ->assertStatus(404);
    }

    public function test_get_my_notifications_enforces_role_ownership_filtering_and_link_sanitization(): void
    {
        $tools = app(MarketplaceAssistantTools::class);

        // 1. Guest cannot access personal notifications
        $guestResult = $tools->execute('get_my_notifications', [], null, 'web', 'guest');
        $this->assertArrayHasKey('error', $guestResult['result']);
        $this->assertNotContains('get_my_notifications', array_column($tools->declarationsForRole('guest'), 'name'));

        // 2. Seed notifications for buyer, developer, and admin
        $buyerOther = Registration::create([
            'name' => 'Other Buyer',
            'email' => 'other_buyer_notif_' . uniqid() . '@example.com',
            'phone' => '9999999999',
            'password' => bcrypt('password123'),
            'role' => 'buyer',
            'status' => 'active',
        ]);

        \Illuminate\Notifications\DatabaseNotification::create([
            'id' => (string) \Illuminate\Support\Str::uuid(),
            'type' => 'App\\Notifications\\BuyerNotification',
            'notifiable_type' => Registration::class,
            'notifiable_id' => $this->buyer->id,
            'data' => [
                'type' => 'order_paid',
                'title' => 'Order Confirmed',
                'message' => 'Your order #101 is confirmed.',
                'url' => '/buyer/orders/101',
            ],
            'read_at' => null,
        ]);

        \Illuminate\Notifications\DatabaseNotification::create([
            'id' => (string) \Illuminate\Support\Str::uuid(),
            'type' => 'App\\Notifications\\BuyerNotification',
            'notifiable_type' => Registration::class,
            'notifiable_id' => $this->buyer->id,
            'data' => [
                'type' => 'general',
                'title' => 'Old Read Notice',
                'message' => 'This was already read.',
                'url' => 'https://evil.example.com/phish',
            ],
            'read_at' => now(),
        ]);

        \Illuminate\Notifications\DatabaseNotification::create([
            'id' => (string) \Illuminate\Support\Str::uuid(),
            'type' => 'App\\Notifications\\BuyerNotification',
            'notifiable_type' => Registration::class,
            'notifiable_id' => $buyerOther->id,
            'data' => [
                'type' => 'order_paid',
                'title' => 'Other Buyer Secret',
                'message' => 'Should never leak.',
            ],
            'read_at' => null,
        ]);

        \Illuminate\Notifications\DatabaseNotification::create([
            'id' => (string) \Illuminate\Support\Str::uuid(),
            'type' => 'App\\Notifications\\DeveloperNotification',
            'notifiable_type' => Registration::class,
            'notifiable_id' => $this->developer->id,
            'data' => [
                'type' => 'project_approved',
                'title' => 'Project Approved',
                'message' => 'Laravel CRM Pro was approved.',
                'url' => '/developer/projects',
            ],
            'read_at' => null,
        ]);

        $admin = \App\Models\Admin::create([
            'name' => 'Test Admin',
            'email' => 'admin_notif_' . uniqid() . '@example.com',
            'password' => bcrypt('password123'),
        ]);

        \Illuminate\Notifications\DatabaseNotification::create([
            'id' => (string) \Illuminate\Support\Str::uuid(),
            'type' => 'App\\Notifications\\AdminNotification',
            'notifiable_type' => \App\Models\Admin::class,
            'notifiable_id' => $admin->id,
            'data' => [
                'type' => 'project_submitted',
                'title' => 'New Project Submitted',
                'message' => 'A new project awaits review.',
                'url' => '/admin/projects',
            ],
            'read_at' => null,
        ]);

        // Buyer sees only their own 2 notifications; external link is stripped, internal link preserved
        $buyerAll = $tools->execute('get_my_notifications', ['limit' => 50], $this->buyer->id, 'test', 'buyer');
        $this->assertSame(1, $buyerAll['result']['unread_count']);
        $this->assertSame(2, $buyerAll['result']['total_returned']);
        $titles = array_column($buyerAll['result']['notifications'], 'title');
        $this->assertContains('Order Confirmed', $titles);
        $this->assertNotContains('Other Buyer Secret', $titles);

        foreach ($buyerAll['result']['notifications'] as $n) {
            if ($n['title'] === 'Order Confirmed') {
                $this->assertSame('/buyer/orders/101', $n['link']);
            }
            if ($n['title'] === 'Old Read Notice') {
                $this->assertNull($n['link']);
            }
        }

        // Unread-only filter
        $buyerUnread = $tools->execute('get_my_notifications', ['unread_only' => true], $this->buyer->id, 'test', 'buyer');
        $this->assertSame(1, $buyerUnread['result']['total_returned']);

        // Developer sees only their own notifications
        $devRes = $tools->execute('get_my_notifications', [], $this->developer->id, 'test', 'developer');
        $this->assertSame(1, $devRes['result']['total_returned']);
        $this->assertSame('Project Approved', $devRes['result']['notifications'][0]['title']);

        // Admin sees only their own notifications
        $adminRes = $tools->execute('get_my_notifications', [], $admin->id, 'admin', 'admin');
        $this->assertSame(1, $adminRes['result']['total_returned']);
        $this->assertSame('New Project Submitted', $adminRes['result']['notifications'][0]['title']);
    }

    public function test_gemini_summarizes_live_notifications_via_function_calling(): void
    {
        config(['services.gemini.api_key' => 'test-secret-key-xyz']);

        \Illuminate\Notifications\DatabaseNotification::create([
            'id' => (string) \Illuminate\Support\Str::uuid(),
            'type' => 'App\\Notifications\\DeveloperNotification',
            'notifiable_type' => Registration::class,
            'notifiable_id' => $this->developer->id,
            'data' => [
                'type' => 'withdrawal_approved',
                'title' => 'Withdrawal Approved',
                'message' => 'Your withdrawal WD-100 was approved.',
                'url' => '/developer/withdrawals',
            ],
            'read_at' => null,
        ]);

        Http::fake([
            '*' => Http::sequence()
                ->push([
                    'candidates' => [[
                        'content' => [
                            'parts' => [[
                                'functionCall' => [
                                    'name' => 'get_my_notifications',
                                    'args' => ['limit' => 5],
                                ],
                            ]],
                        ],
                    ]],
                ], 200)
                ->push([
                    'candidates' => [[
                        'content' => [
                            'parts' => [[
                                'text' => 'You have 1 unread notification: Withdrawal Approved — Your withdrawal WD-100 was approved.',
                            ]],
                        ],
                    ]],
                ], 200),
        ]);

        $conv = $this->actingAs($this->developer, 'test')
            ->postJson(route('ai.conversations.store'), ['title' => 'Notif Test'])
            ->assertStatus(201)
            ->json('conversation');

        $response = $this->actingAs($this->developer, 'test')
            ->postJson(route('ai.messages.store', $conv['id']), ['message' => 'Give summary of notifications in my account']);

        $response->assertOk()
            ->assertJsonPath('assistant_message.message', 'You have 1 unread notification: Withdrawal Approved — Your withdrawal WD-100 was approved.');

        $this->assertStringNotContainsString('test-secret-key-xyz', $response->getContent());
    }

    public function test_compare_projects_developer_insights_and_page_context(): void
    {
        $tools = app(MarketplaceAssistantTools::class);

        $compare = $tools->execute('compare_projects', ['project_ids' => [$this->approvedProject->id]], null, 'web', 'guest');
        $this->assertArrayHasKey('comparison', $compare['result']);
        $this->assertSame($this->approvedProject->title, $compare['result']['comparison'][0]['title']);

        $devSummary = $tools->execute('get_developer_performance_summary', [], $this->developer->id, 'test', 'developer');
        $this->assertArrayHasKey('total_projects', $devSummary['result']);
        $this->assertArrayHasKey('balance_summary', $devSummary['result']);

        $devSales = $tools->execute('get_developer_sales', [], $this->developer->id, 'test', 'developer');
        $this->assertArrayHasKey('sales', $devSales['result']);

        $buyerReviews = $tools->execute('get_buyer_reviews', [], $this->buyer->id, 'test', 'buyer');
        $this->assertArrayHasKey('reviews', $buyerReviews['result']);

        // Context-aware page_context passes approved project to Gemini
        config(['services.gemini.api_key' => 'test-secret-key-xyz']);
        Http::fake([
            '*' => Http::response([
                'candidates' => [[
                    'content' => ['parts' => [['text' => 'This project is great for your needs.']]],
                ]],
            ], 200),
        ]);

        $conv = $this->actingAs($this->buyer, 'test')
            ->postJson(route('ai.conversations.store'), ['title' => 'Context Test'])
            ->assertStatus(201)
            ->json('conversation');

        $this->actingAs($this->buyer, 'test')
            ->postJson(route('ai.messages.store', $conv['id']), [
                'message' => 'Is this project suitable for me?',
                'page_context' => [
                    'path' => '/projects/' . $this->approvedProject->slug,
                    'project_slug' => $this->approvedProject->slug,
                ],
            ])
            ->assertOk()
            ->assertJsonPath('assistant_message.message', 'This project is great for your needs.');
    }
}
