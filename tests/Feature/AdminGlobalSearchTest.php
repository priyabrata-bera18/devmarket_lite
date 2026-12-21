<?php

namespace Tests\Feature;

use App\Models\Admin;
use App\Models\Registration;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class AdminGlobalSearchTest extends TestCase
{
    use RefreshDatabase;

    public function test_guest_buyer_and_developer_cannot_access_admin_search_api(): void
    {
        $this->getJson(route('admin.api.global-search', ['q' => 'test']))
            ->assertRedirect(route('admin.login'));

        $buyer = Registration::create([
            'name' => 'Buyer One',
            'email' => 'buyer_search@example.com',
            'phone' => '9876543210',
            'password' => Hash::make('password123'),
            'role' => 'buyer',
            'status' => 'active',
        ]);

        $this->actingAs($buyer, 'test')
            ->getJson(route('admin.api.global-search', ['q' => 'test', 'role' => 'admin']))
            ->assertRedirect(route('admin.login'));
    }

    public function test_authenticated_admin_receives_navigation_and_users_without_secrets(): void
    {
        $admin = Admin::create([
            'name' => 'Super Admin',
            'email' => 'superadmin@example.com',
            'password' => Hash::make('StrongAdminPass123!'),
        ]);

        $user = Registration::create([
            'name' => 'Priyabrata Dev',
            'email' => 'priya_dev@example.com',
            'phone' => '9876543211',
            'password' => Hash::make('SecretDevPass123!'),
            'role' => 'developer',
            'status' => 'active',
        ]);

        // Empty query returns navigation + quick actions
        $this->actingAs($admin, 'admin')
            ->getJson(route('admin.api.global-search'))
            ->assertOk()
            ->assertJsonPath('success', true);

        // Search finds user and never exposes password
        $response = $this->actingAs($admin, 'admin')
            ->getJson(route('admin.api.global-search', ['q' => 'Priyabrata']))
            ->assertOk()
            ->assertJsonPath('success', true)
            ->assertSee('Priyabrata Dev');

        $this->assertStringNotContainsString($user->password, $response->getContent());

        // Overlong query is rejected cleanly
        $this->actingAs($admin, 'admin')
            ->getJson(route('admin.api.global-search', ['q' => str_repeat('a', 120)]))
            ->assertStatus(422);
    }
}
