<?php

namespace App\Http\Controllers;

use App\Models\Admin;
use App\Models\Category;
use App\Notifications\CategorySuggestionNotification;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\Rule;
use Illuminate\Support\Str;


class DeveloperCategoryController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        //
    }

    /**
     * Show the form for creating a new resource and list developer's suggestions.
     */
    public function create()
    {
        $developer = Auth::guard('test')->user();
        abort_unless($developer && $developer->role === 'developer', 403);

        // Retrieve category proposals authored strictly by this authenticated developer
        $mySuggestions = Category::where('created_by', $developer->id)
            ->latest()
            ->get();

        // Calculate real status metrics
        $totalSuggestionsCount = $mySuggestions->count();
        $pendingSuggestionsCount = $mySuggestions->where('status', 'pending')->count();
        $approvedSuggestionsCount = $mySuggestions->where('status', 'approved')->count();
        $rejectedSuggestionsCount = $mySuggestions->where('status', 'rejected')->count();

        return view('developer.categories_suggest', compact(
            'mySuggestions',
            'totalSuggestionsCount',
            'pendingSuggestionsCount',
            'approvedSuggestionsCount',
            'rejectedSuggestionsCount'
        ));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $developer = Auth::guard('test')->user();
        abort_unless($developer && $developer->role === 'developer', 403);

        $validated = $request->validate([
            'name' => [
                'required',
                'string',
                'max:100',
                Rule::unique('categories', 'name'),
            ],
            'description' => 'nullable|string|max:1000',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,webp,svg|max:2048',
        ]);

        $imagePath = null;
        if ($request->hasFile('image') && $request->file('image')->isValid()) {
            $file = $request->file('image');
            $fileName = 'category_' . time() . '_' . uniqid() . '.' . $file->getClientOriginalExtension();
            $destinationPath = public_path('uploads/categories');
            if (!file_exists($destinationPath)) {
                mkdir($destinationPath, 0755, true);
            }
            $file->move($destinationPath, $fileName);
            $imagePath = $fileName;
        }

        $slug = Str::slug($validated['name']);
        $originalSlug = $slug;
        $counter = 1;

        while (Category::where('slug', $slug)->exists()) {
            $slug = $originalSlug . '-' . $counter++;
        }

        $category = Category::create([
            'name' => $validated['name'],
            'slug' => $slug,
            'description' => $validated['description'] ?? null,
            'image' => $imagePath,
            'status' => 'pending',
            'created_by' => $developer->id,
        ]);

        $admins = Admin::all();
        foreach ($admins as $admin) {
            $admin->notify(
                new CategorySuggestionNotification($category)
            );
        }

        return redirect()
            ->back()
            ->with('success', 'Category suggestion submitted successfully. Waiting for admin review.');
    }


    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        //
    }
}
