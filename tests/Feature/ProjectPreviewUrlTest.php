<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\Project;
use App\Models\Registration;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class ProjectPreviewUrlTest extends TestCase
{
    use RefreshDatabase;

    private Registration $developer;
    private Registration $otherDeveloper;
    private Category $category;

    protected function setUp(): void
    {
        parent::setUp();

        $this->developer = Registration::create([
            'name'     => 'Preview Dev',
            'email'    => 'previewdev@test.com',
            'phone'    => '9999900001',
            'password' => Hash::make('password'),
            'role'     => 'developer',
        ]);

        $this->otherDeveloper = Registration::create([
            'name'     => 'Other Dev',
            'email'    => 'otherdev@test.com',
            'phone'    => '9999900002',
            'password' => Hash::make('password'),
            'role'     => 'developer',
        ]);

        $this->category = Category::create([
            'name'      => 'Web Applications',
            'slug'      => 'web-applications',
            'status'    => 'approved',
            'is_active' => true,
        ]);
    }

    public function test_web_demo_url_submission(): void
    {
        $this->actingAs($this->developer, 'test')
            ->post(route('projects.store'), [
                'title'        => 'Web SaaS Demo',
                'category_id'  => $this->category->id,
                'description'  => 'Web SaaS description.',
                'price'        => 1200,
                'currency'     => 'INR',
                'preview_type' => 'web_demo',
                'demo_url'     => 'https://demo.example.com',
            ])
            ->assertRedirect();

        $this->assertDatabaseHas('projects', [
            'title'        => 'Web SaaS Demo',
            'preview_type' => 'web_demo',
            'demo_url'     => 'https://demo.example.com',
        ]);
    }

    public function test_android_and_ios_preview_urls(): void
    {
        $this->actingAs($this->developer, 'test')
            ->post(route('projects.store'), [
                'title'        => 'Android App',
                'category_id'  => $this->category->id,
                'description'  => 'Android app.',
                'price'        => 999,
                'currency'     => 'INR',
                'preview_type' => 'android_demo',
                'demo_url'     => 'https://play.google.com/store/apps/details?id=com.example.app',
            ])
            ->assertRedirect();

        $this->actingAs($this->developer, 'test')
            ->post(route('projects.store'), [
                'title'        => 'iOS App',
                'category_id'  => $this->category->id,
                'description'  => 'iOS app.',
                'price'        => 1499,
                'currency'     => 'INR',
                'preview_type' => 'ios_demo',
                'demo_url'     => 'https://testflight.apple.com/join/abcdef',
            ])
            ->assertRedirect();

        $this->assertDatabaseHas('projects', ['title' => 'Android App', 'preview_type' => 'android_demo']);
        $this->assertDatabaseHas('projects', ['title' => 'iOS App', 'preview_type' => 'ios_demo']);
    }

    public function test_api_documentation_url(): void
    {
        $this->actingAs($this->developer, 'test')
            ->post(route('projects.store'), [
                'title'        => 'REST API Service',
                'category_id'  => $this->category->id,
                'description'  => 'API service.',
                'price'        => 800,
                'currency'     => 'INR',
                'preview_type' => 'api_docs',
                'demo_url'     => 'https://api.example.com/swagger',
            ])
            ->assertRedirect();

        $this->assertDatabaseHas('projects', [
            'title'        => 'REST API Service',
            'preview_type' => 'api_docs',
            'demo_url'     => 'https://api.example.com/swagger',
        ]);
    }

    public function test_optional_empty_demo_url_is_accepted(): void
    {
        $this->actingAs($this->developer, 'test')
            ->post(route('projects.store'), [
                'title'       => 'No Demo Project',
                'category_id' => $this->category->id,
                'description' => 'No demo needed.',
                'price'       => 500,
                'currency'    => 'INR',
            ])
            ->assertRedirect();

        $this->assertDatabaseHas('projects', [
            'title'        => 'No Demo Project',
            'preview_type' => null,
            'demo_url'     => null,
        ]);
    }

    public function test_invalid_and_dangerous_urls_are_rejected(): void
    {
        foreach (['javascript:alert(1)', 'data:text/html,<script>alert(1)</script>', 'not-a-valid-url'] as $badUrl) {
            $this->actingAs($this->developer, 'test')
                ->post(route('projects.store'), [
                    'title'       => 'Bad URL Project',
                    'category_id' => $this->category->id,
                    'description' => 'Bad URL.',
                    'price'       => 500,
                    'currency'    => 'INR',
                    'demo_url'    => $badUrl,
                ])
                ->assertSessionHasErrors('demo_url');
        }
    }

    public function test_existing_project_demo_url_backward_compatibility(): void
    {
        $project = Project::create([
            'developer_id' => $this->developer->id,
            'category_id'  => $this->category->id,
            'title'        => 'Legacy Project',
            'slug'         => 'legacy-project',
            'description'  => 'Legacy description.',
            'price'        => 1000,
            'status'       => 'approved',
            'demo_url'     => 'https://legacy-demo.example.com',
            'preview_type' => null,
        ]);

        $this->get(route('project.show', $project->slug))
            ->assertStatus(200)
            ->assertSee('https://legacy-demo.example.com')
            ->assertSee('Preview / Demo');
    }

    public function test_developer_can_edit_preview_type_and_url(): void
    {
        $project = Project::create([
            'developer_id' => $this->developer->id,
            'category_id'  => $this->category->id,
            'title'        => 'Editable Project',
            'slug'         => 'editable-project',
            'description'  => 'Initial description.',
            'price'        => 1000,
            'status'       => 'approved',
            'demo_url'     => 'https://old.example.com',
            'preview_type' => 'web_demo',
        ]);

        $this->actingAs($this->developer, 'test')
            ->put(route('projects.update', $project->id), [
                'title'        => 'Editable Project',
                'category_id'  => $this->category->id,
                'description'  => 'Updated description.',
                'price'        => 1000,
                'currency'     => 'INR',
                'preview_type' => 'game_demo',
                'demo_url'     => 'https://gameplay.example.com/trailer',
            ])
            ->assertRedirect();

        $this->assertDatabaseHas('projects', [
            'id'           => $project->id,
            'preview_type' => 'game_demo',
            'demo_url'     => 'https://gameplay.example.com/trailer',
        ]);
    }

    public function test_buyer_sees_preview_button_only_when_url_exists(): void
    {
        $withUrl = Project::create([
            'developer_id' => $this->developer->id,
            'category_id'  => $this->category->id,
            'title'        => 'With Preview URL',
            'slug'         => 'with-preview-url',
            'description'  => 'Has preview.',
            'price'        => 1000,
            'status'       => 'approved',
            'preview_type' => 'android_demo',
            'demo_url'     => 'https://play.google.com/store/apps/details?id=com.demo',
        ]);

        $withoutUrl = Project::create([
            'developer_id' => $this->developer->id,
            'category_id'  => $this->category->id,
            'title'        => 'Without Preview URL',
            'slug'         => 'without-preview-url',
            'description'  => 'No preview.',
            'price'        => 1000,
            'status'       => 'approved',
            'preview_type' => null,
            'demo_url'     => null,
        ]);

        $this->get(route('project.show', $withUrl->slug))
            ->assertStatus(200)
            ->assertSee('Android App Demo')
            ->assertSee('https://play.google.com/store/apps/details?id=com.demo');

        $this->get(route('project.show', $withoutUrl->slug))
            ->assertStatus(200)
            ->assertDontSee('dm-pdp-cta-secondary');
    }

    public function test_unauthorized_developer_cannot_modify_another_developers_project(): void
    {
        $project = Project::create([
            'developer_id' => $this->developer->id,
            'category_id'  => $this->category->id,
            'title'        => 'Protected Project',
            'slug'         => 'protected-project',
            'description'  => 'Protected.',
            'price'        => 1000,
            'status'       => 'approved',
            'preview_type' => 'web_demo',
            'demo_url'     => 'https://protected.example.com',
        ]);

        $this->actingAs($this->otherDeveloper, 'test')
            ->put(route('projects.update', $project->id), [
                'title'        => 'Hacked',
                'category_id'  => $this->category->id,
                'description'  => 'Hacked.',
                'price'        => 1000,
                'currency'     => 'INR',
                'preview_type' => 'web_demo',
                'demo_url'     => 'https://evil.example.com',
            ])
            ->assertStatus(403);

        $this->assertDatabaseHas('projects', [
            'id'       => $project->id,
            'demo_url' => 'https://protected.example.com',
        ]);
    }
}
