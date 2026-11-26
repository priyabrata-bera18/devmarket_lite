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
     * Show the form for creating a new resource and list developer's suggestions.
     */
    public function create()
    {
        $developer = Auth::guard('test')->user();
        abort_unless($developer && $developer->role === 'developer', 403);

        // Retrieve category proposals authored strictly by this authenticated developer
        $mySuggestions = Category::where('created_by', $developer->id)
            ->with('parent')
            ->latest()
            ->get();

        // Approved Main Categories for parent dropdown in suggestion form
        $approvedMainCategories = Category::main()->where('status', 'approved')->orderBy('name')->get();

        // Calculate real status metrics
        $totalSuggestionsCount = $mySuggestions->count();
        $pendingSuggestionsCount = $mySuggestions->where('status', 'pending')->count();
        $approvedSuggestionsCount = $mySuggestions->where('status', 'approved')->count();
        $rejectedSuggestionsCount = $mySuggestions->where('status', 'rejected')->count();

        return view('developer.categories_suggest', compact(
            'mySuggestions',
            'approvedMainCategories',
            'totalSuggestionsCount',
            'pendingSuggestionsCount',
            'approvedSuggestionsCount',
            'rejectedSuggestionsCount'
        ));
    }

    /**
     * Store a newly created category proposal in storage.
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
            'parent_id' => [
                'nullable',
                'integer',
                'exists:categories,id',
                function ($attribute, $value, $fail) {
                    if (!empty($value)) {
                        $parent = Category::find($value);
                        if (!$parent || $parent->status !== 'approved' || $parent->isSubcategory()) {
                            $fail('The selected parent must be an approved Main Category.');
                        }
                    }
                },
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
            'parent_id' => $validated['parent_id'] ?? null,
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

        $typeLabel = empty($validated['parent_id']) ? 'Main Category' : 'Subcategory';
        return redirect()
            ->back()
            ->with('success', "{$typeLabel} suggestion submitted successfully. Waiting for admin review.");
    }
}
