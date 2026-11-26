<?php

namespace App\Console\Commands;

use App\Models\B2MultipartUpload;
use App\Models\Project;
use Exception;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Storage;

class StorageBackfillCommand extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'devmarket:storage-backfill {--force : Re-check size even if already populated}';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Safely backfill source_zip_size_bytes on existing projects using filesystem metadata or B2 S3 HEAD';

    /**
     * Execute the console command.
     */
    public function handle(): int
    {
        $this->info("Starting DevMarket Lite project storage metadata backfill...");

        $query = Project::whereNotNull('source_zip');
        if (!$this->option('force')) {
            $query->whereNull('source_zip_size_bytes');
        }

        $total = $query->count();
        if ($total === 0) {
            $this->info("No project ZIP records require backfilling.");
            return Command::SUCCESS;
        }

        $this->info("Found {$total} projects to inspect.");

        $successful = 0;
        $missing = 0;
        $failed = 0;
        $skipped = 0;

        $query->chunk(50, function ($projects) use (&$successful, &$missing, &$failed, &$skipped) {
            foreach ($projects as $project) {
                $diskName = $project->source_zip_disk ?: 'local';
                $objectPath = $project->source_zip;

                // 1. Check if associated B2 multipart record has trusted file_size
                $b2Upload = B2MultipartUpload::where('object_key', $objectPath)
                    ->orWhere('project_id', $project->id)
                    ->whereNotNull('file_size')
                    ->where('file_size', '>', 0)
                    ->latest()
                    ->first();

                if ($b2Upload && $b2Upload->file_size > 0) {
                    $project->update(['source_zip_size_bytes' => $b2Upload->file_size]);
                    $successful++;
                    $this->line("  [OK] Project #{$project->id} size resolved from B2 session: {$b2Upload->file_size} bytes");
                    continue;
                }

                // 2. Query Storage adapter without downloading file
                try {
                    if (!in_array($diskName, ['local', 'b2', 'public'], true)) {
                        $this->warn("  [FAIL] Project #{$project->id} has unsupported disk: '{$diskName}'");
                        $failed++;
                        continue;
                    }

                    $storageDisk = Storage::disk($diskName);

                    if (!$storageDisk->exists($objectPath)) {
                        $this->warn("  [MISSING] Project #{$project->id} archive not found on disk '{$diskName}'");
                        $missing++;
                        continue;
                    }

                    // S3/Flysystem size() issues a HEAD request for B2 or stat for local (does not download)
                    $size = $storageDisk->size($objectPath);

                    if ($size !== false && $size > 0) {
                        $project->update(['source_zip_size_bytes' => $size]);
                        $successful++;
                        $this->line("  [OK] Project #{$project->id} size resolved from disk: {$size} bytes");
                    } else {
                        $this->warn("  [SKIP] Project #{$project->id} returned zero or invalid size");
                        $skipped++;
                    }
                } catch (Exception $e) {
                    Log::warning("StorageBackfillCommand error on project #{$project->id}: " . $e->getMessage());
                    $this->error("  [ERROR] Project #{$project->id} error on disk '{$diskName}': " . $e->getMessage());
                    $failed++;
                }
            }
        });

        $this->newLine();
        $this->info("=========================================");
        $this->info("Storage Metadata Backfill Summary:");
        $this->info("  Total Checked: {$total}");
        $this->info("  Successful:    {$successful}");
        $this->info("  Missing Files: {$missing}");
        $this->info("  Failed/Errors: {$failed}");
        $this->info("  Skipped:       {$skipped}");
        $this->info("=========================================");

        return Command::SUCCESS;
    }
}

