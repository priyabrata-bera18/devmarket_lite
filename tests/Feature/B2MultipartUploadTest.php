<?php

namespace Tests\Feature;

use App\Models\B2MultipartUpload;
use App\Models\Category;
use App\Models\Project;
use App\Models\Registration;
use App\Services\B2MultipartUploadService;
use Aws\CommandInterface;
use Aws\Result;
use Aws\S3\S3Client;
use GuzzleHttp\Psr7\Request as Psr7Request;
use GuzzleHttp\Psr7\Response as Psr7Response;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Mockery;
use Tests\TestCase;

class B2MultipartUploadTest extends TestCase
{
    use RefreshDatabase;

    protected Registration $developer1;
    protected Registration $developer2;
    protected Registration $buyer;
    protected Category $category;

    protected function setUp(): void
    {
        parent::setUp();

        $this->developer1 = Registration::create([
            'name' => 'Alice Dev',
            'email' => 'alice_b2@example.com',
            'phone' => '1111111111',
            'role' => 'developer',
            'country' => 'India',
            'currency' => 'INR',
            'status' => 'approved',
        ]);

        $this->developer2 = Registration::create([
            'name' => 'Bob Dev',
            'email' => 'bob_b2@example.com',
            'phone' => '2222222222',
            'role' => 'developer',
            'country' => 'United States',
            'currency' => 'USD',
            'status' => 'approved',
        ]);

        $this->buyer = Registration::create([
            'name' => 'Charlie Buyer',
            'email' => 'charlie_b2@example.com',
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

    protected function tearDown(): void
    {
        Mockery::close();
        parent::tearDown();
    }

    /**
     * 1. Successful multipart upload initiation.
     */
    public function test_1_developer_can_initiate_multipart_upload(): void
    {
        $mockS3 = Mockery::mock(S3Client::class);
        $mockS3->shouldReceive('createMultipartUpload')
            ->once()
            ->andReturn(new Result(['UploadId' => 'mock_upload_id_123']));

        $this->app->instance(B2MultipartUploadService::class, new B2MultipartUploadService($mockS3));

        $response = $this->actingAs($this->developer1, 'test')
            ->postJson(route('developer.projects.zip-upload.initiate'), [
                'filename' => 'my-large-project.zip',
                'file_size' => 25 * 1024 * 1024, // 25 MB
            ]);

        $response->assertStatus(200)
            ->assertJson([
                'success' => true,
                'part_size' => 10 * 1024 * 1024,
                'total_parts' => 3, // ceil(25 / 10) = 3
            ]);

        $this->assertDatabaseHas('b2_multipart_uploads', [
            'developer_id' => $this->developer1->id,
            'client_filename' => 'my-large-project.zip',
            'upload_id' => 'mock_upload_id_123',
            'total_parts' => 3,
            'status' => 'initiated',
        ]);
    }

    /**
     * 2. Reject initiation for non-ZIP files.
     */
    public function test_2_rejects_non_zip_file_initiation(): void
    {
        $response = $this->actingAs($this->developer1, 'test')
            ->postJson(route('developer.projects.zip-upload.initiate'), [
                'filename' => 'script.exe',
                'file_size' => 1024,
            ]);

        $response->assertStatus(422)
            ->assertJsonFragment(['success' => false]);

        $this->assertDatabaseEmpty('b2_multipart_uploads');
    }

    /**
     * 3. Reject initiation exceeding configured max upload capacity (e.g. > 1 GiB).
     */
    public function test_3_rejects_oversized_file_initiation(): void
    {
        config(['devmarket.zip_upload.max_size_bytes' => 500 * 1024 * 1024]); // 500 MB max

        $response = $this->actingAs($this->developer1, 'test')
            ->postJson(route('developer.projects.zip-upload.initiate'), [
                'filename' => 'massive.zip',
                'file_size' => 600 * 1024 * 1024, // 600 MB
            ]);

        $response->assertStatus(422);
    }

    /**
     * 4. Developer cannot associate another developer's project during initiation.
     */
    public function test_4_developer_cannot_initiate_for_another_developers_project(): void
    {
        $project = Project::create([
            'developer_id' => $this->developer1->id,
            'category_id' => $this->category->id,
            'title' => 'Alice Project',
            'slug' => 'alice-project',
            'description' => 'Test description',
            'price' => 50.00,
            'currency' => 'USD',
            'status' => 'approved',
        ]);

        // Bob tries to initiate an upload specifying Alice's project_id
        $response = $this->actingAs($this->developer2, 'test')
            ->postJson(route('developer.projects.zip-upload.initiate'), [
                'filename' => 'tampered.zip',
                'file_size' => 10 * 1024 * 1024,
                'project_id' => $project->id,
            ]);

        $response->assertStatus(403);
    }

    /**
     * 5. Buyer cannot access multipart upload routes.
     */
    public function test_5_buyer_cannot_access_multipart_upload_routes(): void
    {
        $response = $this->actingAs($this->buyer, 'test')
            ->postJson(route('developer.projects.zip-upload.initiate'), [
                'filename' => 'buyer.zip',
                'file_size' => 10 * 1024 * 1024,
            ]);

        $response->assertStatus(403);
    }

    /**
     * 6. Generate presigned part URL successfully.
     */
    public function test_6_developer_can_generate_presigned_part_url(): void
    {
        $session = B2MultipartUpload::create([
            'developer_id' => $this->developer1->id,
            'upload_id' => 'upload_abc',
            'object_key' => 'projects/source-zips/sample.zip',
            'client_filename' => 'sample.zip',
            'file_size' => 20 * 1024 * 1024,
            'part_size' => 10 * 1024 * 1024,
            'total_parts' => 2,
            'status' => 'initiated',
            'expires_at' => now()->addHours(2),
        ]);

        $mockCmd = Mockery::mock(CommandInterface::class);
        $mockS3 = Mockery::mock(S3Client::class);
        $mockS3->shouldReceive('getCommand')
            ->with('UploadPart', Mockery::subset([
                'Key' => 'projects/source-zips/sample.zip',
                'UploadId' => 'upload_abc',
                'PartNumber' => 1,
            ]))
            ->once()
            ->andReturn($mockCmd);

        $fakePresignedRequest = new Psr7Request('PUT', 'https://devmarket-project-files.s3.us-east-005.backblazeb2.com/projects/source-zips/sample.zip?partNumber=1&uploadId=upload_abc&mock=signature');
        $mockS3->shouldReceive('createPresignedRequest')
            ->with($mockCmd, '+20 minutes')
            ->once()
            ->andReturn($fakePresignedRequest);

        $this->app->instance(B2MultipartUploadService::class, new B2MultipartUploadService($mockS3));

        $response = $this->actingAs($this->developer1, 'test')
            ->postJson(route('developer.projects.zip-upload.presign-part'), [
                'upload_session_id' => $session->id,
                'part_number' => 1,
            ]);

        $response->assertStatus(200)
            ->assertJson([
                'success' => true,
                'part_number' => 1,
                'upload_url' => (string) $fakePresignedRequest->getUri(),
            ]);

        $this->assertEquals('uploading', $session->fresh()->status);
    }

    /**
     * 7. Reject presigning part when developer does not own the session.
     */
    public function test_7_reject_presigning_part_for_unauthorized_developer(): void
    {
        $session = B2MultipartUpload::create([
            'developer_id' => $this->developer1->id,
            'upload_id' => 'upload_alice',
            'object_key' => 'projects/source-zips/alice.zip',
            'client_filename' => 'alice.zip',
            'file_size' => 10 * 1024 * 1024,
            'part_size' => 10 * 1024 * 1024,
            'total_parts' => 1,
            'status' => 'initiated',
            'expires_at' => now()->addHours(2),
        ]);

        $response = $this->actingAs($this->developer2, 'test')
            ->postJson(route('developer.projects.zip-upload.presign-part'), [
                'upload_session_id' => $session->id,
                'part_number' => 1,
            ]);

        $response->assertStatus(403);
    }

    /**
     * 8. Reject presigning part for invalid part number (out of bounds).
     */
    public function test_8_reject_presigning_out_of_bounds_part_number(): void
    {
        $session = B2MultipartUpload::create([
            'developer_id' => $this->developer1->id,
            'upload_id' => 'upload_parts_test',
            'object_key' => 'projects/source-zips/parts.zip',
            'client_filename' => 'parts.zip',
            'file_size' => 20 * 1024 * 1024,
            'part_size' => 10 * 1024 * 1024,
            'total_parts' => 2,
            'status' => 'initiated',
            'expires_at' => now()->addHours(2),
        ]);

        $response = $this->actingAs($this->developer1, 'test')
            ->postJson(route('developer.projects.zip-upload.presign-part'), [
                'upload_session_id' => $session->id,
                'part_number' => 5, // Total parts is 2
            ]);

        $response->assertStatus(422)
            ->assertJsonFragment(['success' => false]);
    }

    /**
     * 9. Complete multipart upload with server-side ListParts verification.
     */
    public function test_9_developer_can_complete_verified_multipart_upload(): void
    {
        $session = B2MultipartUpload::create([
            'developer_id' => $this->developer1->id,
            'upload_id' => 'upload_complete_123',
            'object_key' => 'projects/source-zips/complete.zip',
            'client_filename' => 'complete.zip',
            'file_size' => 20 * 1024 * 1024,
            'part_size' => 10 * 1024 * 1024,
            'total_parts' => 2,
            'status' => 'uploading',
            'expires_at' => now()->addHours(2),
        ]);

        $mockS3 = Mockery::mock(S3Client::class);

        // 1. listParts returns both uploaded parts from B2
        $mockS3->shouldReceive('listParts')
            ->with(Mockery::subset([
                'Key' => 'projects/source-zips/complete.zip',
                'UploadId' => 'upload_complete_123',
            ]))
            ->once()
            ->andReturn(new Result([
                'Parts' => [
                    ['PartNumber' => 1, 'ETag' => '"etag_part_1"'],
                    ['PartNumber' => 2, 'ETag' => '"etag_part_2"'],
                ],
            ]));

        // 2. completeMultipartUpload called on B2
        $mockS3->shouldReceive('completeMultipartUpload')
            ->with(Mockery::subset([
                'Key' => 'projects/source-zips/complete.zip',
                'UploadId' => 'upload_complete_123',
                'MultipartUpload' => [
                    'Parts' => [
                        ['PartNumber' => 1, 'ETag' => '"etag_part_1"'],
                        ['PartNumber' => 2, 'ETag' => '"etag_part_2"'],
                    ],
                ],
            ]))
            ->once()
            ->andReturn(new Result(['Location' => 'https://...']));

        // 3. headObject verifies final cloud object
        $mockS3->shouldReceive('headObject')
            ->with(Mockery::subset([
                'Key' => 'projects/source-zips/complete.zip',
            ]))
            ->once()
            ->andReturn(new Result(['ContentLength' => 20 * 1024 * 1024]));

        $this->app->instance(B2MultipartUploadService::class, new B2MultipartUploadService($mockS3));

        $response = $this->actingAs($this->developer1, 'test')
            ->postJson(route('developer.projects.zip-upload.complete'), [
                'upload_session_id' => $session->id,
                'parts' => [
                    ['PartNumber' => 1, 'ETag' => '"etag_part_1"'],
                    ['PartNumber' => 2, 'ETag' => '"etag_part_2"'],
                ],
            ]);

        $response->assertStatus(200)
            ->assertJson([
                'success' => true,
                'object_key' => 'projects/source-zips/complete.zip',
            ]);

        $freshSession = $session->fresh();
        $this->assertEquals('completed', $freshSession->status);
        $this->assertNotNull($freshSession->completed_at);
        $this->assertNull($freshSession->consumed_at);
    }

    /**
     * 10. Reject completion if B2 has missing parts.
     */
    public function test_10_reject_completion_when_b2_parts_are_missing(): void
    {
        $session = B2MultipartUpload::create([
            'developer_id' => $this->developer1->id,
            'upload_id' => 'upload_missing_parts',
            'object_key' => 'projects/source-zips/missing.zip',
            'client_filename' => 'missing.zip',
            'file_size' => 20 * 1024 * 1024,
            'part_size' => 10 * 1024 * 1024,
            'total_parts' => 2,
            'status' => 'uploading',
            'expires_at' => now()->addHours(2),
        ]);

        $mockS3 = Mockery::mock(S3Client::class);
        // Only 1 of 2 parts exists on B2
        $mockS3->shouldReceive('listParts')
            ->once()
            ->andReturn(new Result([
                'Parts' => [
                    ['PartNumber' => 1, 'ETag' => '"etag_1"'],
                ],
            ]));

        $this->app->instance(B2MultipartUploadService::class, new B2MultipartUploadService($mockS3));

        $response = $this->actingAs($this->developer1, 'test')
            ->postJson(route('developer.projects.zip-upload.complete'), [
                'upload_session_id' => $session->id,
                'parts' => [
                    ['PartNumber' => 1, 'ETag' => '"etag_1"'],
                    ['PartNumber' => 2, 'ETag' => '"etag_2"'],
                ],
            ]);

        $response->assertStatus(422)
            ->assertJsonFragment(['success' => false]);

        $this->assertEquals('uploading', $session->fresh()->status);
    }

    /**
     * 11. Abort multipart upload successfully.
     */
    public function test_11_developer_can_abort_multipart_upload(): void
    {
        $session = B2MultipartUpload::create([
            'developer_id' => $this->developer1->id,
            'upload_id' => 'upload_abort_test',
            'object_key' => 'projects/source-zips/abort.zip',
            'client_filename' => 'abort.zip',
            'file_size' => 10 * 1024 * 1024,
            'part_size' => 10 * 1024 * 1024,
            'total_parts' => 1,
            'status' => 'uploading',
            'expires_at' => now()->addHours(2),
        ]);

        $mockS3 = Mockery::mock(S3Client::class);
        $mockS3->shouldReceive('abortMultipartUpload')
            ->with(Mockery::subset([
                'Key' => 'projects/source-zips/abort.zip',
                'UploadId' => 'upload_abort_test',
            ]))
            ->once()
            ->andReturn(new Result([]));

        $this->app->instance(B2MultipartUploadService::class, new B2MultipartUploadService($mockS3));

        $response = $this->actingAs($this->developer1, 'test')
            ->postJson(route('developer.projects.zip-upload.abort'), [
                'upload_session_id' => $session->id,
            ]);

        $response->assertStatus(200)
            ->assertJson(['success' => true]);

        $this->assertEquals('aborted', $session->fresh()->status);
    }

    /**
     * 12. Idempotent abort: Cannot abort an already completed upload.
     */
    public function test_12_cannot_abort_completed_upload(): void
    {
        $session = B2MultipartUpload::create([
            'developer_id' => $this->developer1->id,
            'upload_id' => 'upload_done',
            'object_key' => 'projects/source-zips/done.zip',
            'client_filename' => 'done.zip',
            'file_size' => 10 * 1024 * 1024,
            'part_size' => 10 * 1024 * 1024,
            'total_parts' => 1,
            'status' => 'completed',
            'completed_at' => now(),
            'expires_at' => now()->addHours(2),
        ]);

        $mockS3 = Mockery::mock(S3Client::class);
        $this->app->instance(B2MultipartUploadService::class, new B2MultipartUploadService($mockS3));

        $response = $this->actingAs($this->developer1, 'test')
            ->postJson(route('developer.projects.zip-upload.abort'), [
                'upload_session_id' => $session->id,
            ]);

        $response->assertStatus(422)
            ->assertJsonFragment(['success' => false]);

        $this->assertEquals('completed', $session->fresh()->status);
    }

    /**
     * 13. Create project attaches completed B2 session, marks consumed_at and sets source_zip_disk to b2.
     */
    public function test_13_create_project_consumes_completed_b2_session(): void
    {
        $session = B2MultipartUpload::create([
            'developer_id' => $this->developer1->id,
            'upload_id' => 'upload_complete_13',
            'object_key' => 'projects/source-zips/session_13.zip',
            'client_filename' => 'session_13.zip',
            'file_size' => 20 * 1024 * 1024,
            'part_size' => 10 * 1024 * 1024,
            'total_parts' => 2,
            'status' => 'completed',
            'completed_at' => now(),
            'expires_at' => now()->addHours(2),
        ]);

        $response = $this->actingAs($this->developer1, 'test')
            ->post(route('projects.store'), [
                'title' => 'Project with B2 Source ZIP',
                'category_id' => $this->category->id,
                'description' => 'A comprehensive description for testing B2 cloud upload integration.',
                'price' => 99.00,
                'currency' => 'USD',
                'b2_upload_session_id' => $session->id,
            ]);

        $response->assertRedirect(route('developer.projects.index'));

        $this->assertDatabaseHas('projects', [
            'developer_id' => $this->developer1->id,
            'title' => 'Project with B2 Source ZIP',
            'source_zip' => 'projects/source-zips/session_13.zip',
            'source_zip_disk' => 'b2',
        ]);

        $freshSession = $session->fresh();
        $this->assertNotNull($freshSession->consumed_at);
        $this->assertNotNull($freshSession->project_id);
    }

    /**
     * 14. Cannot consume already consumed B2 upload session.
     */
    public function test_14_cannot_reuse_already_consumed_b2_session(): void
    {
        $session = B2MultipartUpload::create([
            'developer_id' => $this->developer1->id,
            'upload_id' => 'upload_consumed_14',
            'object_key' => 'projects/source-zips/session_14.zip',
            'client_filename' => 'session_14.zip',
            'file_size' => 10 * 1024 * 1024,
            'part_size' => 10 * 1024 * 1024,
            'total_parts' => 1,
            'status' => 'completed',
            'completed_at' => now(),
            'consumed_at' => now(),
            'expires_at' => now()->addHours(2),
        ]);

        $response = $this->actingAs($this->developer1, 'test')
            ->post(route('projects.store'), [
                'title' => 'Project Tampering Reusing B2 Session',
                'category_id' => $this->category->id,
                'description' => 'Should fail due to consumed session.',
                'price' => 49.00,
                'currency' => 'USD',
                'b2_upload_session_id' => $session->id,
            ]);

        $response->assertSessionHasErrors(['source_zip']);
        $this->assertDatabaseMissing('projects', [
            'title' => 'Project Tampering Reusing B2 Session',
        ]);
    }

    /**
     * 15. Cannot attach another developer's completed B2 upload session.
     */
    public function test_15_cannot_attach_other_developers_b2_session(): void
    {
        $session = B2MultipartUpload::create([
            'developer_id' => $this->developer2->id,
            'upload_id' => 'upload_dev2_15',
            'object_key' => 'projects/source-zips/session_15.zip',
            'client_filename' => 'session_15.zip',
            'file_size' => 10 * 1024 * 1024,
            'part_size' => 10 * 1024 * 1024,
            'total_parts' => 1,
            'status' => 'completed',
            'completed_at' => now(),
            'expires_at' => now()->addHours(2),
        ]);

        $response = $this->actingAs($this->developer1, 'test')
            ->post(route('projects.store'), [
                'title' => 'Unauthorized Session Attachment',
                'category_id' => $this->category->id,
                'description' => 'Attempting to steal developer 2 session.',
                'price' => 49.00,
                'currency' => 'USD',
                'b2_upload_session_id' => $session->id,
            ]);

        $response->assertSessionHasErrors(['source_zip']);
        $this->assertNull($session->fresh()->consumed_at);
    }

    /**
     * 16. Update project attaches replacement B2 session and updates source_zip_disk.
     */
    public function test_16_update_project_replaces_zip_with_b2_session(): void
    {
        $project = Project::create([
            'developer_id' => $this->developer1->id,
            'category_id' => $this->category->id,
            'title' => 'Original Project Title',
            'slug' => 'original-project-title',
            'description' => 'Original description for testing edit.',
            'price' => 50.00,
            'currency' => 'INR',
            'source_zip' => 'projects/zips/legacy.zip',
            'source_zip_disk' => 'local',
            'status' => 'approved',
        ]);

        $session = B2MultipartUpload::create([
            'developer_id' => $this->developer1->id,
            'upload_id' => 'upload_edit_16',
            'object_key' => 'projects/source-zips/replacement_16.zip',
            'client_filename' => 'replacement_16.zip',
            'file_size' => 15 * 1024 * 1024,
            'part_size' => 10 * 1024 * 1024,
            'total_parts' => 2,
            'status' => 'completed',
            'completed_at' => now(),
            'expires_at' => now()->addHours(2),
        ]);

        $response = $this->actingAs($this->developer1, 'test')
            ->put(route('projects.update', $project->id), [
                'title' => 'Original Project Title',
                'category_id' => $this->category->id,
                'description' => 'Updated project description with replacement cloud ZIP.',
                'price' => 75.00,
                'currency' => 'INR',
                'b2_upload_session_id' => $session->id,
            ]);

        $response->assertRedirect(route('developer.projects.index'));

        $this->assertDatabaseHas('projects', [
            'id' => $project->id,
            'source_zip' => 'projects/source-zips/replacement_16.zip',
            'source_zip_disk' => 'b2',
        ]);

        $freshSession = $session->fresh();
        $this->assertNotNull($freshSession->consumed_at);
        $this->assertEquals($project->id, $freshSession->project_id);
    }
}
