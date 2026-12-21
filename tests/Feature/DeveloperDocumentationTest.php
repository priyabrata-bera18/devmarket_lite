<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\Project;
use App\Models\ProjectDocumentation;
use App\Models\ProjectDocumentationFile;
use App\Models\Registration;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class DeveloperDocumentationTest extends TestCase
{
    use RefreshDatabase;

    protected Registration $developer;
    protected Registration $otherDeveloper;
    protected Registration $buyer;
    protected Category $category;

    protected function setUp(): void
    {
        parent::setUp();

        Storage::fake('local');

        $this->developer = Registration::create([
            'name' => 'Dev Author',
            'email' => 'dev@doc-test.com',
            'phone' => 9800000501,
            'password' => bcrypt('secret123'),
            'role' => 'developer',
            'status' => 1,
            'country_code' => 'IN',
            'currency_code' => 'INR',
        ]);

        $this->otherDeveloper = Registration::create([
            'name' => 'Other Dev',
            'email' => 'otherdev@doc-test.com',
            'phone' => 9800000502,
            'password' => bcrypt('secret123'),
            'role' => 'developer',
            'status' => 1,
            'country_code' => 'IN',
            'currency_code' => 'INR',
        ]);

        $this->buyer = Registration::create([
            'name' => 'Buyer User',
            'email' => 'buyer@doc-test.com',
            'phone' => 9800000503,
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
    }

    public function test_developer_can_create_project_with_full_documentation_and_files(): void
    {
        $readme = UploadedFile::fake()->createWithContent('README.md', "# Setup\nRun composer install.");
        $pdf = UploadedFile::fake()->create('guide.pdf', 200, 'application/pdf');
        $shot = UploadedFile::fake()->createWithContent(
            'step1.png',
            base64_decode('iVBORw0KGgoAAAANSUhEUgAAAAEAAAABCAQAAAC1HAwCAAAAC0lEQVR42mNk+A8AAQUBAScY42YAAAAASUVORK5CYII=')
        );

        $response = $this->actingAs($this->developer, 'test')->post(route('projects.store'), [
            'category_id' => $this->category->id,
            'title' => 'Documented SaaS Kit',
            'description' => 'Complete SaaS starter.',
            'price' => 2499,
            'currency' => 'INR',
            'doc_installation_guide' => '<p>Run <code>composer install</code></p><script>alert("xss")</script>',
            'doc_user_guide' => '<p>Login to admin panel.</p>',
            'doc_known_issues' => 'Requires PHP 8.2+',
            'doc_setup_video_url' => 'https://www.youtube.com/watch?v=dQw4w9WgXcQ',
            'doc_tech_req' => [
                'language' => 'PHP',
                'framework' => 'Laravel',
                'framework_version' => '12.x',
                'php_version' => '8.2+',
                'database' => 'MySQL 8.0',
                'composer_required' => '1',
            ],
            'doc_readme_file' => $readme,
            'doc_pdf_file' => $pdf,
            'doc_screenshots' => [$shot],
        ]);

        $response->assertRedirect();

        $project = Project::where('title', 'Documented SaaS Kit')->firstOrFail();
        $doc = ProjectDocumentation::where('project_id', $project->id)->firstOrFail();

        $this->assertStringNotContainsString('<script>', (string) $doc->installation_guide);
        $this->assertStringContainsString('composer install', (string) $doc->installation_guide);
        $this->assertSame('PHP', $doc->technical_requirements['language']);
        $this->assertTrue($doc->technical_requirements['composer_required']);
        $this->assertSame('https://www.youtube.com/watch?v=dQw4w9WgXcQ', $doc->setup_video_url);

        $this->assertSame(3, ProjectDocumentationFile::where('project_id', $project->id)->count());

        $readmeRecord = ProjectDocumentationFile::where('project_id', $project->id)
            ->where('file_type', 'readme')
            ->firstOrFail();
        Storage::disk('local')->assertExists($readmeRecord->file_path);

        // Owning developer can download private documentation file
        $this->actingAs($this->developer, 'test')
            ->get(route('developer.projects.documentation-files.download', [$project->id, $readmeRecord->id]))
            ->assertStatus(200);

        // Another developer or buyer cannot download it
        $this->actingAs($this->otherDeveloper, 'test')
            ->get(route('developer.projects.documentation-files.download', [$project->id, $readmeRecord->id]))
            ->assertStatus(403);

        $this->actingAs($this->buyer, 'test')
            ->get(route('developer.projects.documentation-files.download', [$project->id, $readmeRecord->id]))
            ->assertStatus(403);
    }

    public function test_developer_can_update_documentation_and_preserve_existing_when_omitted(): void
    {
        $project = Project::create([
            'developer_id' => $this->developer->id,
            'category_id' => $this->category->id,
            'title' => 'Updatable Project',
            'slug' => 'updatable-project',
            'description' => 'Initial description',
            'price' => 1500,
            'currency' => 'INR',
            'status' => 'pending',
        ]);

        ProjectDocumentation::create([
            'project_id' => $project->id,
            'installation_guide' => 'Original install guide',
            'technical_requirements' => ['language' => 'Python', 'framework' => 'Django'],
        ]);

        $this->actingAs($this->developer, 'test')->put(route('projects.update', $project->id), [
            'category_id' => $this->category->id,
            'title' => 'Updatable Project',
            'description' => 'Updated description',
            'price' => 1500,
            'currency' => 'INR',
        ])->assertRedirect();

        $doc = $project->documentation()->firstOrFail();
        $this->assertSame('Original install guide', $doc->installation_guide);
        $this->assertSame('Python', $doc->technical_requirements['language']);
    }

    public function test_invalid_video_url_and_invalid_files_are_rejected(): void
    {
        $badExe = UploadedFile::fake()->create('malware.exe', 100, 'application/x-msdownload');

        $this->actingAs($this->developer, 'test')
            ->post(route('projects.store'), [
                'category_id' => $this->category->id,
                'title' => 'Bad Docs Project',
                'description' => 'Desc',
                'price' => 500,
                'currency' => 'INR',
                'doc_setup_video_url' => 'https://evil-site.example.com/payload.mp4',
                'doc_pdf_file' => $badExe,
                'doc_readme_file' => $badExe,
            ])
            ->assertSessionHasErrors(['doc_setup_video_url', 'doc_pdf_file', 'doc_readme_file']);
    }

    public function test_buyer_and_guest_cannot_create_project_with_documentation(): void
    {
        $this->post(route('projects.store'), ['title' => 'Guest'])
            ->assertRedirect(route('login'));

        $this->actingAs($this->buyer, 'test')
            ->post(route('projects.store'), ['title' => 'Buyer'])
            ->assertStatus(403);

        $this->assertSame(0, Project::count());
    }

    public function test_universal_requirements_support_desktop_game_mobile_and_multiple_stacks(): void
    {
        $this->actingAs($this->developer, 'test')->post(route('projects.store'), [
            'category_id' => $this->category->id,
            'title' => '3D Unity Game',
            'description' => 'Cross-platform game.',
            'price' => 3999,
            'currency' => 'INR',
            'doc_tech_req' => [
                'project_type' => 'game_project',
                'languages' => [
                    ['name' => 'C#', 'version' => '12'],
                    ['name' => 'HLSL', 'version' => '5.0'],
                ],
                'frameworks' => [
                    ['name' => 'Unity', 'version' => '2022.3 LTS'],
                ],
                'runtime' => [
                    'platforms' => 'Windows, macOS',
                ],
                'hardware' => [
                    'ram' => '8 GB',
                    'gpu' => 'DirectX 11',
                ],
                'other_requirements' => ['<script>bad</script>Steamworks SDK'],
            ],
        ])->assertRedirect();

        $project = Project::where('title', '3D Unity Game')->firstOrFail();
        $req = $project->documentation->technical_requirements;

        $this->assertSame('game_project', $req['project_type']);
        $this->assertCount(2, $req['languages']);
        $this->assertSame('Unity', $req['frameworks'][0]['name']);
        $this->assertSame('DirectX 11', $req['hardware']['gpu']);
        $this->assertStringNotContainsString('<script>', $req['other_requirements'][0]);
    }

    public function test_invalid_project_type_is_rejected(): void
    {
        $this->actingAs($this->developer, 'test')->post(route('projects.store'), [
            'category_id' => $this->category->id,
            'title' => 'Invalid Type App',
            'description' => 'Desc',
            'price' => 500,
            'currency' => 'INR',
            'doc_tech_req' => [
                'project_type' => 'invalid_type_xyz',
            ],
        ])->assertSessionHasErrors('doc_tech_req.project_type');
    }

    public function test_project_creation_succeeds_without_any_documentation_or_project_type(): void
    {
        $this->actingAs($this->developer, 'test')->post(route('projects.store'), [
            'category_id' => $this->category->id,
            'title' => 'Minimal No-Docs Project',
            'description' => 'Works without documentation.',
            'price' => 999,
            'currency' => 'INR',
            'doc_tech_req' => [
                'project_type' => '',
            ],
        ])->assertRedirect();

        $this->assertDatabaseHas('projects', ['title' => 'Minimal No-Docs Project']);
    }

    public function test_more_than_8_documentation_screenshots_are_rejected(): void
    {
        $png = base64_decode('iVBORw0KGgoAAAANSUhEUgAAAAEAAAABCAQAAAC1HAwCAAAAC0lEQVR42mNk+A8AAQUBAScY42YAAAAASUVORK5CYII=');
        $shots = [];
        for ($i = 1; $i <= 9; $i++) {
            $shots[] = UploadedFile::fake()->createWithContent("shot{$i}.png", $png);
        }

        $this->actingAs($this->developer, 'test')->post(route('projects.store'), [
            'category_id' => $this->category->id,
            'title' => 'Too Many Shots',
            'description' => 'Desc',
            'price' => 500,
            'currency' => 'INR',
            'doc_screenshots' => $shots,
        ])->assertSessionHasErrors('doc_screenshots');
    }

    public function test_removing_existing_video_url_and_screenshots_on_edit(): void
    {
        $project = Project::create([
            'developer_id' => $this->developer->id,
            'category_id' => $this->category->id,
            'title' => 'Edit Docs Project',
            'slug' => 'edit-docs-project',
            'description' => 'Desc',
            'price' => 1000,
            'currency' => 'INR',
            'status' => 'pending',
        ]);

        ProjectDocumentation::create([
            'project_id' => $project->id,
            'setup_video_url' => 'https://www.youtube.com/watch?v=dQw4w9WgXcQ',
        ]);

        $shot = ProjectDocumentationFile::create([
            'project_id' => $project->id,
            'file_type' => 'screenshot',
            'original_name' => 'old.png',
            'file_path' => "project-documentation/{$project->id}/old.png",
            'mime_type' => 'image/png',
            'file_size' => 100,
        ]);
        Storage::disk('local')->put($shot->file_path, 'img');

        $this->actingAs($this->developer, 'test')->put(route('projects.update', $project->id), [
            'category_id' => $this->category->id,
            'title' => 'Edit Docs Project',
            'description' => 'Desc',
            'price' => 1000,
            'currency' => 'INR',
            'doc_setup_video_url' => '',
            'remove_doc_screenshots' => [$shot->id],
        ])->assertRedirect();

        $this->assertNull($project->documentation()->first()->setup_video_url);
        $this->assertSame(0, $project->documentationFiles()->count());
        Storage::disk('local')->assertMissing($shot->file_path);
    }
}
