<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Technology;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;

class TechnologyController extends Controller
{
    /**
     * Display a paginated listing of technologies for the Admin Panel.
     */
    public function index(Request $request)
    {
        $query = Technology::query()->withCount([
            'projects',
            'approvedProjects'
        ]);

        // Search by name, slug, category, or description
        if ($request->filled('search')) {
            $search = trim($request->input('search'));
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                    ->orWhere('slug', 'like', "%{$search}%")
                    ->orWhere('category', 'like', "%{$search}%")
                    ->orWhere('description', 'like', "%{$search}%");
            });
        }

        // Filter by status (active/inactive)
        if ($request->filled('status') && in_array($request->input('status'), ['active', 'inactive'])) {
            $query->where('status', $request->input('status'));
        }

        // Filter by category/group
        if ($request->filled('category')) {
            $query->where('category', $request->input('category'));
        }

        // Sorting
        $sort = $request->input('sort', 'name_asc');
        switch ($sort) {
            case 'newest':
                $query->orderBy('created_at', 'desc');
                break;
            case 'oldest':
                $query->orderBy('created_at', 'asc');
                break;
            case 'projects_desc':
                $query->orderBy('projects_count', 'desc');
                break;
            case 'name_desc':
                $query->orderBy('name', 'desc');
                break;
            case 'name_asc':
            default:
                $query->orderBy('name', 'asc');
                break;
        }

        $technologies = $query->paginate(12)->withQueryString();

        // Summary Statistics for overview cards
        $totalTechnologies = Technology::count();
        $totalActive = Technology::where('status', 'active')->count();
        $totalInactive = Technology::where('status', 'inactive')->count();
        $totalUsedInProjects = Technology::has('projects')->count();

        // Unique categories for filtering dropdown
        $availableCategories = Technology::whereNotNull('category')->distinct()->pluck('category')->filter()->sort();

        return view('admin.technologies.index', compact(
            'technologies',
            'totalTechnologies',
            'totalActive',
            'totalInactive',
            'totalUsedInProjects',
            'availableCategories'
        ));
    }

    /**
     * Store a newly created technology in storage.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:100|unique:technologies,name',
            'category' => 'nullable|string|max:50',
            'icon' => 'nullable|string|max:100',
            'description' => 'nullable|string|max:500',
            'status' => 'required|in:active,inactive',
        ], [
            'name.required' => 'The technology name is required.',
            'name.unique' => 'A technology with this name already exists.',
            'status.in' => 'Status must be either active or inactive.',
        ]);

        $slug = Str::slug($validated['name']);

        Technology::create([
            'name' => $validated['name'],
            'slug' => $slug,
            'category' => $validated['category'] ?? null,
            'icon' => $validated['icon'] ?? 'fa-solid fa-code',
            'description' => $validated['description'] ?? null,
            'status' => $validated['status'],
        ]);

        return redirect()->route('admin.technologies.index')
            ->with('success', "Technology '{$validated['name']}' has been successfully added to the catalog.");
    }

    /**
     * Update the specified technology in storage.
     */
    public function update(Request $request, $id)
    {
        $technology = Technology::findOrFail($id);

        $validated = $request->validate([
            'name' => ['required', 'string', 'max:100', Rule::unique('technologies', 'name')->ignore($technology->id)],
            'category' => 'nullable|string|max:50',
            'icon' => 'nullable|string|max:100',
            'description' => 'nullable|string|max:500',
            'status' => 'required|in:active,inactive',
        ], [
            'name.required' => 'The technology name is required.',
            'name.unique' => 'A technology with this name already exists.',
        ]);

        $technology->update([
            'name' => $validated['name'],
            'slug' => Str::slug($validated['name']),
            'category' => $validated['category'] ?? null,
            'icon' => $validated['icon'] ?? 'fa-solid fa-code',
            'description' => $validated['description'] ?? null,
            'status' => $validated['status'],
        ]);

        return redirect()->route('admin.technologies.index')
            ->with('success', "Technology '{$technology->name}' has been updated successfully.");
    }

    /**
     * Display technology details and associated projects for Admin.
     */
    public function show(Request $request, $id)
    {
        $technology = Technology::with([
            'projects' => function ($q) {
                $q->with(['category', 'developer'])->latest();
            }
        ])->withCount(['projects', 'approvedProjects'])->findOrFail($id);

        if ($request->ajax() || $request->wantsJson()) {
            return response()->json([
                'success' => true,
                'technology' => $technology,
            ]);
        }

        return view('admin.technologies.show', compact('technology'));
    }

    /**
     * Fast toggle activate/deactivate status via AJAX or standard form submission.
     */
    public function updateStatus(Request $request, $id)
    {
        $technology = Technology::findOrFail($id);

        $validated = $request->validate([
            'status' => 'required|in:active,inactive',
        ]);

        $technology->status = $validated['status'];
        $technology->save();

        $actionVerb = $validated['status'] === 'active' ? 'activated' : 'deactivated';
        $message = "Technology '{$technology->name}' has been successfully {$actionVerb}.";

        if ($request->ajax() || $request->wantsJson()) {
            return response()->json([
                'success' => true,
                'message' => $message,
                'status' => $technology->status,
                'technology_id' => $technology->id,
            ]);
        }

        return redirect()->back()->with('success', $message);
    }

    /**
     * Safely delete a technology if not referenced by any projects.
     */
    public function destroy($id)
    {
        $technology = Technology::withCount('projects')->findOrFail($id);

        if ($technology->projects_count > 0) {
            return redirect()->back()->with('failed', "Cannot delete '{$technology->name}' because it is associated with {$technology->projects_count} project(s). Deactivate it instead so existing projects retain their history.");
        }

        $techName = $technology->name;
        $technology->delete();

        return redirect()->route('admin.technologies.index')
            ->with('success', "Technology '{$techName}' was successfully removed from the catalog.");
    }
}
