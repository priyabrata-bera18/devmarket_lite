<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class LegalPagesTest extends TestCase
{
    use RefreshDatabase;
    public function test_terms_of_service_page_loads_for_guests(): void
    {
        $response = $this->get(route('legal.terms'));

        $response->assertOk()
            ->assertSee('Terms of Service')
            ->assertSee('Table of Contents')
            ->assertSee('1. Introduction and Acceptance of Terms')
            ->assertSee('17. Contact Information')
            ->assertSee(route('legal.privacy'), false);
    }

    public function test_privacy_policy_page_loads_for_guests(): void
    {
        $response = $this->get(route('legal.privacy'));

        $response->assertOk()
            ->assertSee('Privacy Policy')
            ->assertSee('Table of Contents')
            ->assertSee('Razorpay')
            ->assertSee('Backblaze B2')
            ->assertSee('Google OAuth')
            ->assertSee('Google Gemini API');
    }

    public function test_footer_links_point_to_legal_routes_without_placeholders(): void
    {
        $response = $this->get(route('legal.terms'));

        $response->assertOk()
            ->assertSee('href="' . route('legal.terms') . '"', false)
            ->assertSee('href="' . route('legal.privacy') . '"', false)
            ->assertDontSee('RAZORPAY_KEY_SECRET')
            ->assertDontSee('GEMINI_API_KEY')
            ->assertDontSee('B2_APPLICATION_KEY');
    }
}
