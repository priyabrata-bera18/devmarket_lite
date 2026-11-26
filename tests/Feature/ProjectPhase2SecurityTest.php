<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\Project;
use App\Models\Registration;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Tests\TestCase;

class ProjectPhase2SecurityTest extends TestCase
{
    use RefreshDatabase;

    protected Registration $developer1;
    protected Registration $developer2;
    protected Registration $buyer;

    protected Category $approvedCategory;
    protected Category $pendingCategory;
    protected Category $rejectedCategory;
    protected Category $inactiveCategory;

    protected function setUp(): void
    {
        parent::setUp();

        // 1. Authenticated Developers
        $this->developer1 = Registration::create([
            'name' => 'Alice Developer',
            'email' => 'alice@example.com',
            'phone' => '1111111111',
            'role' => 'developer',
            'country' => 'India',
            'currency' => 'INR',
            'status' => 'approved',
        ]);

        $this->developer2 = Registration::create([
            'name' => 'Bob Developer',
            'email' => 'bob@example.com',
            'phone' => '2222222222',
            'role' => 'developer',
            'country' => 'United States',
            'currency' => 'USD',
            'status' => 'approved',
        ]);

        // 2. Buyer account
        $this->buyer = Registration::create([
            'name' => 'Charlie Buyer',
            'email' => 'charlie@example.com',
            'phone' => '3333333333',
            'role' => 'buyer',
            'country' => 'United Kingdom',
            'currency' => 'GBP',
            'status' => 'approved',
        ]);

        // 3. Taxonomies / Categories with varied statuses
        $this->approvedCategory = Category::create([
            'name' => 'Web Apps',
            'slug' => 'web-apps',
            'description' => 'Approved category for web apps',
            'status' => 'approved',
        ]);

        $this->pendingCategory = Category::create([
            'name' => 'Pending Taxonomy',
            'slug' => 'pending-taxonomy',
            'description' => 'Awaiting moderation',
            'status' => 'pending',
        ]);

        $this->rejectedCategory = Category::create([
            'name' => 'Rejected Taxonomy',
            'slug' => 'rejected-taxonomy',
            'description' => 'Disallowed category',
            'status' => 'rejected',
        ]);

        $this->inactiveCategory = Category::create([
            'name' => 'Inactive Taxonomy',
            'slug' => 'inactive-taxonomy',
            'description' => 'Deactivated category',
            'status' => 'inactive',
        ]);
    }

    /** Helper to create a valid PNG file without GD */
    protected function createFakePng(string $filename, int $kilobytes = 10): UploadedFile
    {
        $tempPath = tempnam(sys_get_temp_dir(), 'sec_png_');
        $png1x1 = base64_decode('iVBORw0KGgoAAAANSUhEUgAAAAEAAAABCAYAAAAfFcSJAAAADUlEQVR42mNk+M9QDwADhgGAWjR9awAAAABJRU5ErkJggg==');

        $content = $png1x1;
        if ($kilobytes * 1024 > strlen($content)) {
            $content .= str_repeat("\0", ($kilobytes * 1024) - strlen($content));
        }
        file_put_contents($tempPath, $content);

        return new UploadedFile($tempPath, $filename, 'image/png', null, true);
    }

    /** Test 1: Approved category accepted */
    public function test_1_approved_category_accepted(): void
    {
        $response = $this->actingAs($this->developer1, 'test')->post(route('projects.store'), [
            'title' => 'Approved Category Project',
            'category_id' => $this->approvedCategory->id,
            'description' => 'Valid approved category test',
            'price' => 49.00,
            'currency' => 'USD',
        ]);

        $response->assertSessionHasNoErrors();
        $response->assertRedirect(route('developer.projects.index'));

        $this->assertDatabaseHas('projects', [
            'title' => 'Approved Category Project',
            'category_id' => $this->approvedCategory->id,
            'developer_id' => $this->developer1->id,
        ]);
    }

    /** Test 2: Pending category rejected */
    public function test_2_pending_category_rejected(): void
    {
        $response = $this->actingAs($this->developer1, 'test')->post(route('projects.store'), [
            'title' => 'Pending Category Project',
            'category_id' => $this->pendingCategory->id,
            'description' => 'Should fail validation',
            'price' => 49.00,
            'currency' => 'USD',
        ]);

        $response->assertSessionHasErrors(['category_id']);
        $this->assertDatabaseMissing('projects', ['title' => 'Pending Category Project']);
    }

    /** Test 3: Rejected category rejected */
    public function test_3_rejected_category_rejected(): void
    {
        $response = $this->actingAs($this->developer1, 'test')->post(route('projects.store'), [
            'title' => 'Rejected Category Project',
            'category_id' => $this->rejectedCategory->id,
            'description' => 'Should fail validation',
            'price' => 49.00,
            'currency' => 'USD',
        ]);

        $response->assertSessionHasErrors(['category_id']);
        $this->assertDatabaseMissing('projects', ['title' => 'Rejected Category Project']);
    }

    /** Test 4: Inactive category rejected */
    public function test_4_inactive_category_rejected(): void
    {
        $response = $this->actingAs($this->developer1, 'test')->post(route('projects.store'), [
            'title' => 'Inactive Category Project',
            'category_id' => $this->inactiveCategory->id,
            'description' => 'Should fail validation',
            'price' => 49.00,
            'currency' => 'USD',
        ]);

        $response->assertSessionHasErrors(['category_id']);
        $this->assertDatabaseMissing('projects', ['title' => 'Inactive Category Project']);
    }

    /** Test 5: Developer can edit own project */
    public function test_5_developer_can_edit_own_project(): void
    {
        $project = Project::create([
            'developer_id' => $this->developer1->id,
            'category_id' => $this->approvedCategory->id,
            'title' => 'Alice Initial Project',
            'slug' => 'alice-initial-project',
            'description' => 'Initial description',
            'price' => 30.00,
            'currency' => 'USD',
            'status' => 'pending',
        ]);

        // 5a. GET edit view
        $viewResponse = $this->actingAs($this->developer1, 'test')->get(route('projects.edit', $project->id));
        $viewResponse->assertStatus(200);
        $viewResponse->assertSee('Alice Initial Project');

        // 5b. PUT update
        $updateResponse = $this->actingAs($this->developer1, 'test')->put(route('projects.update', $project->id), [
            'title' => 'Alice Modified Project',
            'category_id' => $this->approvedCategory->id,
            'description' => 'Updated description',
            'price' => 40.00,
            'currency' => 'USD',
        ]);

        $updateResponse->assertSessionHasNoErrors();
        $updateResponse->assertRedirect(route('developer.projects.index'));

        $this->assertDatabaseHas('projects', [
            'id' => $project->id,
            'title' => 'Alice Modified Project',
            'price' => 40.00,
        ]);
    }

    /** Test 6: Developer cannot edit another developer's project */
    public function test_6_developer_cannot_edit_another_developers_project(): void
    {
        $alicesProject = Project::create([
            'developer_id' => $this->developer1->id,
            'category_id' => $this->approvedCategory->id,
            'title' => 'Protected Alice Project',
            'slug' => 'protected-alice-project',
            'description' => 'Bob must not touch this',
            'price' => 100.00,
            'currency' => 'USD',
            'status' => 'pending',
        ]);

        // Bob attempts to view Alice's edit page
        $viewResponse = $this->actingAs($this->developer2, 'test')->get(route('projects.edit', $alicesProject->id));
        $viewResponse->assertStatus(403);

        // Bob attempts to submit update on Alice's project
        $updateResponse = $this->actingAs($this->developer2, 'test')->put(route('projects.update', $alicesProject->id), [
            'title' => 'Hacked by Bob',
            'category_id' => $this->approvedCategory->id,
            'description' => 'Malicious update attempt',
            'price' => 1.00,
            'currency' => 'USD',
        ]);
        $updateResponse->assertStatus(403);

        // Verify Alice's project was not mutated
        $this->assertDatabaseHas('projects', [
            'id' => $alicesProject->id,
            'title' => 'Protected Alice Project',
            'price' => 100.00,
            'developer_id' => $this->developer1->id,
        ]);
    }

    /** Test 7: Developer can delete own project */
    public function test_7_developer_can_delete_own_project(): void
    {
        $project = Project::create([
            'developer_id' => $this->developer1->id,
            'category_id' => $this->approvedCategory->id,
            'title' => 'Alice Deletable Project',
            'slug' => 'alice-deletable-project',
            'description' => 'Will be deleted',
            'price' => 10.00,
            'currency' => 'USD',
            'thumbnail' => null,
            'status' => 'pending',
        ]);

        $response = $this->actingAs($this->developer1, 'test')->delete(route('projects.destroy', $project->id));
        $response->assertRedirect(route('developer.projects.index'));

        $this->assertDatabaseMissing('projects', ['id' => $project->id]);
    }

    /** Test 8: Developer cannot delete another developer's project */
    public function test_8_developer_cannot_delete_another_developers_project(): void
    {
        $alicesProject = Project::create([
            'developer_id' => $this->developer1->id,
            'category_id' => $this->approvedCategory->id,
            'title' => 'Alice Indestructible Project',
            'slug' => 'alice-indestructible-project',
            'description' => 'Bob cannot delete this',
            'price' => 120.00,
            'currency' => 'USD',
            'status' => 'pending',
        ]);

        // Bob attempts DELETE
        $response = $this->actingAs($this->developer2, 'test')->delete(route('projects.destroy', $alicesProject->id));
        $response->assertStatus(403);

        $this->assertDatabaseHas('projects', ['id' => $alicesProject->id]);
    }

    /** Test 9: Buyer cannot access developer-only operations */
    public function test_9_buyer_cannot_access_developer_only_operations(): void
    {
        $project = Project::create([
            'developer_id' => $this->developer1->id,
            'category_id' => $this->approvedCategory->id,
            'title' => 'Dev Exclusive Project',
            'slug' => 'dev-exclusive-project',
            'description' => 'Buyer cannot access',
            'price' => 50.00,
            'currency' => 'USD',
            'status' => 'approved',
        ]);

        // 9a. Create form
        $createRes = $this->actingAs($this->buyer, 'test')->get(route('projects.create'));
        $createRes->assertStatus(403);

        // 9b. Store action
        $storeRes = $this->actingAs($this->buyer, 'test')->post(route('projects.store'), [
            'title' => 'Buyer Project Attempt',
            'category_id' => $this->approvedCategory->id,
            'description' => 'Should fail',
            'price' => 10.00,
            'currency' => 'USD',
        ]);
        $storeRes->assertStatus(403);

        // 9c. Edit action
        $editRes = $this->actingAs($this->buyer, 'test')->get(route('projects.edit', $project->id));
        $editRes->assertStatus(403);

        // 9d. Update action
        $updateRes = $this->actingAs($this->buyer, 'test')->put(route('projects.update', $project->id), [
            'title' => 'Buyer Update Attempt',
            'category_id' => $this->approvedCategory->id,
            'description' => 'Should fail',
            'price' => 10.00,
            'currency' => 'USD',
        ]);
        $updateRes->assertStatus(403);

        // 9e. Delete action
        $deleteRes = $this->actingAs($this->buyer, 'test')->delete(route('projects.destroy', $project->id));
        $deleteRes->assertStatus(403);

        // 9f. My Projects listing
        $myProjectsRes = $this->actingAs($this->buyer, 'test')->get(route('developer.projects.index'));
        $myProjectsRes->assertStatus(403);
    }

    /** Test 10: Negative price rejected */
    public function test_10_negative_price_rejected(): void
    {
        $response = $this->actingAs($this->developer1, 'test')->post(route('projects.store'), [
            'title' => 'Negative Price Project',
            'category_id' => $this->approvedCategory->id,
            'description' => 'Testing negative price rejection',
            'price' => -25.50,
            'currency' => 'USD',
        ]);

        $response->assertSessionHasErrors(['price']);
        $this->assertDatabaseMissing('projects', ['title' => 'Negative Price Project']);
    }

    /** Test 11: Unsupported currency rejected */
    public function test_11_unsupported_currency_rejected(): void
    {
        $response = $this->actingAs($this->developer1, 'test')->post(route('projects.store'), [
            'title' => 'Unsupported Currency Project',
            'category_id' => $this->approvedCategory->id,
            'description' => 'Testing unsupported currency rejection',
            'price' => 50.00,
            'currency' => 'XYZ', // Not INR, USD, EUR, GBP, AUD, CAD
        ]);

        $response->assertSessionHasErrors(['currency']);
        $this->assertDatabaseMissing('projects', ['title' => 'Unsupported Currency Project']);
    }

    /** Test 12: Invalid demo URL rejected */
    public function test_12_invalid_demo_url_rejected(): void
    {
        $response = $this->actingAs($this->developer1, 'test')->post(route('projects.store'), [
            'title' => 'Invalid Demo URL Project',
            'category_id' => $this->approvedCategory->id,
            'description' => 'Testing demo url format',
            'price' => 50.00,
            'currency' => 'USD',
            'demo_url' => 'not-a-valid-url-without-protocol',
        ]);

        $response->assertSessionHasErrors(['demo_url']);
        $this->assertDatabaseMissing('projects', ['title' => 'Invalid Demo URL Project']);
    }

    /** Test 13: Invalid thumbnail rejected */
    public function test_13_invalid_thumbnail_rejected(): void
    {
        $fakeDoc = UploadedFile::fake()->create('malicious.exe', 100, 'application/x-msdownload');

        $response = $this->actingAs($this->developer1, 'test')->post(route('projects.store'), [
            'title' => 'Invalid Thumbnail Project',
            'category_id' => $this->approvedCategory->id,
            'description' => 'Testing non-image upload',
            'price' => 50.00,
            'currency' => 'USD',
            'thumbnail' => $fakeDoc,
        ]);

        $response->assertSessionHasErrors(['thumbnail']);
        $this->assertDatabaseMissing('projects', ['title' => 'Invalid Thumbnail Project']);
    }

    /** Test 14: Duplicate titles generate unique slugs */
    public function test_14_duplicate_titles_generate_unique_slugs(): void
    {
        // First submission
        $res1 = $this->actingAs($this->developer1, 'test')->post(route('projects.store'), [
            'title' => 'Duplicate Title Project',
            'category_id' => $this->approvedCategory->id,
            'description' => 'First project with this title',
            'price' => 20.00,
            'currency' => 'USD',
        ]);
        $res1->assertRedirect(route('developer.projects.index'));

        // Second submission with exact same title
        $res2 = $this->actingAs($this->developer2, 'test')->post(route('projects.store'), [
            'title' => 'Duplicate Title Project',
            'category_id' => $this->approvedCategory->id,
            'description' => 'Second project with this title',
            'price' => 30.00,
            'currency' => 'USD',
        ]);
        $res2->assertRedirect(route('developer.projects.index'));

        // Third submission with exact same title
        $res3 = $this->actingAs($this->developer1, 'test')->post(route('projects.store'), [
            'title' => 'Duplicate Title Project',
            'category_id' => $this->approvedCategory->id,
            'description' => 'Third project with this title',
            'price' => 40.00,
            'currency' => 'USD',
        ]);
        $res3->assertRedirect(route('developer.projects.index'));

        $projects = Project::where('title', 'Duplicate Title Project')->orderBy('id')->get();
        $this->assertCount(3, $projects);

        $slugs = $projects->pluck('slug')->toArray();
        $this->assertEquals(['duplicate-title-project', 'duplicate-title-project-1', 'duplicate-title-project-2'], $slugs);
        $this->assertCount(3, array_unique($slugs));
    }

    /** Test 15: Failed update preserves the previous thumbnail */
    public function test_15_failed_update_preserves_the_previous_thumbnail(): void
    {
        $origImage = $this->createFakePng('keep_me.png', 20);

        $this->actingAs($this->developer1, 'test')->post(route('projects.store'), [
            'title' => 'Preserve Thumbnail Project',
            'category_id' => $this->approvedCategory->id,
            'description' => 'Initial upload',
            'price' => 50.00,
            'currency' => 'USD',
            'thumbnail' => $origImage,
        ]);

        $project = Project::where('title', 'Preserve Thumbnail Project')->first();
        $originalFilename = $project->thumbnail;
        $originalFilePath = public_path('uploads/projects/' . $originalFilename);
        $this->assertFileExists($originalFilePath);

        // Attempt update with a new image BUT trigger validation failure (e.g. invalid currency)
        $newImage = $this->createFakePng('should_fail.png', 25);
        $failResponse = $this->actingAs($this->developer1, 'test')->put(route('projects.update', $project->id), [
            'title' => 'Preserve Thumbnail Project',
            'category_id' => $this->approvedCategory->id,
            'description' => 'Updated description',
            'price' => 50.00,
            'currency' => 'INVALID_CURRENCY',
            'thumbnail' => $newImage,
        ]);

        $failResponse->assertSessionHasErrors(['currency']);

        // Verify the original project record and physical thumbnail file remain intact
        $project->refresh();
        $this->assertEquals($originalFilename, $project->thumbnail);
        $this->assertFileExists($originalFilePath);

        // Clean up
        if (is_file($originalFilePath)) {
            @unlink($originalFilePath);
        }
    }
}
