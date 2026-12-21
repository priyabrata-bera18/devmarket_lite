<?php

namespace Tests\Feature;

use App\Models\Admin;
use App\Models\Category;
use App\Models\Project;
use App\Models\ProjectDocumentation;
use App\Models\ProjectDocumentationFile;
use App\Models\ProjectDocumentationReview;
use App\Models\Registration;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class AdminDocumentationReviewTest extends TestCase
{
    use RefreshDatabase;

    protected Admin $admin;
    protected Registration $developer;
    protected Registration $buyer;
    protected Category $category;
    protected Project $project;
    protected Project $otherProject;

    protected function setUp(): void
    {
        parent::setUp();

        Storage::fake('local');

        $this->admin = Admin::create([
            'name' => 'Admin User',
            'email' => 'admin@docrev-test.com',
            'password' => bcrypt('admin123'),
        ]);

        $this->developer = Registration::create([
            'name' => 'Dev Author',
            'email' => 'dev@docrev-test.com',
            'phone' => 9800000601,
            'password' => bcrypt('secret123'),
            'role' => 'developer',
            'status' => 1,
            'country_code' => 'IN',
            'currency_code' => 'INR',
        ]);

        $this->buyer = Registration::create([
            'name' => 'Buyer User',
            'email' => 'buyer@docrev-test.com',
            'phone' => 9800000602,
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
            'title' => 'Documented App',
            'slug' => 'documented-app',
            'description' => 'Desc',
            'price' => 1999.00,
            'currency' => 'INR',
            'status' => 'pending',
        ]);

        $this->otherProject = Project::create([
            'developer_id' => $this->developer->id,
            'category_id' => $this->category->id,
            'title' => 'Empty Docs App',
            'slug' => 'empty-docs-app',
            'description' => 'Desc',
            'price' => 999.00,
            'currency' => 'INR',
            'status' => 'pending',
        ]);
    }

    public function test_admin_can_view_documentation_universal_and_legacy_and_download_files(): void
    {
        ProjectDocumentation::create([
            'project_id' => $this->project->id,
            'installation_guide' => '<p>Run npm install</p>',
            'technical_requirements' => [
                'project_type' => 'desktop_application',
                'languages' => [['name' => 'C#', 'version' => '12']],
                'frameworks' => [['name' => '.NET', 'version' => '8']],
                'hardware' => ['ram' => '8 GB'],
            ],
            'user_guide' => '<p>Open main.exe</p>',
            'setup_video_url' => 'https://www.youtube.com/watch?v=dQw4w9WgXcQ',
            'known_issues' => 'Windows 11 only',
        ]);

        $readme = ProjectDocumentationFile::create([
            'project_id' => $this->project->id,
            'file_type' => 'readme',
            'original_name' => 'README.md',
            'file_path' => "project-documentation/{$this->project->id}/readme_1.md",
            'mime_type' => 'text/markdown',
            'file_size' => 120,
        ]);
        Storage::disk('local')->put($readme->file_path, '# Readme');

        $pdf = ProjectDocumentationFile::create([
            'project_id' => $this->project->id,
            'file_type' => 'pdf',
            'original_name' => 'manual.pdf',
            'file_path' => "project-documentation/{$this->project->id}/pdf_1.pdf",
            'mime_type' => 'application/pdf',
            'file_size' => 240,
        ]);
        Storage::disk('local')->put($pdf->file_path, '%PDF-1.4');

        $res = $this->actingAs($this->admin, 'admin')
            ->get(route('admin.projects.show', $this->project->id));

        $res->assertStatus(200);
        $res->assertSee('Project Documentation Review');
        $res->assertSee('Run npm install');
        $res->assertSee('Desktop Application');
        $res->assertSee('C# 12');
        $res->assertSee('README.md');
        $res->assertSee('manual.pdf');
        $res->assertSee('Windows 11 only');

        // Download README & PDF
        $this->actingAs($this->admin, 'admin')
            ->get(route('admin.projects.documentation-files.download', [$this->project->id, $readme->id]))
            ->assertStatus(200);

        $this->actingAs($this->admin, 'admin')
            ->get(route('admin.projects.documentation-files.download', [$this->project->id, $pdf->id]))
            ->assertStatus(200);

        // Cross-project IDOR blocked
        $this->actingAs($this->admin, 'admin')
            ->get(route('admin.projects.documentation-files.download', [$this->otherProject->id, $readme->id]))
            ->assertStatus(404);

        // Empty documentation project renders safely
        $this->actingAs($this->admin, 'admin')
            ->get(route('admin.projects.show', $this->otherProject->id))
            ->assertStatus(200)
            ->assertSee('Installation guide not provided by developer.');
    }

    public function test_admin_can_save_checklist_and_feedback_and_developer_sees_it(): void
    {
        $this->actingAs($this->admin, 'admin')
            ->post(route('admin.projects.documentation-review.store', $this->project->id), [
                'review_status' => 'needs_improvement',
                'feedback' => 'Please clarify database seed command.',
                'checklist' => [
                    'install_clear' => 'needs_improvement',
                    'no_secrets' => 'verified',
                ],
            ])
            ->assertRedirect();

        $this->assertDatabaseHas('project_documentation_reviews', [
            'project_id' => $this->project->id,
            'admin_id' => $this->admin->id,
            'review_status' => 'needs_improvement',
            'feedback' => 'Please clarify database seed command.',
        ]);

        // Project status remains pending (not auto-rejected)
        $this->assertSame('pending', $this->project->fresh()->status);

        // Developer sees feedback on edit page
        $this->actingAs($this->developer, 'test')
            ->get(route('projects.edit', $this->project->id))
            ->assertStatus(200)
            ->assertSee('Please clarify database seed command.');
    }

    public function test_unauthorized_users_cannot_access_admin_documentation_review_routes(): void
    {
        $this->get(route('admin.projects.show', $this->project->id))
            ->assertRedirect(route('admin.login'));

        $this->actingAs($this->developer, 'test')
            ->post(route('admin.projects.documentation-review.store', $this->project->id), ['review_status' => 'reviewed'])
            ->assertRedirect(route('admin.login'));

        $this->actingAs($this->buyer, 'test')
            ->post(route('admin.projects.documentation-review.store', $this->project->id), ['review_status' => 'reviewed'])
            ->assertRedirect(route('admin.login'));
    }
}
