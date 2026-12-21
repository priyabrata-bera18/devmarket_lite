<?php

namespace Tests\Feature;

use App\Models\Admin;
use App\Models\Conversation;
use App\Models\Message;
use App\Models\Registration;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class BuyerDashboardTest extends TestCase
{
    use RefreshDatabase;

    protected Registration $buyer;
    protected Registration $otherBuyer;
    protected Registration $developer;
    protected Admin $admin;

    protected function setUp(): void
    {
        parent::setUp();

        $this->buyer = Registration::create([
            'name' => 'Buyer One',
            'email' => 'buyer1_' . uniqid() . '@example.com',
            'phone' => '1234567890',
            'password' => Hash::make('password'),
            'role' => 'buyer',
            'status' => 'active',
            'currency_code' => 'USD',
        ]);

        $this->otherBuyer = Registration::create([
            'name' => 'Buyer Two',
            'email' => 'buyer2_' . uniqid() . '@example.com',
            'phone' => '1234567891',
            'password' => Hash::make('password'),
            'role' => 'buyer',
            'status' => 'active',
        ]);

        $this->developer = Registration::create([
            'name' => 'Dev One',
            'email' => 'dev1_' . uniqid() . '@example.com',
            'phone' => '1234567892',
            'password' => Hash::make('password'),
            'role' => 'developer',
            'status' => 'active',
        ]);

        $this->admin = Admin::create([
            'name' => 'Admin User',
            'email' => 'admin_' . uniqid() . '@example.com',
            'password' => Hash::make('password'),
        ]);
    }

    public function test_guest_cannot_access_buyer_dashboard(): void
    {
        $response = $this->get(route('buyer.dashboard'));
        $response->assertRedirect(route('login'));
    }

    public function test_developer_cannot_access_buyer_dashboard(): void
    {
        $response = $this->actingAs($this->developer, 'test')->get(route('buyer.dashboard'));
        $response->assertStatus(403);
    }

    public function test_admin_cannot_access_buyer_dashboard(): void
    {
        $response = $this->actingAs($this->admin, 'admin')->get(route('buyer.dashboard'));
        $response->assertRedirect(route('login'));
    }

    public function test_buyer_cannot_access_developer_dashboard(): void
    {
        $response = $this->actingAs($this->buyer, 'test')->get(route('developer.dashboard'));
        $response->assertStatus(403);
    }

    public function test_buyer_can_access_buyer_dashboard_and_sees_profile_and_empty_states(): void
    {
        $response = $this->actingAs($this->buyer, 'test')->get(route('buyer.dashboard'));
        $response->assertOk();
        $response->assertSee('Buyer Dashboard');
        $response->assertSee('Welcome back,');
        $response->assertSee($this->buyer->name);
        $response->assertSee($this->buyer->email);
        $response->assertSee('USD');
        $response->assertSee("You haven't purchased any projects yet.", false);
        $response->assertSee(route('buyer.dashboard'));
    }

    public function test_buyer_sees_only_own_conversations_and_unread_messages(): void
    {
        $conv = Conversation::create([
            'buyer_id' => $this->buyer->id,
            'developer_id' => $this->developer->id,
        ]);

        Message::create([
            'conversation_id' => $conv->id,
            'sender_id' => $this->developer->id,
            'recipient_id' => $this->buyer->id,
            'body' => 'Hello Buyer One, here is your update.',
            'is_read' => false,
        ]);

        $otherConv = Conversation::create([
            'buyer_id' => $this->otherBuyer->id,
            'developer_id' => $this->developer->id,
        ]);

        Message::create([
            'conversation_id' => $otherConv->id,
            'sender_id' => $this->developer->id,
            'recipient_id' => $this->otherBuyer->id,
            'body' => 'Secret message for Buyer Two only.',
            'is_read' => false,
        ]);

        $response = $this->actingAs($this->buyer, 'test')->get(route('buyer.dashboard'));
        $response->assertOk();
        $response->assertSee('Hello Buyer One, here is your update.');
        $response->assertDontSee('Secret message for Buyer Two only.');
    }
}
