<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\Project;
use App\Models\ProjectImage;
use App\Models\Registration;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\File;
use Tests\TestCase;

class ProjectGalleryTest extends TestCase
{
    use RefreshDatabase;

    protected Registration $developer1;
    protected Registration $developer2;
    protected Registration $buyer;
    protected Category $category;
    protected string $uploadsDir;

    protected function setUp(): void
    {
        parent::setUp();

        $this->uploadsDir = public_path('uploads/projects');
        if (!is_dir($this->uploadsDir)) {
            mkdir($this->uploadsDir, 0755, true);
        }

        $this->developer1 = Registration::create([
            'name' => 'Alice Dev',
            'email' => 'alice_gallery@example.com',
            'phone' => '1111111111',
            'role' => 'developer',
            'country' => 'India',
            'currency' => 'INR',
            'status' => 'approved',
        ]);

        $this->developer2 = Registration::create([
            'name' => 'Bob Dev',
            'email' => 'bob_gallery@example.com',
            'phone' => '2222222222',
            'role' => 'developer',
            'country' => 'United States',
            'currency' => 'USD',
            'status' => 'approved',
        ]);

        $this->buyer = Registration::create([
            'name' => 'Charlie Buyer',
            'email' => 'charlie_buyer@example.com',
            'phone' => '3333333333',
            'role' => 'buyer',
            'country' => 'Canada',
            'currency' => 'CAD',
            'status' => 'approved',
        ]);

        $this->category = Category::create([
            'name' => 'Web Apps',
            'slug' => 'web-apps',
            'description' => 'Approved category',
            'status' => 'approved',
        ]);
    }

    /**
     * Helper to create a valid base64 1x1 PNG without GD dependency.
     */
    protected function createFakePng(string $filename = 'test.png', int $kb = 10): UploadedFile
    {
        // 1x1 transparent PNG in base64
        $pngBase64 = 'iVBORw0KGgoAAAANSUhEUgAAAAEAAAABCAYAAAAfFcSJAAAADUlEQVR42mNk+M9QDwADhgGAWjR9awAAAABJRU5ErkJggg==';
        $bytes = base64_decode($pngBase64);

        if ($kb > 1) {
            $bytes .= str_repeat("\0", ($kb * 1024) - strlen($bytes));
        }

        $tempPath = tempnam(sys_get_temp_dir(), 'img_test_');
        file_put_contents($tempPath, $bytes);

        return new UploadedFile($tempPath, $filename, 'image/png', null, true);
    }

    /**
     * 1. Multiple image upload successfully creates ProjectImage records (up to 5 images).
     */
    public function test_1_multiple_image_upload_success(): void
    {
        $images = [
            $this->createFakePng('shot1.png'),
            $this->createFakePng('shot2.png'),
            $this->createFakePng('shot3.png'),
        ];

        $response = $this->actingAs($this->developer1, 'test')->post(route('projects.store'), [
            'title' => 'Gallery SaaS Application',
            'category_id' => $this->category->id,
            'description' => 'A full gallery SaaS application with multi-image support.',
            'price' => 99.00,
            'currency' => 'USD',
            'gallery_images' => $images,
            'primary_image_index' => 1,
        ]);

        $response->assertRedirect(route('developer.projects.index'));

        $project = Project::where('title', 'Gallery SaaS Application')->first();
        $this->assertNotNull($project);

        // Verify ProjectImage records count
        $this->assertCount(3, $project->images);

        // Verify primary image assignment
        $primary = $project->images()->where('is_primary', true)->first();
        $this->assertNotNull($primary);
        $this->assertEquals(1, $primary->sort_order);

        // Verify backward compatibility sync with projects.thumbnail
        $this->assertEquals($primary->image_path, $project->thumbnail);

        // Verify physical file was saved
        $this->assertFileExists(public_path('uploads/projects/' . $primary->image_path));
    }

    /**
     * 2. Reject uploading more than 5 images.
     */
    public function test_2_rejects_more_than_five_images(): void
    {
        $images = [
            $this->createFakePng('1.png'),
            $this->createFakePng('2.png'),
            $this->createFakePng('3.png'),
            $this->createFakePng('4.png'),
            $this->createFakePng('5.png'),
            $this->createFakePng('6.png'), // 6th image exceeds limit
        ];

        $response = $this->actingAs($this->developer1, 'test')->post(route('projects.store'), [
            'title' => 'Excess Images Project',
            'category_id' => $this->category->id,
            'description' => 'Trying to upload 6 images',
            'price' => 50.00,
            'currency' => 'INR',
            'gallery_images' => $images,
        ]);

        $response->assertSessionHasErrors(['gallery_images']);
        $this->assertDatabaseMissing('projects', ['title' => 'Excess Images Project']);
    }

    /**
     * 3. Reject invalid MIME types.
     */
    public function test_3_rejects_invalid_mime_type(): void
    {
        $invalidFile = UploadedFile::fake()->create('script.php', 10, 'text/x-php');

        $response = $this->actingAs($this->developer1, 'test')->post(route('projects.store'), [
            'title' => 'Invalid File Project',
            'category_id' => $this->category->id,
            'description' => 'Uploading invalid file type',
            'price' => 45.00,
            'currency' => 'EUR',
            'gallery_images' => [$invalidFile],
        ]);

        $response->assertSessionHasErrors(['gallery_images.0']);
        $this->assertDatabaseMissing('projects', ['title' => 'Invalid File Project']);
    }

    /**
     * 4. Reject files exceeding 5 MB.
     */
    public function test_4_rejects_file_exceeding_5mb(): void
    {
        // 5.5 MB fake PNG
        $oversizedFile = $this->createFakePng('large.png', 5632);

        $response = $this->actingAs($this->developer1, 'test')->post(route('projects.store'), [
            'title' => 'Oversized Project',
            'category_id' => $this->category->id,
            'description' => 'Uploading oversized image',
            'price' => 45.00,
            'currency' => 'EUR',
            'gallery_images' => [$oversizedFile],
        ]);

        $response->assertSessionHasErrors(['gallery_images.0']);
        $this->assertDatabaseMissing('projects', ['title' => 'Oversized Project']);
    }

    /**
     * 5. Primary image selection sets is_primary = true and updates projects.thumbnail.
     */
    public function test_5_primary_image_selection_and_thumbnail_sync(): void
    {
        $img1 = $this->createFakePng('thumb_a.png');
        $img2 = $this->createFakePng('thumb_b.png');

        $response = $this->actingAs($this->developer1, 'test')->post(route('projects.store'), [
            'title' => 'Primary Test Project',
            'category_id' => $this->category->id,
            'description' => 'Checking primary selection sync',
            'price' => 10.00,
            'currency' => 'USD',
            'gallery_images' => [$img1, $img2],
            'primary_image_index' => 1,
        ]);

        $response->assertRedirect(route('developer.projects.index'));

        $project = Project::where('title', 'Primary Test Project')->first();
        $this->assertNotNull($project);

        $primary = $project->images()->where('is_primary', true)->first();
        $this->assertNotNull($primary);
        $this->assertEquals($primary->image_path, $project->thumbnail);
    }

    /**
     * 6. Removing an image during update deletes the DB record and unlinks the file.
     */
    public function test_6_removing_image_on_update_deletes_db_and_unlinks_file(): void
    {
        // Create project with 2 images
        $project = Project::create([
            'developer_id' => $this->developer1->id,
            'category_id' => $this->category->id,
            'title' => 'Updatable Project',
            'slug' => 'updatable-project',
            'description' => 'Original project description',
            'price' => 150.00,
            'currency' => 'USD',
            'status' => 'pending',
        ]);

        $filename1 = 'test_del_1_' . uniqid() . '.png';
        $filename2 = 'test_del_2_' . uniqid() . '.png';
        file_put_contents(public_path('uploads/projects/' . $filename1), 'img1');
        file_put_contents(public_path('uploads/projects/' . $filename2), 'img2');

        $imgRecord1 = ProjectImage::create([
            'project_id' => $project->id,
            'image_path' => $filename1,
            'is_primary' => true,
            'sort_order' => 0,
        ]);
        $imgRecord2 = ProjectImage::create([
            'project_id' => $project->id,
            'image_path' => $filename2,
            'is_primary' => false,
            'sort_order' => 1,
        ]);
        $project->update(['thumbnail' => $filename1]);

        $this->assertFileExists(public_path('uploads/projects/' . $filename2));

        // Submit update removing image 2
        $response = $this->actingAs($this->developer1, 'test')->put(route('projects.update', $project->id), [
            'title' => 'Updatable Project Updated',
            'category_id' => $this->category->id,
            'description' => 'Updated project description',
            'price' => 150.00,
            'currency' => 'USD',
            'remove_images' => [$imgRecord2->id],
        ]);

        $response->assertRedirect(route('developer.projects.index'));

        // Assert record 2 was deleted from DB
        $this->assertDatabaseMissing('project_images', ['id' => $imgRecord2->id]);
        $this->assertDatabaseHas('project_images', ['id' => $imgRecord1->id]);

        // Assert physical file 2 was deleted from disk
        $this->assertFileDoesNotExist(public_path('uploads/projects/' . $filename2));
    }

    /**
     * 7. Image reordering updates sort_order.
     */
    public function test_7_image_reordering_updates_sort_order(): void
    {
        $project = Project::create([
            'developer_id' => $this->developer1->id,
            'category_id' => $this->category->id,
            'title' => 'Reordering Project',
            'slug' => 'reordering-project',
            'description' => 'Original project description',
            'price' => 75.00,
            'currency' => 'USD',
            'status' => 'pending',
        ]);

        $img1 = ProjectImage::create([
            'project_id' => $project->id,
            'image_path' => 'reorder1.png',
            'is_primary' => true,
            'sort_order' => 0,
        ]);
        $img2 = ProjectImage::create([
            'project_id' => $project->id,
            'image_path' => 'reorder2.png',
            'is_primary' => false,
            'sort_order' => 1,
        ]);

        $response = $this->actingAs($this->developer1, 'test')->put(route('projects.update', $project->id), [
            'title' => 'Reordering Project',
            'category_id' => $this->category->id,
            'description' => 'Original project description',
            'price' => 75.00,
            'currency' => 'USD',
            'image_order' => [
                $img1->id => 5,
                $img2->id => 1,
            ],
            'primary_image_id' => $img2->id,
        ]);

        $response->assertRedirect(route('developer.projects.index'));

        $this->assertEquals(5, $img1->fresh()->sort_order);
        $this->assertEquals(1, $img2->fresh()->sort_order);
        $this->assertTrue((bool)$img2->fresh()->is_primary);
    }

    /**
     * 8. Ownership protection (other developer cannot delete or edit gallery).
     */
    public function test_8_developer_cannot_modify_another_developers_project_gallery(): void
    {
        $project = Project::create([
            'developer_id' => $this->developer1->id,
            'category_id' => $this->category->id,
            'title' => 'Alice Protected Project',
            'slug' => 'alice-protected-project',
            'description' => 'Alice private listing',
            'price' => 120.00,
            'currency' => 'USD',
            'status' => 'pending',
        ]);

        $img = ProjectImage::create([
            'project_id' => $project->id,
            'image_path' => 'alice_shot.png',
            'is_primary' => true,
            'sort_order' => 0,
        ]);

        // Bob tries to update Alice's project
        $response = $this->actingAs($this->developer2, 'test')->put(route('projects.update', $project->id), [
            'title' => 'Bob Tampering Attempt',
            'category_id' => $this->category->id,
            'description' => 'Tampered description',
            'price' => 10.00,
            'currency' => 'USD',
            'remove_images' => [$img->id],
        ]);

        $response->assertStatus(403);
        $this->assertDatabaseHas('project_images', ['id' => $img->id]);
    }

    /**
     * 9. Project deletion cascades to project_images and removes physical files.
     */
    public function test_9_project_deletion_cascades_and_removes_physical_files(): void
    {
        $project = Project::create([
            'developer_id' => $this->developer1->id,
            'category_id' => $this->category->id,
            'title' => 'Cascade Project',
            'slug' => 'cascade-project',
            'description' => 'About to be deleted',
            'price' => 30.00,
            'currency' => 'USD',
            'status' => 'pending',
        ]);

        $filename = 'cascade_' . uniqid() . '.png';
        file_put_contents(public_path('uploads/projects/' . $filename), 'cascade content');

        $img = ProjectImage::create([
            'project_id' => $project->id,
            'image_path' => $filename,
            'is_primary' => true,
            'sort_order' => 0,
        ]);
        $project->update(['thumbnail' => $filename]);

        $this->assertFileExists(public_path('uploads/projects/' . $filename));

        $response = $this->actingAs($this->developer1, 'test')->delete(route('projects.destroy', $project->id));
        $response->assertRedirect(route('developer.projects.index'));

        // Assert project is deleted
        $this->assertDatabaseMissing('projects', ['id' => $project->id]);
        // Assert project_images was cascaded
        $this->assertDatabaseMissing('project_images', ['id' => $img->id]);
        // Assert physical file unlinked
        $this->assertFileDoesNotExist(public_path('uploads/projects/' . $filename));
    }

    /**
     * 10. Backward compatibility: project with only thumbnail column displays properly.
     */
    public function test_10_backward_compatibility_with_single_thumbnail(): void
    {
        $project = Project::create([
            'developer_id' => $this->developer1->id,
            'category_id' => $this->category->id,
            'title' => 'Legacy Thumbnail Project',
            'slug' => 'legacy-thumbnail-project',
            'description' => 'A project that only has a thumbnail column set',
            'price' => 50.00,
            'currency' => 'USD',
            'thumbnail' => 'legacy_sample.png',
            'status' => 'approved',
        ]);

        // Has no records in project_images
        $this->assertCount(0, $project->images);

        // Accessors still return proper thumbnail url and fallback
        $this->assertEquals(asset('uploads/projects/legacy_sample.png'), $project->thumbnail_url);
        $this->assertNull($project->primary_gallery_image);

        // Project listing and details page can render without errors
        $listResponse = $this->get(route('projects.index'));
        $listResponse->assertStatus(200);
        $listResponse->assertSee('Legacy Thumbnail Project');

        $showResponse = $this->get(route('project.show', $project->slug));
        $showResponse->assertStatus(200);
        $showResponse->assertSee('Legacy Thumbnail Project');
    }
}
