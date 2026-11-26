<?php

namespace App\Http\Controllers;

use App\Models\Technology;
use Illuminate\Http\Request;

class TechnologyController extends Controller
{
    /**
     * Display the public / shared Technology Catalog.
     * Accessible by Guests, Buyers, Developers, and Admins.
     */
    public function index(Request $request)
    {
        $query = Technology::active()
            ->withCount(['projects' => function ($q) {
                $q->where('status', 'approved');
            }]);

        // Search by name, category, or description
        if ($request->filled('search')) {
            $search = trim($request->input('search'));
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                    ->orWhere('slug', 'like', "%{$search}%")
                    ->orWhere('category', 'like', "%{$search}%")
                    ->orWhere('description', 'like', "%{$search}%");
            });
        }

        // Filter by category
        if ($request->filled('category') && $request->input('category') !== 'all') {
            $query->where('category', $request->input('category'));
        }

        // Sorting
        $sort = $request->input('sort', 'name_asc');
        switch ($sort) {
            case 'projects_desc':
                $query->orderBy('projects_count', 'desc');
                break;
            case 'newest':
                $query->latest();
                break;
            case 'name_desc':
                $query->orderBy('name', 'desc');
                break;
            case 'name_asc':
            default:
                $query->orderBy('name', 'asc');
                break;
        }

        $technologies = $query->paginate(24)->withQueryString();

        // Get available categories for filtering
        $availableCategories = Technology::active()
            ->whereNotNull('category')
            ->distinct()
            ->pluck('category')
            ->filter()
            ->sort()
            ->values();

        $totalActive = Technology::active()->count();

        return view('user.technologies', compact(
            'technologies',
            'availableCategories',
            'totalActive'
        ));
    }
}
