<?php

namespace Tests\Feature;

use App\Models\Admin;
use App\Models\Registration;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class AdminModulesTest extends TestCase
{
    use RefreshDatabase;

    public function test_guests_are_redirected_from_all_six_admin_modules(): void
    {
        foreach ([
            'admin.payments.index',
            'admin.reviews.index',
            'admin.messages.index',
            'admin.reports.index',
            'admin.notifications.index',
            'admin.settings.index',
        ] as $routeName) {
            $this->get(route($routeName))->assertRedirect(route('admin.login'));
        }
    }

    public function test_authenticated_admin_can_access_all_six_modules_and_send_notification(): void
    {
        $admin = Admin::create([
            'name' => 'Admin Tester',
            'email' => 'admin_modules@example.com',
            'password' => Hash::make('AdminPass123456!'),
        ]);

        $buyer = Registration::create([
            'name' => 'Buyer Tester',
            'email' => 'buyer_modules@example.com',
            'phone' => '9876543210',
            'password' => Hash::make('BuyerPass123!'),
            'role' => 'buyer',
            'status' => 'active',
        ]);

        $this->actingAs($admin, 'admin')->get(route('admin.payments.index'))->assertOk();
        $this->actingAs($admin, 'admin')->get(route('admin.reviews.index'))->assertOk();
        $this->actingAs($admin, 'admin')->get(route('admin.messages.index'))->assertOk();
        $this->actingAs($admin, 'admin')->get(route('admin.reports.index'))->assertOk();
        $this->actingAs($admin, 'admin')->get(route('admin.notifications.index'))->assertOk();
        $this->actingAs($admin, 'admin')->get(route('admin.settings.index'))->assertOk()
            ->assertDontSee('RAZORPAY_KEY_SECRET')
            ->assertDontSee('GEMINI_API_KEY');

        // Send notification to buyers
        $this->actingAs($admin, 'admin')
            ->post(route('admin.notifications.send'), [
                'title' => 'System Update',
                'message' => 'Scheduled maintenance tonight.',
                'type' => 'maintenance_notice',
                'audience' => 'buyers',
                'url' => '/projects',
            ])
            ->assertRedirect()
            ->assertSessionHas('success');

        $this->assertEquals(1, $buyer->notifications()->count());

        // CSV report export works
        $this->actingAs($admin, 'admin')
            ->get(route('admin.reports.export', ['days' => 30]))
            ->assertOk()
            ->assertHeader('content-type', 'text/csv; charset=UTF-8');
    }
}
