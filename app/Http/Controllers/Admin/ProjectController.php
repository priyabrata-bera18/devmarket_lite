<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\B2MultipartUpload;
use App\Models\Category;
use App\Models\Project;
use App\Models\Registration;
use App\Models\Technology;
use App\Notifications\DeveloperNotification;
use Exception;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class ProjectController extends Controller
{
    /**
     * Display a paginated listing of projects for Admin.
     */
    public function index(Request $request)
    {
        $query = Project::query()->with([
            'developer',
            'category',
            'technologies',
            'images',
            'primaryImage',
        ]);

        // 1. Search Filter: Title, Slug, Developer Name, or Developer Email
        if ($request->filled('search')) {
            $search = trim($request->input('search'));
            $query->where(function ($q) use ($search) {
                $q->where('title', 'like', "%{$search}%")
                    ->orWhere('slug', 'like', "%{$search}%")
                    ->orWhereHas('developer', function ($devQuery) use ($search) {
                        $devQuery->where('name', 'like', "%{$search}%")
                            ->orWhere('email', 'like', "%{$search}%");
                    });
            });
        }

        // 2. Status Filter
        if ($request->filled('status') && in_array($request->input('status'), ['pending', 'approved', 'rejected', 'inactive'], true)) {
            $query->where('status', $request->input('status'));
        }

        // 3. Category Filter
        if ($request->filled('category_id')) {
            $query->where('category_id', $request->input('category_id'));
        }

        // 4. Technology Filter (prevent duplicate rows via whereHas)
        if ($request->filled('technology_id')) {
            $techId = $request->input('technology_id');
            $query->whereHas('technologies', function ($tQuery) use ($techId) {
                $tQuery->where('technologies.id', $techId);
            });
        }

        // 5. Developer Filter
        if ($request->filled('developer_id')) {
            $query->where('developer_id', $request->input('developer_id'));
        }

        // 6. Sorting
        $sort = $request->input('sort', 'newest');
        switch ($sort) {
            case 'oldest':
                $query->orderBy('created_at', 'asc');
                break;
            case 'price_high':
                $query->orderBy('price', 'desc');
                break;
            case 'price_low':
                $query->orderBy('price', 'asc');
                break;
            case 'title_asc':
                $query->orderBy('title', 'asc');
                break;
            case 'title_desc':
                $query->orderBy('title', 'desc');
                break;
            case 'newest':
            default:
                $query->orderBy('created_at', 'desc');
                break;
        }

        // Database Pagination with preserved query string
        $projects = $query->paginate(12)->withQueryString();

        // Database-driven Summary KPI metrics
        $totalProjects = Project::count();
        $totalPending = Project::where('status', 'pending')->count();
        $totalApproved = Project::where('status', 'approved')->count();
        $totalRejected = Project::where('status', 'rejected')->count();
        $totalInactive = Project::where('status', 'inactive')->count();

        // Filter dropdown dataset
        $categories = Category::orderBy('name', 'asc')->get(['id', 'name']);
        $technologies = Technology::active()->orderBy('name', 'asc')->get(['id', 'name']);
        $developers = Registration::where('role', 'developer')->orderBy('name', 'asc')->get(['id', 'name', 'email']);

        return view('admin.projects.index', compact(
            'projects',
            'totalProjects',
            'totalPending',
            'totalApproved',
            'totalRejected',
            'totalInactive',
            'categories',
            'technologies',
            'developers'
        ));
    }

    /**
     * Display the specified project details for Admin inspection.
     */
    public function show(string $id)
    {
        $project = Project::with([
            'developer',
            'category',
            'technologies',
            'images',
            'primaryImage',
            'analysis',
            'b2Upload',
            'documentation',
            'documentationFiles',
            'documentationReview.admin',
        ])->findOrFail($id);

        // Calculate source ZIP metadata securely
        $zipMetadata = [
            'has_zip' => !empty($project->source_zip),
            'disk' => $project->source_zip_disk ?: 'local',
            'filename' => null,
            'size_bytes' => null,
            'size_formatted' => null,
            'exists_on_disk' => false,
            'b2_upload' => null,
        ];

        if ($zipMetadata['has_zip']) {
            $disk = $zipMetadata['disk'];

            // Match B2 Multipart upload record if available
            $b2Upload = $project->b2Upload;
            if (!$b2Upload && $project->source_zip) {
                $b2Upload = B2MultipartUpload::where('object_key', $project->source_zip)
                    ->orWhere('project_id', $project->id)
                    ->latest()
                    ->first();
            }
            $zipMetadata['b2_upload'] = $b2Upload;

            // Safe display filename (fallback to client_filename or sanitized basename)
            if ($b2Upload && !empty($b2Upload->client_filename)) {
                $zipMetadata['filename'] = $b2Upload->client_filename;
                $zipMetadata['size_bytes'] = $b2Upload->file_size;
            } else {
                $zipMetadata['filename'] = basename($project->source_zip);
            }

            // Check existence and size on resolved storage disk safely
            try {
                if (in_array($disk, ['local', 'b2', 'public'], true)) {
                    if (Storage::disk($disk)->exists($project->source_zip)) {
                        $zipMetadata['exists_on_disk'] = true;
                        if (!$zipMetadata['size_bytes']) {
                            $zipMetadata['size_bytes'] = Storage::disk($disk)->size($project->source_zip);
                        }
                    }
                }
            } catch (Exception $e) {
                // Log storage connection/existence error without breaking page load
                Log::warning("Admin Project Show: Unable to inspect source ZIP storage for project {$project->id}: " . $e->getMessage());
                $zipMetadata['exists_on_disk'] = false;
            }

            if ($zipMetadata['size_bytes']) {
                $bytes = $zipMetadata['size_bytes'];
                if ($bytes >= 1073741824) {
                    $zipMetadata['size_formatted'] = number_format($bytes / 1073741824, 2) . ' GB';
                } elseif ($bytes >= 1048576) {
                    $zipMetadata['size_formatted'] = number_format($bytes / 1048576, 2) . ' MB';
                } elseif ($bytes >= 1024) {
                    $zipMetadata['size_formatted'] = number_format($bytes / 1024, 2) . ' KB';
                } else {
                    $zipMetadata['size_formatted'] = $bytes . ' bytes';
                }
            }
        }

        return view('admin.projects.show', compact('project', 'zipMetadata'));
    }

    /**
     * Securely download the source ZIP archive for Admin review.
     */
    public function downloadZip(string $id)
    {
        $project = Project::with('b2Upload')->findOrFail($id);

        if (empty($project->source_zip)) {
            return back()->with('error', 'No source ZIP archive is attached to this project.');
        }

        // 1. Resolve trusted storage disk strictly from database
        $diskName = $project->source_zip_disk ?: 'local';
        $allowedDisks = ['local', 'b2'];

        if (!in_array($diskName, $allowedDisks, true)) {
            Log::error("Admin ZIP download rejected: Project {$project->id} has unsupported disk '{$diskName}'.");
            return back()->with('error', 'Unsupported storage disk configured for this project archive.');
        }

        // 2. Prevent directory traversal in stored path
        $objectPath = $project->source_zip;
        if (str_contains($objectPath, '..') || str_starts_with($objectPath, '/') || str_starts_with($objectPath, '\\')) {
            Log::error("Admin ZIP download security: Potential path traversal in project {$project->id}: '{$objectPath}'.");
            return back()->with('error', 'Invalid source archive path.');
        }

        // 3. Resolve safe download filename for browser response
        $cleanTitle = Str::slug($project->title);
        if (empty($cleanTitle)) {
            $cleanTitle = 'project-' . $project->id;
        }

        $b2Upload = $project->b2Upload;
        $originalExt = 'zip';
        if ($b2Upload && !empty($b2Upload->client_filename)) {
            $safeOriginal = Str::slug(pathinfo($b2Upload->client_filename, PATHINFO_FILENAME));
            $downloadFilename = "{$cleanTitle}_{$safeOriginal}.zip";
        } else {
            $downloadFilename = "{$cleanTitle}_source.zip";
        }

        // 4. Handle Storage retrieval and streaming
        try {
            $storageDisk = Storage::disk($diskName);

            if (!$storageDisk->exists($objectPath)) {
                Log::warning("Admin ZIP download failed: Object '{$objectPath}' not found on disk '{$diskName}'.");
                return back()->with('error', 'The project source code archive was not found on the storage server.');
            }

            // Stream download from disk using native Laravel download response
            // This streams directly with Content-Disposition without reading whole file into memory
            $headers = [
                'Content-Type' => 'application/zip',
                'Cache-Control' => 'no-cache, private',
            ];

            return $storageDisk->download($objectPath, $downloadFilename, $headers);
        } catch (Exception $e) {
            Log::error("Admin ZIP download exception for project {$project->id}: " . $e->getMessage());
            return back()->with('error', 'An error occurred while streaming the project archive. Please check storage configuration.');
        }
    }

    /**
     * Securely download or preview a private documentation file for Admin review.
     */
    public function downloadDocumentationFile(Project $project, \App\Models\ProjectDocumentationFile $file)
    {
        if ((int) $file->project_id !== (int) $project->id) {
            abort(404);
        }

        $objectPath = $file->file_path;
        if (str_contains($objectPath, '..') || str_starts_with($objectPath, '/') || str_starts_with($objectPath, '\\')) {
            abort(403, 'Invalid documentation file path.');
        }

        if (!Storage::disk('local')->exists($objectPath)) {
            return back()->with('error', 'Documentation file was not found on storage.');
        }

        if ($file->file_type === \App\Models\ProjectDocumentationFile::TYPE_SCREENSHOT) {
            return Storage::disk('local')->response($objectPath, $file->original_name, [
                'Cache-Control' => 'no-cache, private',
            ]);
        }

        return Storage::disk('local')->download($objectPath, $file->original_name, [
            'Cache-Control' => 'no-cache, private',
        ]);
    }

    /**
     * Save Admin documentation review checklist and feedback without altering project approval status.
     */
    public function saveDocumentationReview(Request $request, Project $project)
    {
        $validated = $request->validate([
            'review_status' => 'required|string|in:reviewed,needs_improvement,not_provided',
            'feedback' => 'nullable|string|max:2000',
            'checklist' => 'nullable|array',
            'checklist.*' => 'nullable|string|in:verified,needs_improvement,not_provided,not_applicable',
        ]);

        $adminId = auth('admin')->id();

        $review = \App\Models\ProjectDocumentationReview::updateOrCreate(
            ['project_id' => $project->id],
            [
                'admin_id' => $adminId,
                'checklist' => $validated['checklist'] ?? [],
                'feedback' => $validated['feedback'] ?? null,
                'review_status' => $validated['review_status'],
                'reviewed_at' => now(),
            ]
        );

        if ($validated['review_status'] === 'needs_improvement' && !empty($validated['feedback']) && $project->developer) {
            $project->developer->notify(new \App\Notifications\DeveloperNotification([
                'type' => 'documentation_feedback',
                'title' => 'Documentation Review Feedback',
                'message' => 'Admin left documentation feedback for "' . $project->title . '": ' . Str::limit($validated['feedback'], 120),
                'project_id' => $project->id,
                'url' => route('projects.edit', $project->id),
                'related_id' => $project->id,
            ]));
        }

        return back()->with('success', 'Documentation review saved successfully.');
    }

    /**
     * Permanently delete project, clean up local/cloud assets, and maintain DB integrity (Phase 4).
     */
    public function destroy(Request $request, string $id)
    {
        $project = Project::with(['images', 'analysis', 'b2Upload'])->findOrFail($id);
        $admin = auth('admin')->user();
        $adminId = $admin ? $admin->id : 'unknown';
        $projectTitle = $project->title;

        // 1. Transaction / Purchase protection check
        // devmarket_lite currently has no purchase/orders table. If introduced in future:
        if (method_exists($project, 'orders') && $project->orders()->exists()) {
            return back()->with('error', "Project '{$projectTitle}' cannot be deleted because it has active order/purchase records.");
        }

        // 2. Collect physical files to delete safely
        $localImagesToDelete = [];
        $uploadDirectory = public_path('uploads/projects');

        // Legacy thumbnail
        if (!empty($project->thumbnail) && !str_starts_with($project->thumbnail, 'http://') && !str_starts_with($project->thumbnail, 'https://')) {
            $localImagesToDelete[] = basename($project->thumbnail);
        }

        // Gallery images
        foreach ($project->images as $img) {
            if (!empty($img->image_path) && !str_starts_with($img->image_path, 'http://') && !str_starts_with($img->image_path, 'https://')) {
                $localImagesToDelete[] = basename($img->image_path);
            }
        }
        $localImagesToDelete = array_unique($localImagesToDelete);

        // 3. Source ZIP asset information
        $sourceZipPath = $project->source_zip;
        $sourceZipDisk = $project->source_zip_disk ?: 'local';

        // 4. B2 Multipart Upload records associated with this project or object_key
        $b2Uploads = B2MultipartUpload::where('project_id', $project->id)
            ->when($sourceZipPath, function ($q) use ($sourceZipPath) {
                $q->orWhere('object_key', $sourceZipPath);
            })
            ->get();

        $cleanupLog = [
            'admin_id' => $adminId,
            'project_id' => $project->id,
            'project_title' => $projectTitle,
            'images_removed' => 0,
            'images_failed' => 0,
            'source_zip_removed' => false,
            'source_zip_error' => null,
            'b2_sessions_aborted' => 0,
        ];

        // 5. Delete physical gallery/thumbnail images
        foreach ($localImagesToDelete as $filename) {
            $fullPath = $uploadDirectory . DIRECTORY_SEPARATOR . $filename;
            if (is_file($fullPath)) {
                if (@unlink($fullPath)) {
                    $cleanupLog['images_removed']++;
                } else {
                    $cleanupLog['images_failed']++;
                    Log::warning("Admin Project Destroy: Failed to unlink image '{$filename}' for project {$project->id}.");
                }
            }
        }

        // 6. Delete source ZIP archive from resolved storage disk (local or b2)
        if (!empty($sourceZipPath)) {
            try {
                if (in_array($sourceZipDisk, ['local', 'b2', 'public'], true)) {
                    if (Storage::disk($sourceZipDisk)->exists($sourceZipPath)) {
                        Storage::disk($sourceZipDisk)->delete($sourceZipPath);
                        $cleanupLog['source_zip_removed'] = true;
                    }
                }
            } catch (\Throwable $e) {
                $cleanupLog['source_zip_error'] = $e->getMessage();
                Log::warning("Admin Project Destroy: Storage deletion failed on disk '{$sourceZipDisk}' for project {$project->id}: " . $e->getMessage());
            }
        }

        // 7. Cleanup incomplete/active B2 Multipart Upload sessions if applicable
        foreach ($b2Uploads as $uploadSession) {
            if (in_array($uploadSession->status, ['initiated', 'uploading'], true)) {
                try {
                    $b2Service = app(\App\Services\B2MultipartUploadService::class);
                    $s3 = $b2Service->getS3Client();
                    $s3->abortMultipartUpload([
                        'Bucket' => config("filesystems.disks.b2.bucket"),
                        'Key' => $uploadSession->object_key,
                        'UploadId' => $uploadSession->upload_id,
                    ]);
                    $uploadSession->update(['status' => 'aborted']);
                    $cleanupLog['b2_sessions_aborted']++;
                } catch (\Throwable $e) {
                    Log::warning("Admin Project Destroy: B2 abortMultipartUpload exception for session {$uploadSession->id}: " . $e->getMessage());
                }
            }
        }

        // 8. Delete database records inside transaction
        // Foreign keys: project_images (cascade), project_technology (cascade), project_analyses (cascade), b2_multipart_uploads (nullOnDelete)
        try {
            DB::transaction(function () use ($project) {
                $project->delete();
            });
        } catch (\Throwable $e) {
            Log::error("Admin Project Destroy DB Exception: Could not delete project {$project->id}: " . $e->getMessage());
            return back()->with('error', 'A database error occurred while deleting the project record.');
        }

        // 9. Audit Logging
        Log::info("Admin permanently deleted project '{$projectTitle}' (ID: {$project->id}) by Admin #{$adminId}.", $cleanupLog);

        if ($request->wantsJson()) {
            return response()->json([
                'success' => true,
                'message' => "Project '{$projectTitle}' and its associated files have been permanently deleted.",
            ]);
        }

        return redirect()->route('admin.projects.index')->with('success', "Project '{$projectTitle}' and all associated files have been permanently deleted.");
    }

    /**
     * Update project status (Admin Moderation & Approval Workflow).
     */
    public function updateStatus(Request $request, string $id)
    {
        $project = Project::with('developer')->findOrFail($id);

        $validated = $request->validate([
            'status' => 'required|string|in:approved,pending,rejected,inactive',
            'rejection_reason' => 'required_if:status,rejected|nullable|string|max:500',
        ], [
            'status.required' => 'The project status is required.',
            'status.in' => 'Invalid status selected.',
            'rejection_reason.required_if' => 'A rejection reason is required when rejecting a project.',
            'rejection_reason.max' => 'The rejection reason cannot exceed 500 characters.',
        ]);

        $oldStatus = $project->status;
        $newStatus = $validated['status'];
        $rejectionReason = $validated['rejection_reason'] ?? null;

        DB::transaction(function () use ($project, $newStatus, $rejectionReason) {
            $project->status = $newStatus;

            if ($newStatus === 'rejected') {
                $project->rejection_reason = $rejectionReason;
            } elseif ($newStatus === 'approved') {
                // When re-approved or approved, clear previous rejection reason
                $project->rejection_reason = null;
            }

            $project->save();
        });

        // Dispatch Developer Notification on status transition
        if ($oldStatus !== $newStatus) {
            $this->notifyDeveloperOnStatusChange($project, $newStatus, $rejectionReason);
        }

        $statusLabel = ucfirst($newStatus);
        $message = match ($newStatus) {
            'approved' => "Project '{$project->title}' has been approved and is now live in the marketplace.",
            'rejected' => "Project '{$project->title}' has been rejected with feedback sent to developer.",
            'inactive' => "Project '{$project->title}' has been deactivated and hidden from the marketplace.",
            'pending' => "Project '{$project->title}' has been marked as pending review.",
            default => "Project status updated to {$statusLabel} successfully."
        };

        if ($request->wantsJson()) {
            return response()->json([
                'success' => true,
                'message' => $message,
                'status' => $newStatus,
                'status_label' => $statusLabel,
            ]);
        }

        return back()->with('success', $message);
    }

    /**
     * Notify developer on status change using DeveloperNotification.
     */
    protected function notifyDeveloperOnStatusChange(Project $project, string $newStatus, ?string $rejectionReason = null): bool
    {
        if (empty($project->developer_id)) {
            return false;
        }

        $developer = $project->developer ?? Registration::find($project->developer_id);
        if (!$developer || $developer->role !== 'developer') {
            return false;
        }

        if ($newStatus === 'approved') {
            $developer->notify(new DeveloperNotification([
                'type' => 'project_approved',
                'title' => 'Project Approved',
                'message' => 'Congratulations! Your project "' . $project->title . '" has been approved and is now live on DevMarket Lite.',
                'project_id' => $project->id,
                'project_title' => $project->title,
                'url' => route('developer.projects.index'),
                'related_id' => $project->id,
            ]));
            return true;
        }

        if ($newStatus === 'rejected') {
            $feedback = !empty($rejectionReason) ? ' Feedback: ' . $rejectionReason : '';
            $developer->notify(new DeveloperNotification([
                'type' => 'project_rejected',
                'title' => 'Project Rejected',
                'message' => 'Your project "' . $project->title . '" was rejected by administration.' . $feedback,
                'project_id' => $project->id,
                'project_title' => $project->title,
                'rejection_reason' => $rejectionReason,
                'url' => route('projects.edit', $project->id),
                'related_id' => $project->id,
            ]));
            return true;
        }

        if ($newStatus === 'inactive') {
            $developer->notify(new DeveloperNotification([
                'type' => 'project_deactivated',
                'title' => 'Project Deactivated',
                'message' => 'Your project "' . $project->title . '" has been temporarily deactivated and hidden from marketplace listings.',
                'project_id' => $project->id,
                'project_title' => $project->title,
                'url' => route('developer.projects.index'),
                'related_id' => $project->id,
            ]));
            return true;
        }

        return false;
    }
}
