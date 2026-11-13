<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\Project;
use App\Models\Registration;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ProjectThumbnailFullSuiteTest extends TestCase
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
    protected function createFakePng(string $filename, int $kilobytes = 10): \Illuminate\Http\UploadedFile
    {
        $tempPath = tempnam(sys_get_temp_dir(), 'test_png_');
        $png1x1 = base64_decode('iVBORw0KGgoAAAANSUhEUgAAAAEAAAABCAYAAAAfFcSJAAAADUlEQVR42mNk+M9QDwADhgGAWjR9awAAAABJRU5ErkJggg==');
        
        $content = $png1x1;
        if ($kilobytes * 1024 > strlen($content)) {
            $content .= str_repeat("\0", ($kilobytes * 1024) - strlen($content));
        }
        file_put_contents($tempPath, $content);

        return new \Illuminate\Http\UploadedFile(
            $tempPath,
            $filename,
            'image/png',
            null,
            true
        );
    }

    /** 1. Verify the Project model accepts thumbnail */
    public function test_1_verify_project_model_accepts_thumbnail(): void
    {
        $project = new Project();
        $this->assertContains('thumbnail', $project->getFillable());
        $this->assertNotContains('project_image', $project->getFillable());
    }

    /** 2. Verify the Create Project form submits the correct input name */
    public function test_2_verify_create_project_form_submits_correct_input_name(): void
    {
        $response = $this->actingAs($this->developer, 'test')->get(route('projects.create'));
        $response->assertStatus(200);
        $response->assertSee('name="thumbnail"', false);
        $response->assertDontSee('name="project_image"', false);
    }

    /** 3. Verify the controller stores the uploaded image path in thumbnail */
    public function test_3_verify_controller_stores_uploaded_image_path_in_thumbnail(): void
    {
        $fakeImage = $this->createFakePng('thumb3.png', 20);

        $response = $this->actingAs($this->developer, 'test')->post(route('projects.store'), [
            'title' => 'Project 3 Storage Test',
            'category_id' => $this->category->id,
            'description' => 'Testing image storage column.',
            'price' => 10.00,
            'currency' => 'USD',
            'thumbnail' => $fakeImage,
        ]);

        $response->assertRedirect(route('developer.projects.index'));
        $project = Project::where('title', 'Project 3 Storage Test')->first();
        $this->assertNotNull($project);
        $this->assertNotNull($project->thumbnail);
        $this->assertFalse(isset($project->project_image));

        // Clean up file
        $path = public_path('uploads/projects/' . $project->thumbnail);
        if (is_file($path)) {
            @unlink($path);
        }
    }

    /** 4. Verify the image exists in the expected upload directory */
    public function test_4_verify_image_exists_in_expected_upload_directory(): void
    {
        $fakeImage = $this->createFakePng('thumb4.png', 30);

        $this->actingAs($this->developer, 'test')->post(route('projects.store'), [
            'title' => 'Project 4 Directory Test',
            'category_id' => $this->category->id,
            'description' => 'Testing disk directory verification.',
            'price' => 20.00,
            'currency' => 'INR',
            'thumbnail' => $fakeImage,
        ]);

        $project = Project::where('title', 'Project 4 Directory Test')->first();
        $filePath = public_path('uploads/projects/' . $project->thumbnail);
        $this->assertFileExists($filePath);

        if (is_file($filePath)) {
            @unlink($filePath);
        }
    }

    /** 5. Verify the developer project card displays the thumbnail */
    public function test_5_verify_developer_project_card_displays_thumbnail(): void
    {
        $project = Project::create([
            'developer_id' => $this->developer->id,
            'category_id' => $this->category->id,
            'title' => 'Dev Project 5 Card',
            'slug' => 'dev-project-5-card',
            'description' => 'Testing dev card view',
            'price' => 15.00,
            'currency' => 'USD',
            'thumbnail' => 'dev_card_thumb_5.png',
            'status' => 'pending',
        ]);

        $response = $this->actingAs($this->developer, 'test')->get(route('developer.projects.index'));
        $response->assertStatus(200);
        $response->assertSee('dev_card_thumb_5.png');
    }

    /** 6. Verify the public project card displays the thumbnail after approval */
    public function test_6_verify_public_project_card_displays_thumbnail_after_approval(): void
    {
        $project = Project::create([
            'developer_id' => $this->developer->id,
            'category_id' => $this->category->id,
            'title' => 'Public Project 6 Approved',
            'slug' => 'public-project-6-approved',
            'description' => 'Testing public card view',
            'price' => 50.00,
            'currency' => 'EUR',
            'thumbnail' => 'public_thumb_6.png',
            'status' => 'approved',
        ]);

        $response = $this->get(route('projects.index'));
        $response->assertStatus(200);
        $response->assertSee('public_thumb_6.png');
    }

    /** 7. Verify a project without an optional image behaves correctly */
    public function test_7_verify_project_without_optional_image_behaves_correctly(): void
    {
        $response = $this->actingAs($this->developer, 'test')->post(route('projects.store'), [
            'title' => 'Project 7 Optional Image',
            'category_id' => $this->category->id,
            'description' => 'Testing project without image upload.',
            'price' => 30.00,
            'currency' => 'INR',
        ]);

        $response->assertRedirect(route('developer.projects.index'));
        $project = Project::where('title', 'Project 7 Optional Image')->first();
        $this->assertNotNull($project);
        $this->assertNull($project->thumbnail);
    }

    /** 8. Verify invalid image types and oversized images are rejected */
    public function test_8_verify_invalid_image_types_and_oversized_images_rejected(): void
    {
        // 8a. Invalid document type
        $invalidDoc = \Illuminate\Http\UploadedFile::fake()->create('malicious.sh', 50, 'text/x-shellscript');
        $response1 = $this->actingAs($this->developer, 'test')->post(route('projects.store'), [
            'title' => 'Project 8 Invalid Type',
            'category_id' => $this->category->id,
            'description' => 'Testing type restriction',
            'price' => 10.00,
            'currency' => 'USD',
            'thumbnail' => $invalidDoc,
        ]);
        $response1->assertSessionHasErrors('thumbnail');

        // 8b. Oversized image (> 5120 KB)
        $oversizedImage = $this->createFakePng('huge_8.png', 5300);
        $response2 = $this->actingAs($this->developer, 'test')->post(route('projects.store'), [
            'title' => 'Project 8 Oversized',
            'category_id' => $this->category->id,
            'description' => 'Testing size limit',
            'price' => 10.00,
            'currency' => 'USD',
            'thumbnail' => $oversizedImage,
        ]);
        $response2->assertSessionHasErrors('thumbnail');
    }

    /** 9. Verify database failure does not leave an orphaned newly uploaded image */
    public function test_9_verify_database_failure_does_not_leave_orphaned_newly_uploaded_image(): void
    {
        $fakeImage = $this->createFakePng('trans_fail_9.png', 25);

        Project::creating(function ($project) {
            if ($project->title === 'Project 9 Fail Transaction') {
                throw new \Exception('Simulated database deadlock or query failure');
            }
        });

        $uploadDir = public_path('uploads/projects');
        $filesBefore = is_dir($uploadDir) ? scandir($uploadDir) : [];

        try {
            $this->actingAs($this->developer, 'test')->post(route('projects.store'), [
                'title' => 'Project 9 Fail Transaction',
                'category_id' => $this->category->id,
                'description' => 'Testing rollback cleanup',
                'price' => 10.00,
                'currency' => 'USD',
                'thumbnail' => $fakeImage,
            ]);
        } catch (\Throwable $e) {
            // expected
        }

        $filesAfter = is_dir($uploadDir) ? scandir($uploadDir) : [];
        $diff = array_diff($filesAfter, $filesBefore);

        $this->assertEmpty($diff, 'No newly uploaded files must remain orphaned on disk after database failure.');
        $this->assertDatabaseMissing('projects', ['title' => 'Project 9 Fail Transaction']);
    }

    /** 10. Verify successful submission redirects to developer.projects.index */
    public function test_10_verify_successful_submission_redirects_to_developer_projects_index(): void
    {
        $response = $this->actingAs($this->developer, 'test')->post(route('projects.store'), [
            'title' => 'Project 10 Redirect Test',
            'category_id' => $this->category->id,
            'description' => 'Testing developer.projects.index redirection with clear message.',
            'price' => 75.00,
            'currency' => 'USD',
        ]);

        $response->assertRedirect(route('developer.projects.index'));
        $response->assertSessionHas('success', 'Project submitted successfully and is waiting for admin approval.');
    }

    /** 11. Extra safety: Verify update() safely updates thumbnail and removes old file */
    public function test_11_verify_update_replaces_old_thumbnail_and_cleans_up(): void
    {
        $originalImage = $this->createFakePng('orig.png', 15);
        $this->actingAs($this->developer, 'test')->post(route('projects.store'), [
            'title' => 'Project 11 Update Test',
            'category_id' => $this->category->id,
            'description' => 'Testing edit and update cleanup.',
            'price' => 20.00,
            'currency' => 'USD',
            'thumbnail' => $originalImage,
        ]);

        $project = Project::where('title', 'Project 11 Update Test')->first();
        $oldFile = public_path('uploads/projects/' . $project->thumbnail);
        $this->assertFileExists($oldFile);

        // Perform update with replacement image
        $replacementImage = $this->createFakePng('replacement.png', 25);
        $updateResponse = $this->actingAs($this->developer, 'test')->put(route('projects.update', $project->id), [
            'title' => 'Project 11 Update Test Renamed',
            'category_id' => $this->category->id,
            'description' => 'Updated description.',
            'price' => 25.00,
            'currency' => 'USD',
            'thumbnail' => $replacementImage,
        ]);

        $updateResponse->assertRedirect(route('developer.projects.index'));

        // Old file must be deleted, new file must exist
        $this->assertFileDoesNotExist($oldFile);
        $project->refresh();
        $newFile = public_path('uploads/projects/' . $project->thumbnail);
        $this->assertFileExists($newFile);

        // Clean up new file
        if (is_file($newFile)) {
            @unlink($newFile);
        }
    }
}
