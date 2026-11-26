<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\B2MultipartUpload;
use App\Models\Project;
use App\Models\Registration;
use Exception;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Storage;

class StorageController extends Controller
{
    /**
     * Display the Cloud Storage Overview & Health Dashboard.
     */
    public function index()
    {
        // 1. Total Tracked Storage by Disk (DB Aggregations - fast, no network calls)
        $b2TrackedBytes = (int) Project::whereNotNull('source_zip')
            ->where('source_zip_disk', 'b2')
            ->sum('source_zip_size_bytes');

        $localTrackedBytes = (int) Project::whereNotNull('source_zip')
            ->where(function ($q) {
                $q->where('source_zip_disk', 'local')->orWhereNull('source_zip_disk');
            })
            ->sum('source_zip_size_bytes');

        $combinedTrackedBytes = $b2TrackedBytes + $localTrackedBytes;

        // 2. Project Archive Counts & Averages
        $totalProjectsWithZip = Project::whereNotNull('source_zip')->count();
        $b2ProjectsCount = Project::whereNotNull('source_zip')->where('source_zip_disk', 'b2')->count();
        $localProjectsCount = Project::whereNotNull('source_zip')->where(function ($q) {
            $q->where('source_zip_disk', 'local')->orWhereNull('source_zip_disk');
        })->count();

        $averageSizeBytes = $totalProjectsWithZip > 0 ? (int) Project::whereNotNull('source_zip')->whereNotNull('source_zip_size_bytes')->avg('source_zip_size_bytes') : 0;
        $largestSizeBytes = (int) Project::whereNotNull('source_zip')->max('source_zip_size_bytes');

        $largestProject = Project::whereNotNull('source_zip')
            ->whereNotNull('source_zip_size_bytes')
            ->orderBy('source_zip_size_bytes', 'desc')
            ->with('developer')
            ->first();

        // 3. Health & Anomaly Counts
        // Missing metadata: records with source_zip but null source_zip_size_bytes
        $missingMetadataCount = Project::whereNotNull('source_zip')
            ->whereNull('source_zip_size_bytes')
            ->count();

        // Incomplete multipart uploads
        $incompleteMultipartCount = B2MultipartUpload::whereIn('status', ['initiated', 'uploading'])->count();

        // Expired upload sessions
        $expiredMultipartCount = B2MultipartUpload::where('expires_at', '<', now())
            ->whereNull('consumed_at')
            ->count();

        // 4. Incomplete/Active Upload Sessions for Health Monitoring (latest 10)
        $activeUploadSessions = B2MultipartUpload::with(['developer', 'project'])
            ->whereIn('status', ['initiated', 'uploading'])
            ->latest()
            ->take(10)
            ->get();

        return view('admin.storage.index', compact(
            'b2TrackedBytes',
            'localTrackedBytes',
            'combinedTrackedBytes',
            'totalProjectsWithZip',
            'b2ProjectsCount',
            'localProjectsCount',
            'averageSizeBytes',
            'largestSizeBytes',
            'largestProject',
            'missingMetadataCount',
            'incompleteMultipartCount',
            'expiredMultipartCount',
            'activeUploadSessions'
        ));
    }

    /**
     * Display the Project Storage Catalog.
     */
    public function projects(Request $request)
    {
        $query = Project::query()
            ->whereNotNull('source_zip')
            ->with(['developer', 'b2Upload']);

        // 1. Search Filter: Project title, slug, developer name, developer email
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

        // 2. Storage Disk Filter
        if ($request->filled('disk') && in_array($request->input('disk'), ['local', 'b2'], true)) {
            $query->where('source_zip_disk', $request->input('disk'));
        }

        // 3. Health / Metadata Status Filter
        if ($request->filled('status')) {
            if ($request->input('status') === 'missing_metadata') {
                $query->whereNull('source_zip_size_bytes');
            } elseif ($request->input('status') === 'has_metadata') {
                $query->whereNotNull('source_zip_size_bytes');
            }
        }

        // 4. Sorting
        $sort = $request->input('sort', 'newest');
        switch ($sort) {
            case 'size_desc':
                $query->orderBy('source_zip_size_bytes', 'desc');
                break;
            case 'size_asc':
                $query->orderBy('source_zip_size_bytes', 'asc');
                break;
            case 'title_asc':
                $query->orderBy('title', 'asc');
                break;
            case 'oldest':
                $query->orderBy('created_at', 'asc');
                break;
            case 'newest':
            default:
                $query->orderBy('created_at', 'desc');
                break;
        }

        $projects = $query->paginate(15)->withQueryString();

        return view('admin.storage.projects', compact('projects'));
    }

    /**
     * Display Developer Storage Usage Aggregations.
     */
    public function developers(Request $request)
    {
        $query = Registration::where('role', 'developer')
            ->whereHas('projects', function ($q) {
                $q->whereNotNull('source_zip');
            })
            ->withCount(['projects as archives_count' => function ($q) {
                $q->whereNotNull('source_zip');
            }])
            ->withSum(['projects as total_storage_bytes' => function ($q) {
                $q->whereNotNull('source_zip');
            }], 'source_zip_size_bytes')
            ->withMax(['projects as largest_archive_bytes' => function ($q) {
                $q->whereNotNull('source_zip');
            }], 'source_zip_size_bytes');

        // Search developer by name or email
        if ($request->filled('search')) {
            $search = trim($request->input('search'));
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                    ->orWhere('email', 'like', "%{$search}%");
            });
        }

        // Sort developers
        $sort = $request->input('sort', 'storage_desc');
        switch ($sort) {
            case 'storage_asc':
                $query->orderBy('total_storage_bytes', 'asc');
                break;
            case 'archives_desc':
                $query->orderBy('archives_count', 'desc');
                break;
            case 'name_asc':
                $query->orderBy('name', 'asc');
                break;
            case 'storage_desc':
            default:
                $query->orderBy('total_storage_bytes', 'desc');
                break;
        }

        $developers = $query->paginate(15)->withQueryString();

        return view('admin.storage.developers', compact('developers'));
    }

    /**
     * Explicit metadata refresh for an individual project ZIP.
     * Uses lightweight HEAD/stat check without downloading the archive.
     */
    public function refreshProject(Request $request, string $id)
    {
        $project = Project::with('b2Upload')->findOrFail($id);

        if (empty($project->source_zip)) {
            return back()->with('error', "Project '{$project->title}' has no source ZIP archive to refresh.");
        }

        $diskName = $project->source_zip_disk ?: 'local';
        $objectPath = $project->source_zip;

        if (!in_array($diskName, ['local', 'b2', 'public'], true)) {
            return back()->with('error', "Unsupported storage disk '{$diskName}' configured for this archive.");
        }

        try {
            $storageDisk = Storage::disk($diskName);

            if (!$storageDisk->exists($objectPath)) {
                // Object confirmed missing on physical disk
                Log::warning("Storage Refresh: Project #{$project->id} archive missing on disk '{$diskName}'");
                return back()->with('error', "Archive verification failed: The ZIP file was not found on '{$diskName}' storage.");
            }

            // S3 HEAD / local stat
            $size = $storageDisk->size($objectPath);

            if ($size !== false && $size > 0) {
                $project->update(['source_zip_size_bytes' => $size]);

                $formatted = self::formatBytes($size);
                return back()->with('success', "Metadata refreshed: '{$project->title}' archive verified on {$diskName} ({$formatted}).");
            }

            return back()->with('error', "Archive size could not be determined from {$diskName} storage.");
        } catch (Exception $e) {
            Log::error("Storage Refresh Exception for project #{$project->id}: " . $e->getMessage());
            return back()->with('error', "Storage check error on '{$diskName}': " . $e->getMessage());
        }
    }

    /**
     * Helper to format bytes cleanly for readable display.
     */
    public static function formatBytes(?int $bytes): string
    {
        if ($bytes === null || $bytes <= 0) {
            return '0 B';
        }

        if ($bytes >= 1073741824) {
            return number_format($bytes / 1073741824, 2) . ' GB';
        }

        if ($bytes >= 1048576) {
            return number_format($bytes / 1048576, 2) . ' MB';
        }

        if ($bytes >= 1024) {
            return number_format($bytes / 1024, 2) . ' KB';
        }

        return $bytes . ' B';
    }
}

