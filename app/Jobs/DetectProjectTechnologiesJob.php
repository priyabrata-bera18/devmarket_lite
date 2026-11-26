<?php

namespace App\Jobs;

use App\Models\Project;
use App\Models\ProjectAnalysis;
use App\Services\ProjectTechnologyDetector;
use Exception;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Queue\Queueable;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Storage;

class DetectProjectTechnologiesJob implements ShouldQueue
{
    use Queueable;

    public int $projectId;

    /**
     * Create a new job instance.
     */
    public function __construct(int $projectId)
    {
        $this->projectId = $projectId;
    }

    /**
     * Execute the job.
     */
    public function handle(ProjectTechnologyDetector $detector): void
    {
        $project = Project::find($this->projectId);
        if (!$project || empty($project->source_zip)) {
            return;
        }

        $analysis = ProjectAnalysis::firstOrCreate(
            ['project_id' => $project->id],
            ['status' => 'pending']
        );

        $analysis->update([
            'status' => 'processing',
        ]);

        $tempZipPath = null;
        try {
            $diskName = $project->source_zip_disk ?: 'local';

            if ($diskName === 'b2') {
                // Stream B2 object chunk-by-chunk to a secure temporary file
                $tempZipPath = tempnam(sys_get_temp_dir(), 'b2_scan_');
                $tempHandle = fopen($tempZipPath, 'wb');

                if (!$tempHandle) {
                    throw new Exception("Unable to create local scratch file for B2 source code scanning.");
                }

                $stream = Storage::disk('b2')->readStream($project->source_zip);
                if (!$stream) {
                    fclose($tempHandle);
                    throw new Exception("Unable to stream project archive from Backblaze B2.");
                }

                while (!feof($stream)) {
                    $chunk = fread($stream, 1024 * 1024); // 1 MB chunk stream
                    if ($chunk !== false && strlen($chunk) > 0) {
                        fwrite($tempHandle, $chunk);
                    }
                }

                fclose($tempHandle);
                if (is_resource($stream)) {
                    fclose($stream);
                }

                $absoluteZipPath = $tempZipPath;
            } else {
                // Backward compatibility: Local storage path
                $absoluteZipPath = Storage::disk('local')->path($project->source_zip);
            }

            $technologies = $detector->detectFromZip($absoluteZipPath);

            $analysis->update([
                'status' => 'completed',
                'detected_technologies' => $technologies,
                'error_message' => null,
                'scanned_at' => now(),
            ]);

        } catch (Exception $e) {
            Log::error("Automated technology detection failed for Project ID {$project->id}: " . $e->getMessage());

            $analysis->update([
                'status' => 'failed',
                'error_message' => $e->getMessage(),
                'scanned_at' => now(),
            ]);
        } finally {
            // Clean up temporary local file if created
            if ($tempZipPath && is_file($tempZipPath)) {
                @unlink($tempZipPath);
            }
        }
    }
}
