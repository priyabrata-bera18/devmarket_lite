<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\Project;
use App\Models\Registration;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Tests\TestCase;

class ProjectThumbnailTest extends TestCase
{
    use RefreshDatabase;

    protected Registration $developer;
    protected Category $category;

    protected function setUp(): void
    {
        parent::setUp();

        $this->developer = Registration::create([
            'name' => 'John Developer',
            'email' => 'dev@example.com',
            'phone' => '1234567890',
            'role' => 'developer',
            'country' => 'India',
            'currency' => 'INR',
            'status' => 'approved',
        ]);

        $this->category = Category::create([
            'name' => 'Web Development',
            'slug' => 'web-development',
            'description' => 'Web apps and templates',
            'status' => 'approved',
        ]);
    }

    /** Helper to create a valid binary PNG file without needing the GD extension */
    protected function createFakePng(string $filename, int $kilobytes = 10): UploadedFile
    {
        $tempPath = tempnam(sys_get_temp_dir(), 'test_png_');
        // Standard 1x1 valid PNG header bytes
        $png1x1 = base64_decode('iVBORw0KGgoAAAANSUhEUgAAAAEAAAABCAYAAAAfFcSJAAAADUlEQVR42mNk+M9QDwADhgGAWjR9awAAAABJRU5ErkJggg==');
        
        $content = $png1x1;
        if ($kilobytes * 1024 > strlen($content)) {
            $content .= str_repeat("\0", ($kilobytes * 1024) - strlen($content));
        }
        file_put_contents($tempPath, $content);

        return new UploadedFile(
            $tempPath,
            $filename,
            'image/png',
            null,
            true // test mode
        );
    }

    /** 1. Verify the Project model accepts thumbnail in fillable */
    public function test_project_model_fillable_accepts_thumbnail(): void
    {
        $project = new Project();
        $this->assertContains('thumbnail', $project->getFillable());
        $this->assertNotContains('project_image', $project->getFillable());
    }

    /** 2. Verify the Create Project form renders the correct input name */
    public function test_create_project_form_submits_correct_input_name(): void
    {
        $response = $this->actingAs($this->developer, 'test')->get(route('projects.create'));
        $response->assertStatus(200);
        $response->assertSee('name="thumbnail"', false);
        $response->assertDontSee('name="project_image"', false);
    }

    /** 3 & 4. Verify controller stores uploaded image path in thumbnail and image exists in directory */
    public function test_controller_stores_uploaded_image_in_thumbnail_and_file_exists(): void
    {
        $fakeImage = $this->createFakePng('test_thumb.png', 50);

        $response = $this->actingAs($this->developer, 'test')->post(route('projects.store'), [
            'title' => 'E-Commerce Platform Pro',
            'category_id' => $this->category->id,
            'description' => 'A robust e-commerce suite built on Laravel.',
            'price' => 49.99,
            'currency' => 'USD',
            'thumbnail' => $fakeImage,
            'demo_url' => 'https://demo.example.com',
        ]);

        $response->assertRedirect(route('developer.projects.index'));
        $response->assertSessionHas('success');

        $project = Project::where('title', 'E-Commerce Platform Pro')->first();
        $this->assertNotNull($project);
        $this->assertNotNull($project->thumbnail);

        $savedFilePath = public_path('uploads/projects/' . $project->thumbnail);
        $this->assertFileExists($savedFilePath);

        // Clean up uploaded test file
        if (is_file($savedFilePath)) {
            @unlink($savedFilePath);
        }
    }

    /** 5. Verify the developer project card displays the thumbnail */
    public function test_developer_project_card_displays_thumbnail(): void
    {
        $project = Project::create([
            'developer_id' => $this->developer->id,
            'category_id' => $this->category->id,
            'title' => 'Dev Project With Thumb',
            'slug' => 'dev-project-with-thumb',
            'description' => 'Test description',
            'price' => 19.99,
            'currency' => 'USD',
            'thumbnail' => 'sample_thumb.png',
            'status' => 'pending',
        ]);

        $response = $this->actingAs($this->developer, 'test')->get(route('developer.projects.index'));
        $response->assertStatus(200);
        $response->assertSee('sample_thumb.png');
    }

    /** 6. Verify the public project card displays thumbnail after approval */
    public function test_public_project_card_displays_thumbnail_after_approval(): void
    {
        $project = Project::create([
            'developer_id' => $this->developer->id,
            'category_id' => $this->category->id,
            'title' => 'Public Approved Project',
            'slug' => 'public-approved-project',
            'description' => 'Test description',
            'price' => 29.99,
            'currency' => 'USD',
            'thumbnail' => 'public_sample_thumb.png',
            'status' => 'approved',
        ]);

        $response = $this->get(route('projects.index'));
        $response->assertStatus(200);
        $response->assertSee('public_sample_thumb.png');
    }

    /** 7. Verify a project without an optional image behaves correctly */
    public function test_project_without_optional_image_behaves_correctly(): void
    {
        $response = $this->actingAs($this->developer, 'test')->post(route('projects.store'), [
            'title' => 'No Image Project',
            'category_id' => $this->category->id,
            'description' => 'Project without thumbnail asset.',
            'price' => 15.00,
            'currency' => 'INR',
            'demo_url' => 'https://example.com/no-image',
        ]);

        $response->assertRedirect(route('developer.projects.index'));
        $project = Project::where('title', 'No Image Project')->first();
        $this->assertNotNull($project);
        $this->assertNull($project->thumbnail);
    }

    /** 8. Verify invalid image types and oversized images are rejected */
    public function test_invalid_image_types_and_oversized_images_rejected(): void
    {
        // Test invalid extension (e.g. txt / pdf file)
        $invalidFile = UploadedFile::fake()->create('document.pdf', 100, 'application/pdf');

        $response = $this->actingAs($this->developer, 'test')->post(route('projects.store'), [
            'title' => 'Invalid File Project',
            'category_id' => $this->category->id,
            'description' => 'Test description',
            'price' => 10.00,
            'currency' => 'INR',
            'thumbnail' => $invalidFile,
        ]);

        $response->assertSessionHasErrors('thumbnail');

        // Test oversized file (> 5MB = 5120KB)
        $oversizedFile = $this->createFakePng('huge.png', 5500);

        $response2 = $this->actingAs($this->developer, 'test')->post(route('projects.store'), [
            'title' => 'Oversized File Project',
            'category_id' => $this->category->id,
            'description' => 'Test description',
            'price' => 10.00,
            'currency' => 'INR',
            'thumbnail' => $oversizedFile,
        ]);

        $response2->assertSessionHasErrors('thumbnail');
    }

    /** 9. Verify database failure does not leave an orphaned newly uploaded image */
    public function test_database_failure_does_not_leave_orphaned_image(): void
    {
        $fakeImage = $this->createFakePng('failure_thumb.png', 30);

        // Force a database error by listening to creating
        Project::creating(function ($project) {
            if ($project->title === 'Fail Trigger Project') {
                throw new \Exception('Simulated database write failure');
            }
        });

        $uploadDir = public_path('uploads/projects');
        $filesBefore = is_dir($uploadDir) ? scandir($uploadDir) : [];

        try {
            $this->actingAs($this->developer, 'test')->post(route('projects.store'), [
                'title' => 'Fail Trigger Project',
                'category_id' => $this->category->id,
                'description' => 'Testing transaction rollback cleanup',
                'price' => 10.00,
                'currency' => 'INR',
                'thumbnail' => $fakeImage,
            ]);
        } catch (\Throwable $e) {
            // Expected exception
        }

        $filesAfter = is_dir($uploadDir) ? scandir($uploadDir) : [];
        $newFiles = array_diff($filesAfter, $filesBefore);

        $this->assertEmpty($newFiles, 'No orphaned image file should exist after database failure.');
        $this->assertDatabaseMissing('projects', ['title' => 'Fail Trigger Project']);
    }

    /** 10. Verify successful submission redirects to developer.projects.index with awaiting approval message */
    public function test_successful_submission_redirects_to_developer_projects_index(): void
    {
        $response = $this->actingAs($this->developer, 'test')->post(route('projects.store'), [
            'title' => 'Submission Redirection Test Project',
            'category_id' => $this->category->id,
            'description' => 'Testing redirect route and flash message.',
            'price' => 25.00,
            'currency' => 'USD',
        ]);

        $response->assertRedirect(route('developer.projects.index'));
        $response->assertSessionHas('success', 'Project submitted successfully and is waiting for admin approval.');
    }
}
