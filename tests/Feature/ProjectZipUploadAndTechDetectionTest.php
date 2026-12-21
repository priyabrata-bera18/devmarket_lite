<?php

namespace Tests\Feature;

use App\Jobs\DetectProjectTechnologiesJob;
use App\Models\Category;
use App\Models\Project;
use App\Models\ProjectAnalysis;
use App\Models\Registration;
use App\Services\ProjectTechnologyDetector;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Queue;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;
use ZipArchive;

class ProjectZipUploadAndTechDetectionTest extends TestCase
{
    use RefreshDatabase;

    protected Registration $developer1;
    protected Registration $developer2;
    protected Category $category;

    protected function setUp(): void
    {
        parent::setUp();
        Storage::fake('local');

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

        $this->category = Category::create([
            'name' => 'Web Apps',
            'slug' => 'web-apps',
            'description' => 'Approved category',
            'status' => 'approved',
        ]);
    }

    /** Helper to create an in-memory/temp valid ZIP archive with specified files */
    protected function createZipWithFiles(array $files, string $filename = 'test.zip'): UploadedFile
    {
        $tempZipPath = tempnam(sys_get_temp_dir(), 'zip_test_');
        $zip = new ZipArchive();
        $zip->open($tempZipPath, ZipArchive::CREATE | ZipArchive::OVERWRITE);

        foreach ($files as $name => $content) {
            $zip->addFromString($name, $content);
        }
        $zip->close();

        return new UploadedFile($tempZipPath, $filename, 'application/zip', null, true);
    }

    /** 1. ZIP upload is optional */
    public function test_1_zip_upload_is_optional(): void
    {
        Queue::fake();

        $response = $this->actingAs($this->developer1, 'test')->post(route('projects.store'), [
            'title' => 'Project Without ZIP',
            'category_id' => $this->category->id,
            'description' => 'Project created with no zip',
            'price' => 25.00,
            'currency' => 'USD',
        ]);

        $response->assertRedirect(route('developer.projects.index'));
        $project = Project::where('title', 'Project Without ZIP')->first();
        $this->assertNotNull($project);
        $this->assertNull($project->source_zip);
        $this->assertNull($project->analysis);

        Queue::assertNothingPushed();
    }

    /** 2. Valid ZIP upload is accepted */
    public function test_2_valid_zip_upload_is_accepted(): void
    {
        Queue::fake();

        $zip = $this->createZipWithFiles([
            'README.md' => '# Project Readme',
        ], 'source.zip');

        $response = $this->actingAs($this->developer1, 'test')->post(route('projects.store'), [
            'title' => 'Valid ZIP Project',
            'category_id' => $this->category->id,
            'description' => 'Testing valid ZIP upload',
            'price' => 50.00,
            'currency' => 'USD',
            'source_zip' => $zip,
        ]);

        $response->assertRedirect(route('developer.projects.index'));
        $project = Project::where('title', 'Valid ZIP Project')->first();
        $this->assertNotNull($project);
        $this->assertNotNull($project->source_zip);

        // Check file stored in private local storage
        Storage::disk('local')->assertExists($project->source_zip);

        // Check project analysis record created
        $this->assertDatabaseHas('project_analyses', [
            'project_id' => $project->id,
            'status' => 'pending',
        ]);

        // Check job queued
        Queue::assertPushed(DetectProjectTechnologiesJob::class, function ($job) use ($project) {
            return $job->projectId === $project->id;
        });
    }

    /** 3. Invalid file type is rejected */
    public function test_3_invalid_file_type_is_rejected(): void
    {
        $fakePdf = UploadedFile::fake()->create('source.pdf', 100, 'application/pdf');

        $response = $this->actingAs($this->developer1, 'test')->post(route('projects.store'), [
            'title' => 'Invalid File Project',
            'category_id' => $this->category->id,
            'description' => 'Testing non-ZIP file rejection',
            'price' => 30.00,
            'currency' => 'USD',
            'source_zip' => $fakePdf,
        ]);

        $response->assertSessionHasErrors(['source_zip']);
        $this->assertDatabaseMissing('projects', ['title' => 'Invalid File Project']);
    }

    /** 4. Oversized ZIP is rejected */
    public function test_4_oversized_zip_is_rejected(): void
    {
        // 55 MB > 50 MB (51200 KB)
        $oversizedZip = UploadedFile::fake()->create('huge.zip', 55000, 'application/zip');

        $response = $this->actingAs($this->developer1, 'test')->post(route('projects.store'), [
            'title' => 'Oversized ZIP Project',
            'category_id' => $this->category->id,
            'description' => 'Testing size limit on source ZIP',
            'price' => 30.00,
            'currency' => 'USD',
            'source_zip' => $oversizedZip,
        ]);

        $response->assertSessionHasErrors(['source_zip']);
        $this->assertDatabaseMissing('projects', ['title' => 'Oversized ZIP Project']);
    }

    /** 5. Corrupted ZIP is rejected by detector */
    public function test_5_corrupted_zip_is_rejected_gracefully(): void
    {
        $tempPath = tempnam(sys_get_temp_dir(), 'corrupt_');
        file_put_contents($tempPath, 'THIS IS NOT A VALID ZIP HEADER BUFFER');

        $detector = new ProjectTechnologyDetector();

        $this->expectException(\Exception::class);
        $this->expectExceptionMessageMatches('/Corrupted or invalid ZIP archive/i');

        $detector->detectFromZip($tempPath);
    }

    /** 6. ZIP Slip / path traversal is blocked */
    public function test_6_zip_slip_path_traversal_is_blocked(): void
    {
        $tempZipPath = tempnam(sys_get_temp_dir(), 'slip_');
        $zip = new ZipArchive();
        $zip->open($tempZipPath, ZipArchive::CREATE | ZipArchive::OVERWRITE);
        $zip->addFromString('../../malicious.sh', 'echo evil');
        $zip->close();

        $detector = new ProjectTechnologyDetector();

        $this->expectException(\Exception::class);
        $this->expectExceptionMessageMatches('/ZIP Slip security violation/i');

        $detector->detectFromZip($tempZipPath);
    }

    /** 7. Private source ZIP is not publicly accessible */
    public function test_7_private_source_zip_is_not_publicly_accessible(): void
    {
        $zip = $this->createZipWithFiles([
            'secret.txt' => 'private api key',
        ], 'secret.zip');

        $this->actingAs($this->developer1, 'test')->post(route('projects.store'), [
            'title' => 'Private Storage Project',
            'category_id' => $this->category->id,
            'description' => 'Testing privacy of storage location',
            'price' => 50.00,
            'currency' => 'USD',
            'source_zip' => $zip,
        ]);

        $project = Project::where('title', 'Private Storage Project')->first();

        // 1. Verify path is in private disk (not public/uploads)
        $this->assertStringStartsWith('projects/zips/', $project->source_zip);
        $this->assertStringNotContainsString('public', $project->source_zip);

        // 2. Ensure public path does not have this file
        $publicFilePath = public_path($project->source_zip);
        $this->assertFileDoesNotExist($publicFilePath);
    }

    /** 8. Laravel project detection works */
    public function test_8_laravel_project_detection_works(): void
    {
        $composerJson = json_encode([
            'require' => [
                'php' => '^8.3',
                'laravel/framework' => '^12.0',
            ],
        ]);

        $zip = $this->createZipWithFiles([
            'composer.json' => $composerJson,
            'artisan' => '#!/usr/bin/env php\n<?php define("LARAVEL_START", microtime(true));',
        ]);

        $detector = new ProjectTechnologyDetector();
        $result = $detector->detectFromZip($zip->getRealPath());

        $techNames = array_column($result, 'name');
        $this->assertContains('Laravel', $techNames);
        $this->assertContains('PHP', $techNames);

        $laravel = collect($result)->firstWhere('name', 'Laravel');
        $this->assertEquals('Framework', $laravel['category']);
        $this->assertEquals('high', $laravel['confidence']);
        $this->assertEquals('12.0', $laravel['version']);
    }

    /** 9. React project detection works */
    public function test_9_react_project_detection_works(): void
    {
        $packageJson = json_encode([
            'dependencies' => [
                'react' => '^18.3.1',
                'react-dom' => '^18.3.1',
                'bootstrap' => '^5.3.3',
            ],
            'devDependencies' => [
                'vite' => '^5.4.0',
            ],
        ]);

        $zip = $this->createZipWithFiles([
            'package.json' => $packageJson,
            'vite.config.ts' => 'import { defineConfig } from "vite";',
        ]);

        $detector = new ProjectTechnologyDetector();
        $result = $detector->detectFromZip($zip->getRealPath());

        $techNames = array_column($result, 'name');
        $this->assertContains('React', $techNames);
        $this->assertContains('Bootstrap', $techNames);
        $this->assertContains('Vite', $techNames);
        // Node.js is not a backend for client-side React + Vite without backend declarations
        $this->assertNotContains('Node.js', $techNames);

        $react = collect($result)->firstWhere('name', 'React');
        $this->assertEquals('Framework', $react['category']);
        $this->assertEquals('high', $react['confidence']);
        $this->assertEquals('18.3.1', $react['version']);
    }

    /** 10. Flutter project detection works */
    public function test_10_flutter_project_detection_works(): void
    {
        $pubspecYaml = "name: flutter_shop\ndescription: A Flutter demo app\nenvironment:\n  sdk: '>=3.0.0 <4.0.0'\ndependencies:\n  flutter:\n    sdk: flutter\n";

        $zip = $this->createZipWithFiles([
            'pubspec.yaml' => $pubspecYaml,
        ]);

        $detector = new ProjectTechnologyDetector();
        $result = $detector->detectFromZip($zip->getRealPath());

        $techNames = array_column($result, 'name');
        $this->assertContains('Flutter', $techNames);
        $this->assertContains('Dart', $techNames);

        $flutter = collect($result)->firstWhere('name', 'Flutter');
        $this->assertEquals('Framework', $flutter['category']);
        $this->assertEquals('high', $flutter['confidence']);
    }

    /** 11. Unknown technology is not falsely reported */
    public function test_11_unknown_technology_is_not_falsely_reported(): void
    {
        $zip = $this->createZipWithFiles([
            'custom_notes.txt' => 'Some personal project notes with random words',
            'random_folder/data.csv' => '1,2,3',
        ]);

        $detector = new ProjectTechnologyDetector();
        $result = $detector->detectFromZip($zip->getRealPath());

        $this->assertEmpty($result, 'No technologies should be reported without verified evidence manifests.');
    }

    /** 12. Developer cannot replace another developer's ZIP */
    public function test_12_developer_cannot_replace_another_developers_zip(): void
    {
        Queue::fake();

        $alicesZip = $this->createZipWithFiles(['alice.txt' => 'Alice codebase'], 'alice.zip');

        $this->actingAs($this->developer1, 'test')->post(route('projects.store'), [
            'title' => 'Alice Protected Project',
            'category_id' => $this->category->id,
            'description' => 'Original description',
            'price' => 50.00,
            'currency' => 'USD',
            'source_zip' => $alicesZip,
        ]);

        $project = Project::where('title', 'Alice Protected Project')->first();
        $originalZipPath = $project->source_zip;

        // Bob attempts to replace Alice's ZIP
        $bobsZip = $this->createZipWithFiles(['bob.txt' => 'Bob malicious code'], 'bob.zip');

        $response = $this->actingAs($this->developer2, 'test')->put(route('projects.update', $project->id), [
            'title' => 'Alice Protected Project',
            'category_id' => $this->category->id,
            'description' => 'Hacked description',
            'price' => 50.00,
            'currency' => 'USD',
            'source_zip' => $bobsZip,
        ]);

        $response->assertStatus(403);

        $project->refresh();
        $this->assertEquals($originalZipPath, $project->source_zip);
    }

    /** 13. Existing thumbnail upload remains operational */
    public function test_13_existing_thumbnail_upload_remains_operational(): void
    {
        // 1x1 valid PNG
        $tempPng = tempnam(sys_get_temp_dir(), 'test_png_');
        file_put_contents($tempPng, base64_decode('iVBORw0KGgoAAAANSUhEUgAAAAEAAAABCAYAAAAfFcSJAAAADUlEQVR42mNk+M9QDwADhgGAWjR9awAAAABJRU5ErkJggg=='));
        $fakeThumb = new UploadedFile($tempPng, 'thumb.png', 'image/png', null, true);

        $response = $this->actingAs($this->developer1, 'test')->post(route('projects.store'), [
            'title' => 'Thumbnail Preserved Project',
            'category_id' => $this->category->id,
            'description' => 'Testing thumbnail with Phase 3',
            'price' => 30.00,
            'currency' => 'USD',
            'thumbnail' => $fakeThumb,
        ]);

        $response->assertRedirect(route('developer.projects.index'));
        $project = Project::where('title', 'Thumbnail Preserved Project')->first();
        $this->assertNotNull($project->thumbnail);

        $thumbPath = public_path('uploads/projects/' . $project->thumbnail);
        $this->assertFileExists($thumbPath);

        if (is_file($thumbPath)) {
            @unlink($thumbPath);
        }
    }

    /** 14. Project creation without ZIP remains operational */
    public function test_14_project_creation_without_zip_remains_operational(): void
    {
        $response = $this->actingAs($this->developer1, 'test')->post(route('projects.store'), [
            'title' => 'Standalone Project',
            'category_id' => $this->category->id,
            'description' => 'No zip attached',
            'price' => 15.00,
            'currency' => 'INR',
        ]);

        $response->assertRedirect(route('developer.projects.index'));
        $project = Project::where('title', 'Standalone Project')->first();
        $this->assertNotNull($project);
        $this->assertNull($project->source_zip);
    }

    /** 15. Existing project update functionality remains operational */
    public function test_15_existing_project_update_functionality_remains_operational(): void
    {
        Queue::fake();

        $origZip = $this->createZipWithFiles(['v1.txt' => 'version 1'], 'v1.zip');

        $this->actingAs($this->developer1, 'test')->post(route('projects.store'), [
            'title' => 'Updatable Project',
            'category_id' => $this->category->id,
            'description' => 'Initial',
            'price' => 10.00,
            'currency' => 'USD',
            'source_zip' => $origZip,
        ]);

        $project = Project::where('title', 'Updatable Project')->first();
        $oldZipPath = $project->source_zip;
        Storage::disk('local')->assertExists($oldZipPath);

        // Update with replacement ZIP
        $newZip = $this->createZipWithFiles(['v2.txt' => 'version 2'], 'v2.zip');
        $updateRes = $this->actingAs($this->developer1, 'test')->put(route('projects.update', $project->id), [
            'title' => 'Updatable Project Renamed',
            'category_id' => $this->category->id,
            'description' => 'Updated desc',
            'price' => 15.00,
            'currency' => 'USD',
            'source_zip' => $newZip,
        ]);

        $updateRes->assertRedirect(route('developer.projects.index'));

        $project->refresh();
        $this->assertEquals('Updatable Project Renamed', $project->title);
        $this->assertNotEquals($oldZipPath, $project->source_zip);

        // Previous ZIP removed, new ZIP exists
        Storage::disk('local')->assertMissing($oldZipPath);
        Storage::disk('local')->assertExists($project->source_zip);
    }

    /** 16. Laravel + PHP + MySQL project with no Node.js runtime */
    public function test_16_laravel_php_mysql_project_without_nodejs_backend(): void
    {
        $composerJson = json_encode([
            'require' => [
                'php' => '^8.2',
                'laravel/framework' => '^11.0',
            ],
        ]);

        $envExample = "APP_NAME=Laravel\nDB_CONNECTION=mysql\nDB_HOST=127.0.0.1\n";

        $zip = $this->createZipWithFiles([
            'composer.json' => $composerJson,
            'artisan' => '#!/usr/bin/env php\n<?php define("LARAVEL_START", microtime(true));',
            '.env.example' => $envExample,
            'app/Http/Controllers/Controller.php' => '<?php namespace App\Http\Controllers; class Controller {}',
        ], 'laravel_mysql.zip');

        $detector = new ProjectTechnologyDetector();
        $result = $detector->detectFromZip($zip->getRealPath());

        $techNames = array_column($result, 'name');
        $this->assertContains('PHP', $techNames);
        $this->assertContains('Laravel', $techNames);
        $this->assertContains('MySQL', $techNames);
        $this->assertNotContains('Node.js', $techNames);

        $php = collect($result)->firstWhere('name', 'PHP');
        $this->assertEquals('8.2', $php['version']);
        $this->assertEquals('requirement', $php['version_type']);

        $mysql = collect($result)->firstWhere('name', 'MySQL');
        $this->assertEquals('configured', $mysql['detection_status']);
    }

    /** 17. Laravel + Vite + React frontend project correctly detects React without false Node.js backend */
    public function test_17_laravel_vite_react_frontend_does_not_falsely_detect_nodejs_backend(): void
    {
        $composerJson = json_encode([
            'require' => [
                'php' => '^8.3',
                'laravel/framework' => '^12.0',
            ],
        ]);

        $packageJson = json_encode([
            'private' => true,
            'scripts' => [
                'dev' => 'vite',
                'build' => 'vite build',
            ],
            'devDependencies' => [
                'vite' => '^5.0.0',
                '@vitejs/plugin-react' => '^4.0.0',
            ],
            'dependencies' => [
                'react' => '^18.2.0',
                'react-dom' => '^18.2.0',
            ],
        ]);

        $zip = $this->createZipWithFiles([
            'composer.json' => $composerJson,
            'package.json' => $packageJson,
            'artisan' => '#!/usr/bin/env php\n<?php',
            'vite.config.js' => 'export default {}',
        ], 'laravel_react.zip');

        $detector = new ProjectTechnologyDetector();
        $result = $detector->detectFromZip($zip->getRealPath());

        $techNames = array_column($result, 'name');
        $this->assertContains('PHP', $techNames);
        $this->assertContains('Laravel', $techNames);
        $this->assertContains('React', $techNames);
        $this->assertContains('Vite', $techNames);
        $this->assertNotContains('Node.js', $techNames, 'Frontend Vite/React build assets must not falsely report Node.js backend runtime');
    }

    /** 18. Genuine Node.js + Express backend project */
    public function test_18_genuine_nodejs_express_backend_project_is_detected(): void
    {
        $packageJson = json_encode([
            'name' => 'api-server',
            'scripts' => [
                'start' => 'node server.js',
            ],
            'engines' => [
                'node' => '>=18.0.0',
            ],
            'dependencies' => [
                'express' => '^4.19.0',
            ],
        ]);

        $zip = $this->createZipWithFiles([
            'package.json' => $packageJson,
            'server.js' => 'const express = require("express");',
        ], 'node_express.zip');

        $detector = new ProjectTechnologyDetector();
        $result = $detector->detectFromZip($zip->getRealPath());

        $techNames = array_column($result, 'name');
        $this->assertContains('Node.js', $techNames);

        $node = collect($result)->firstWhere('name', 'Node.js');
        $this->assertEquals('Backend', $node['category']);
        $this->assertEquals('18.0.0', $node['version']);
    }

    /** 19. Plain PHP project without Laravel or fabricated PHP version */
    public function test_19_plain_php_project_with_direct_mysql_connection(): void
    {
        $zip = $this->createZipWithFiles([
            'index.php' => '<?php echo "Hello World"; ?>',
            'connection.php' => '<?php $conn = mysqli_connect("localhost", "root", "", "appdb"); ?>',
            'vendor/PHPMailer/composer.json' => json_encode(['name' => 'phpmailer/phpmailer', 'require' => ['php' => '>=5.5.0']]),
            'assets/aos/package.json' => json_encode(['name' => 'aos', 'version' => '2.0.0']),
        ], 'plain_php.zip');

        $detector = new ProjectTechnologyDetector();
        $result = $detector->detectFromZip($zip->getRealPath());

        $techNames = array_column($result, 'name');
        $this->assertContains('PHP', $techNames);
        $this->assertContains('MySQL', $techNames);
        $this->assertNotContains('Laravel', $techNames);
        $this->assertNotContains('Node.js', $techNames);

        $php = collect($result)->firstWhere('name', 'PHP');
        $this->assertNull($php['version'], 'Subpackage vendor PHPMailer constraint 5.5.0 must not be treated as project PHP version');
        $this->assertEquals('unknown', $php['version_type']);
    }

    /** 20. Project without database evidence does not invent MySQL */
    public function test_20_project_without_database_evidence_does_not_invent_mysql(): void
    {
        $zip = $this->createZipWithFiles([
            'index.php' => '<?php echo "Static Site"; ?>',
        ], 'static_php.zip');

        $detector = new ProjectTechnologyDetector();
        $result = $detector->detectFromZip($zip->getRealPath());

        $techNames = array_column($result, 'name');
        $this->assertContains('PHP', $techNames);
        $this->assertNotContains('MySQL', $techNames);
    }

    /** 21. Pre-submit B2 ZIP analysis endpoint detects technologies and excludes unauthorized users */
    public function test_21_pre_submit_b2_zip_analysis_endpoint_works_and_enforces_ownership(): void
    {
        Storage::fake('b2');

        $laravelTech = \App\Models\Technology::firstOrCreate(
            ['slug' => 'laravel'],
            ['name' => 'Laravel', 'category' => 'Framework', 'status' => 'active']
        );
        $inactiveTech = \App\Models\Technology::firstOrCreate(
            ['slug' => 'vue-js'],
            ['name' => 'Vue.js', 'category' => 'Frontend', 'status' => 'inactive']
        );

        $zipFile = $this->createZipWithFiles([
            'composer.json' => json_encode(['require' => ['php' => '^8.2', 'laravel/framework' => '^12.0']]),
            'package.json' => json_encode(['dependencies' => ['vue' => '^3.4.0']]),
            'artisan' => '<?php define("LARAVEL_START", true);',
        ], 'pre_submit.zip');

        $objectKey = 'projects/source-zips/pre_submit.zip';
        Storage::disk('b2')->put($objectKey, file_get_contents($zipFile->getRealPath()));

        $session = \App\Models\B2MultipartUpload::create([
            'developer_id' => $this->developer1->id,
            'upload_id' => 'up_test_123',
            'object_key' => $objectKey,
            'client_filename' => 'pre_submit.zip',
            'file_size' => 1024,
            'part_size' => 5242880,
            'total_parts' => 1,
            'status' => 'completed',
            'completed_at' => now(),
            'expires_at' => now()->addHours(2),
        ]);

        // Unauthorized developer cannot analyze another developer's session
        $this->actingAs($this->developer2, 'test')
            ->postJson(route('developer.projects.zip-upload.analyze'), ['upload_session_id' => $session->id])
            ->assertStatus(403);

        // Owner developer receives matched active IDs (Laravel) and excludes inactive (Vue.js)
        $res = $this->actingAs($this->developer1, 'test')
            ->postJson(route('developer.projects.zip-upload.analyze'), ['upload_session_id' => $session->id]);

        $res->assertOk()
            ->assertJsonPath('success', true)
            ->assertJsonPath('analysis_method', 'static');

        $matchedIds = $res->json('matched_technology_ids');
        $this->assertContains($laravelTech->id, $matchedIds);
        $this->assertNotContains($inactiveTech->id, $matchedIds);
    }
}
