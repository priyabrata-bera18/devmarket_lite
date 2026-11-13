<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Project;
use App\Models\Registration;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class DeveloperDirectoryController extends Controller
{
    /**
     * Display a paginated listing of active developers with filters, search, and sorting.
     */
    public function index(Request $request): View
    {
        $validated = $request->validate([
            'search'     => 'nullable|string|max:100',
            'technology' => 'nullable|string|max:100',
            'sort'       => 'nullable|string|in:newest,projects,name',
        ]);

        $search = trim($request->input('search', ''));
        $techSlug = trim($request->input('technology', ''));
        $sort = $request->input('sort', 'newest');

        // Base query: only users whose role is developer and whose account is active (status = 1)
        $query = Registration::query()
            ->where('role', 'developer')
            ->where('status', 1)
            ->withCount('approvedProjects')
            ->with([
                'approvedProjects' => function ($projectQuery) {
                    $projectQuery->select('id', 'developer_id', 'category_id', 'title', 'slug', 'thumbnail')
                        ->with(['category' => function ($catQuery) {
                            $catQuery->select('id', 'name', 'slug', 'image');
                        }]);
                }
            ]);

        // Search developers by name
        if ($search !== '') {
            $query->where('name', 'like', '%' . $search . '%');
        }

        // Filter by technology/category associated with the developer's approved projects
        if ($techSlug !== '') {
            $query->whereHas('approvedProjects.category', function ($catQuery) use ($techSlug) {
                $catQuery->where('slug', $techSlug);
            });
        }

        // Sort by newest, most projects, or alphabetical
        switch ($sort) {
            case 'projects':
                $query->orderByDesc('approved_projects_count')->orderByDesc('id');
                break;
            case 'name':
                $query->orderBy('name', 'asc');
                break;
            case 'newest':
            default:
                $query->orderByDesc('id');
                break;
        }

        $developers = $query->paginate(12)->withQueryString();

        // Available technologies for filtering: all approved categories in the marketplace
        $availableTechnologies = Category::where('status', 'approved')
            ->orderBy('name', 'asc')
            ->get(['id', 'name', 'slug']);

        $currentUser = Auth::guard('test')->user();

        return view('user.developers.index', compact(
            'developers',
            'availableTechnologies',
            'search',
            'techSlug',
            'sort',
            'currentUser'
        ));
    }

    /**
     * Display a public developer profile page.
     */
    public function show(int|string $id): View
    {
        // Only active developers can have a public developer profile
        $developer = Registration::where('role', 'developer')
            ->where('status', 1)
            ->withCount('approvedProjects')
            ->findOrFail($id);

        // Fetch their approved projects with category eager-loaded
        $projects = Project::where('developer_id', $developer->id)
            ->where('status', 'approved')
            ->with('category')
            ->latest()
            ->paginate(9);

        // Distinct categories/technologies used by this developer across approved projects
        $developerTechnologies = Category::whereHas('projects', function ($q) use ($developer) {
            $q->where('developer_id', $developer->id)->where('status', 'approved');
        })->get(['id', 'name', 'slug', 'image']);

        $currentUser = Auth::guard('test')->user();

        return view('user.developers.show', compact(
            'developer',
            'projects',
            'developerTechnologies',
            'currentUser'
        ));
    }
}
