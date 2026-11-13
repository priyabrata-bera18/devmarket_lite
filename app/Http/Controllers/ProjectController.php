<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Project;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class ProjectController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $projects = Project::where('status', 'approved')->with('category')->latest()->paginate(12);

        return view('user.projects', compact('projects'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $categories = Category::where('status', 'approved')->orderBy('name')->get();

        return view('developer.projects.create', compact('categories'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:150|unique:projects,title',
            'category_id' => 'required|exists:categories,id',
            'description' => 'required|string',
            'price' => 'required|numeric|min:0',
            'currency' => 'required|in:INR,USD,EUR,GBP,AUD,CAD',
            'thumbnail' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:5120',
            'demo_url' => 'nullable|url|max:255',
        ]);

        $developer = Auth::guard('test')->user();

        // Extra protection
        if (!$developer || $developer->role !== 'developer') {
            abort(403, 'Only developers can create projects.');
        }

        // Generate unique slug
        $slug = Str::slug($request->title);

        $originalSlug = $slug;
        $counter = 1;

        while (Project::where('slug', $slug)->exists()) {
            $slug = $originalSlug . '-' . $counter++;
        }

        $thumbnailName = null;
        $uploadPath = public_path('uploads/projects');

        if ($request->hasFile('thumbnail')) {
            if (!is_dir($uploadPath)) {
                mkdir($uploadPath, 0755, true);
            }

            $image = $request->file('thumbnail');

            $thumbnailName = time() . '_' . uniqid() . '.' .
                $image->getClientOriginalExtension();

            $image->move($uploadPath, $thumbnailName);
        }

        // Wrap database insertion in a transaction with cleanup if it fails
        try {
            DB::transaction(function () use ($developer, $request, $slug, $thumbnailName) {
                Project::create([
                    'developer_id' => $developer->id,
                    'category_id' => $request->category_id,
                    'title' => $request->title,
                    'slug' => $slug,
                    'description' => $request->description,
                    'price' => $request->price,
                    'currency' => $request->currency,
                    'thumbnail' => $thumbnailName,
                    'demo_url' => $request->demo_url,
                    'status' => 'pending',
                ]);
            });
        } catch (\Throwable $e) {
            // Clean up newly uploaded file if database insertion failed
            if ($thumbnailName && is_file($uploadPath . DIRECTORY_SEPARATOR . $thumbnailName)) {
                @unlink($uploadPath . DIRECTORY_SEPARATOR . $thumbnailName);
            }

            throw $e;
        }

        return redirect()->route('developer.projects.index')->with('success', 'Project submitted successfully and is waiting for admin approval.');
    }

    /**
     * Display the specified resource.
     */
    public function show(string $slug)
    {
        $project = Project::where('slug', $slug)->where('status', 'approved')->with('category')->firstOrFail();

        return view('user.project-details', compact('project'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        $project = $this->findDeveloperProject($id);

        $categories = Category::where('status', 'approved')
            ->orderBy('name')
            ->get();

        return view('developer.projects.edit', compact(
            'project',
            'categories'
        ));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $project = $this->findDeveloperProject($id);

        $validated = $request->validate([
            'title' => 'required|string|max:150|unique:projects,title,' . $project->id,
            'category_id' => 'required|exists:categories,id',
            'description' => 'required|string',
            'price' => 'required|numeric|min:0',
            'currency' => 'required|in:INR,USD,EUR,GBP,AUD,CAD',
            'thumbnail' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:5120',
            'demo_url' => 'nullable|url|max:255',
        ]);

        $uploadPath = public_path('uploads/projects');
        $oldThumbnail = $project->thumbnail;
        $newThumbnailName = $oldThumbnail;
        $uploadedNewImage = false;

        if ($request->hasFile('thumbnail')) {
            if (!is_dir($uploadPath)) {
                mkdir($uploadPath, 0755, true);
            }

            $image = $request->file('thumbnail');

            $newThumbnailName = time() . '_' . uniqid() . '.' .
                $image->getClientOriginalExtension();

            // Upload the new image
            $image->move($uploadPath, $newThumbnailName);
            $uploadedNewImage = true;
        }

        $validated['thumbnail'] = $newThumbnailName;
        // Send the edited project for admin review again.
        $validated['status'] = 'pending';

        try {
            DB::transaction(function () use ($project, $validated) {
                $project->update($validated);
            });
        } catch (\Throwable $e) {
            // Clean up newly uploaded replacement image if database update fails
            if ($uploadedNewImage && $newThumbnailName && is_file($uploadPath . DIRECTORY_SEPARATOR . $newThumbnailName)) {
                @unlink($uploadPath . DIRECTORY_SEPARATOR . $newThumbnailName);
            }

            throw $e;
        }

        // Only delete the previous image after the database update succeeds
        if ($uploadedNewImage && $oldThumbnail && $oldThumbnail !== $newThumbnailName) {
            $oldImagePath = $uploadPath . DIRECTORY_SEPARATOR . $oldThumbnail;
            if (is_file($oldImagePath)) {
                @unlink($oldImagePath);
            }
        }

        return redirect()
            ->route('developer.projects.index')
            ->with('success', 'Project updated successfully and submitted for review.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $project = $this->findDeveloperProject($id);

        $uploadPath = public_path('uploads/projects');
        $imagePath = $uploadPath . DIRECTORY_SEPARATOR . $project->thumbnail;

        // Delete the physical image file if it exists.
        if ($project->thumbnail && is_file($imagePath)) {
            @unlink($imagePath);
        }

        // Delete the project record from the database.
        $project->delete();

        return redirect()
            ->route('developer.projects.index')
            ->with('success', 'Project and its image deleted successfully.');
    }

    // Developer My Projects
    public function myProjects(Request $request)
    {
        $developer = Auth::guard('test')->user();

        abort_unless($developer && $developer->role === 'developer', 403);

        $query = Project::where('developer_id', $developer->id)->with('category');

        // Search by project title
        if ($request->filled('search')) {
            $query->where('title', 'like', '%' . $request->search . '%');
        }

        // Filter by project status
        if (
            $request->filled('status') && in_array($request->status, [
                'approved',
                'pending',
                'rejected',
                'inactive'
            ], true)
        ) {
            $query->where('status', $request->status);
        }

        $projects = (clone $query)->latest()->paginate(10)->withQueryString();

        $totalProjects = Project::where('developer_id', $developer->id)->count();

        $approvedProjects = Project::where('developer_id', $developer->id)->where('status', 'approved')->count();

        $pendingProjects = Project::where('developer_id', $developer->id)->where('status', 'pending')->count();

        $rejectedProjects = Project::where('developer_id', $developer->id)->where('status', 'rejected')->count();

        return view('developer.projects.index', compact(
            'developer',
            'projects',
            'totalProjects',
            'approvedProjects',
            'pendingProjects',
            'rejectedProjects'
        ));
    }

    private function findDeveloperProject(string $id): Project
    {
        $developer = Auth::guard('test')->user();
        abort_unless($developer && $developer->role === 'developer', 403);
        return Project::where('developer_id', $developer->id)->findOrFail($id);
    }

    /**
     * Update project status (Admin moderation)
     */
    public function updateStatus(Request $request, string $id)
    {
        $project = Project::findOrFail($id);

        $validated = $request->validate([
            'status' => 'required|string|in:approved,pending,rejected,inactive',
            'rejection_reason' => 'nullable|string|max:500',
        ]);

        $oldStatus = $project->status;
        $newStatus = $validated['status'];
        $rejectionReason = $validated['rejection_reason'] ?? null;

        $project->status = $newStatus;
        $project->save();

        // Send notification only if status has actually changed to approved or rejected
        if ($oldStatus !== $newStatus && in_array($newStatus, ['approved', 'rejected'], true)) {
            self::sendProjectStatusNotification($project, $newStatus, $rejectionReason);
        }

        $statusLabel = ucfirst($newStatus);
        return back()->with('success', "Project status updated to {$statusLabel} successfully.");
    }

    /**
     * Dispatch notification to the project's developer upon meaningful status transition.
     */
    public static function sendProjectStatusNotification(Project $project, string $newStatus, ?string $rejectionReason = null): bool
    {
        if (empty($project->developer_id)) {
            return false;
        }

        $developer = \App\Models\Registration::find($project->developer_id);
        if (!$developer || $developer->role !== 'developer') {
            return false;
        }

        if ($newStatus === 'approved') {
            $developer->notify(new \App\Notifications\DeveloperNotification([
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
            $message = !empty($rejectionReason)
                ? 'Your project "' . $project->title . '" was rejected. Feedback: ' . $rejectionReason
                : 'Your project "' . $project->title . '" was rejected. Please review the feedback and update your project.';

            $developer->notify(new \App\Notifications\DeveloperNotification([
                'type' => 'project_rejected',
                'title' => 'Project Rejected',
                'message' => $message,
                'project_id' => $project->id,
                'project_title' => $project->title,
                'rejection_reason' => $rejectionReason,
                'url' => route('projects.edit', $project->id),
                'related_id' => $project->id,
            ]));
            return true;
        }

        return false;
    }
}

