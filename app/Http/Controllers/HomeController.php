<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Project;
use App\Models\Registration;
use App\Models\Technology;
use Illuminate\Http\Request;

class HomeController extends Controller
{
    /**
     * Display the dynamic Buyer Marketplace homepage.
     */
    public function index(Request $request)
    {
        // 1. Featured / Latest Approved Projects with relationships loaded
        $featuredProjects = Project::where('status', 'approved')
            ->with(['category.parent', 'technologies', 'images', 'developer'])
            ->latest()
            ->take(6)
            ->get();

        // 2. Main Categories with approved child subcategories
        $mainCategories = Category::main()
            ->approved()
            ->with(['approvedChildren' => function ($q) {
                $q->withCount(['projects' => fn ($pq) => $pq->where('status', 'approved')]);
            }])
            ->withCount(['projects' => fn ($q) => $q->where('status', 'approved')])
            ->orderBy('name', 'asc')
            ->get();

        // 3. Active Technologies with count of approved projects
        $activeTechnologies = Technology::active()
            ->withCount(['projects' => fn ($q) => $q->where('status', 'approved')])
            ->orderBy('projects_count', 'desc')
            ->take(12)
            ->get();

        // 4. Real Marketplace Statistics (derived purely from database records)
        $totalApprovedProjects = Project::where('status', 'approved')->count();
        $totalActiveDevelopers = Registration::where('role', 'developer')->where('status', 1)->count();
        $totalActiveTechnologies = Technology::active()->count();

        return view('home.index', compact(
            'featuredProjects',
            'mainCategories',
            'activeTechnologies',
            'totalApprovedProjects',
            'totalActiveDevelopers',
            'totalActiveTechnologies'
        ));
    }
}
