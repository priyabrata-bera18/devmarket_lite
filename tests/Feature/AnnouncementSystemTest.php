<?php

namespace Tests\Feature;

use App\Models\Admin;
use App\Models\Announcement;
use App\Models\Registration;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class AnnouncementSystemTest extends TestCase
{
    use RefreshDatabase;

    public function test_published_banner_is_visible_and_draft_expired_or_unpublished_are_hidden(): void
    {
        $admin = Admin::create([
            'name' => 'Admin',
            'email' => 'ann_admin@example.com',
            'password' => Hash::make('AdminPass123456!'),
        ]);

        // Published active banner
        $this->actingAs($admin, 'admin')->post(route('admin.notifications.send'), [
            'title' => 'Active Notice',
            'message' => 'Publicly visible banner message.',
            'type' => 'security_notice',
            'audience' => 'everyone',
            'display_location' => 'banner',
            'priority' => 'urgent',
            'status' => 'published',
            'url' => 'https://evil.example.com/phish', // should be stripped
            'is_dismissible' => 0,
        ])->assertRedirect();

        // Draft banner (hidden)
        Announcement::create([
            'title' => 'Hidden Draft',
            'message' => 'Must not appear.',
            'type' => 'general_announcement',
            'audience' => 'everyone',
            'display_location' => 'banner',
            'priority' => 'normal',
            'status' => 'draft',
        ]);

        // Expired banner (hidden)
        Announcement::create([
            'title' => 'Expired Notice',
            'message' => 'Already expired.',
            'type' => 'general_announcement',
            'audience' => 'everyone',
            'display_location' => 'banner',
            'priority' => 'normal',
            'status' => 'published',
            'expires_at' => now()->subHour(),
        ]);

        $this->get(route('legal.terms'))
            ->assertOk()
            ->assertSee('Active Notice')
            ->assertDontSee('Hidden Draft')
            ->assertDontSee('Expired Notice')
            ->assertDontSee('evil.example.com');

        // Unpublish removes it from banner
        $active = Announcement::where('title', 'Active Notice')->firstOrFail();
        $this->actingAs($admin, 'admin')->patch(route('admin.announcements.unpublish', $active->id))->assertRedirect();

        $this->get(route('legal.terms'))
            ->assertOk()
            ->assertDontSee('Active Notice');
    }

    public function test_targeted_bell_delivery_reaches_only_selected_audience(): void
    {
        $admin = Admin::create([
            'name' => 'Admin 2',
            'email' => 'ann_admin2@example.com',
            'password' => Hash::make('AdminPass123456!'),
        ]);

        $buyer = Registration::create([
            'name' => 'Buyer A',
            'email' => 'buyer_ann@example.com',
            'phone' => '9876543210',
            'password' => Hash::make('password123'),
            'role' => 'buyer',
            'status' => 'active',
        ]);

        $dev = Registration::create([
            'name' => 'Dev A',
            'email' => 'dev_ann@example.com',
            'phone' => '9876543211',
            'password' => Hash::make('password123'),
            'role' => 'developer',
            'status' => 'active',
        ]);

        $this->actingAs($admin, 'admin')->post(route('admin.notifications.send'), [
            'title' => 'Dev Only Alert',
            'message' => 'For developers only.',
            'type' => 'project_update',
            'audience' => 'developers',
            'display_location' => 'bell',
            'priority' => 'important',
            'status' => 'published',
        ])->assertRedirect();

        $this->assertEquals(0, $buyer->notifications()->count());
        $this->assertEquals(1, $dev->notifications()->count());
    }
}
