<?php

namespace App\Http\Controllers;

use App\Models\Category;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Str;

class CategoryController extends Controller
{
    /**
     * Display a listing of the categories (Admin Management or Public Catalog).
     */
    public function index(Request $request)
    {
        // Admin category management page
        if (request()->is('admin/categories*')) {
            $query = Category::with(['parent', 'creator'])->withCount('projects');

            // Search filter
            if ($request->filled('search')) {
                $search = trim($request->input('search'));
                $query->where(function ($q) use ($search) {
                    $q->where('name', 'like', "%{$search}%")
                        ->orWhere('slug', 'like', "%{$search}%")
                        ->orWhere('description', 'like', "%{$search}%");
                });
            }

            // Status filter
            if ($request->filled('status') && in_array($request->input('status'), ['approved', 'pending', 'rejected', 'inactive'])) {
                $query->where('status', $request->input('status'));
            }

            // Type filter: 'main' vs 'subcategory'
            if ($request->filled('type')) {
                if ($request->input('type') === 'main') {
                    $query->whereNull('parent_id');
                } elseif ($request->input('type') === 'subcategory') {
                    $query->whereNotNull('parent_id');
                }
            }

            // Parent category filter
            if ($request->filled('parent_id')) {
                $query->where('parent_id', $request->input('parent_id'));
            }

            $categories = $query->latest()->paginate(15)->withQueryString();

            $totalCategories = Category::count();
            $totalApproved   = Category::where('status', 'approved')->count();
            $totalPending    = Category::where('status', 'pending')->count();
            $totalRejected   = Category::where('status', 'rejected')->count();

            // Main categories for parent selection dropdowns in modals & filters
            $mainCategories = Category::main()->where('status', 'approved')->orderBy('name', 'asc')->get();

            return view('admin.categories', compact(
                'categories',
                'totalCategories',
                'totalApproved',
                'totalPending',
                'totalRejected',
                'mainCategories'
            ));
        }

        // Public marketplace category catalog
        $mainCategories = Category::main()
            ->approved()
            ->with(['approvedChildren' => function ($q) {
                $q->withCount(['projects' => function ($pq) {
                    $pq->where('status', 'approved');
                }]);
            }])
            ->withCount(['projects' => function ($query) {
                $query->where('status', 'approved');
            }])
            ->orderBy('name', 'asc')
            ->get();

        // Also fetch all approved categories (both main and subcategories) with approved project counts
        $categories = Category::approved()
            ->with(['parent'])
            ->withCount(['projects' => function ($query) {
                $query->where('status', 'approved');
            }])
            ->orderBy('name', 'asc')
            ->get();

        return view('user.category', compact('mainCategories', 'categories'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $mainCategories = Category::main()->where('status', 'approved')->orderBy('name')->get();
        return view('admin.categories-create', compact('mainCategories'));
    }

    /**
     * Store a newly created category/subcategory in storage.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:100|unique:categories,name',
            'parent_id' => [
                'nullable',
                'integer',
                'exists:categories,id',
                function ($attribute, $value, $fail) {
                    if (!empty($value)) {
                        $parent = Category::find($value);
                        if (!$parent) {
                            $fail('The selected parent category does not exist.');
                        } elseif ($parent->isSubcategory()) {
                            $fail('A subcategory cannot be assigned as a parent category (only 1 level of nesting allowed).');
                        }
                    }
                },
            ],
            'description' => 'nullable|string|max:500',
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

        Category::create([
            'parent_id' => $validated['parent_id'] ?? null,
            'name' => $validated['name'],
            'slug' => $slug,
            'description' => $validated['description'] ?? null,
            'image' => $imagePath,
            'status' => 'approved',
            'created_by' => null,
            'approved_by' => \Illuminate\Support\Facades\Auth::guard('admin')->id(),
            'approved_at' => now(),
        ]);

        $typeLabel = empty($validated['parent_id']) ? 'Main category' : 'Subcategory';
        return redirect()->route('admin.categories.index')->with('success', "{$typeLabel} created successfully.");
    }

    /**
     * Return JSON listing of approved subcategories for a given main category.
     */
    public function subcategories(string $categoryId)
    {
        $category = Category::findOrFail($categoryId);

        $subcategories = $category->approvedChildren()
            ->select('id', 'name', 'slug', 'description')
            ->get();

        return response()->json([
            'success' => true,
            'parent' => [
                'id' => $category->id,
                'name' => $category->name,
                'slug' => $category->slug,
            ],
            'subcategories' => $subcategories,
        ]);
    }

    /**
     * Display the specified resource (Public Category Details with Subcategory & Project Aggregations).
     */
    public function show(string $slug)
    {
        $category = Category::where('slug', $slug)
            ->where('status', 'approved')
            ->with(['parent', 'approvedChildren'])
            ->firstOrFail();

        // If Main Category (parent_id is null), aggregate approved projects across all child subcategories + parent
        if (is_null($category->parent_id)) {
            $categoryIds = $category->approvedChildren()->pluck('id')->push($category->id)->all();
        } else {
            // If Subcategory, show projects assigned directly to this subcategory
            $categoryIds = [$category->id];
        }

        $projects = \App\Models\Project::whereIn('category_id', $categoryIds)
            ->where('status', 'approved')
            ->with(['category.parent', 'technologies', 'images', 'developer'])
            ->latest()
            ->paginate(12)
            ->withQueryString();

        // Sibling or related categories for quick exploration
        $relatedCategories = Category::approved()
            ->where('id', '!=', $category->id)
            ->where('parent_id', $category->parent_id)
            ->withCount(['projects' => fn ($q) => $q->where('status', 'approved')])
            ->take(6)
            ->get();

        return view('user.category-details', compact('category', 'projects', 'relatedCategories'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        $category = Category::findOrFail($id);

        // Get candidate parent categories: approved main categories, excluding this category itself
        $mainCategories = Category::main()
            ->where('id', '!=', $category->id)
            ->where('status', 'approved')
            ->orderBy('name')
            ->get();

        return view('admin.categories-edit', compact('category', 'mainCategories'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $category = Category::findOrFail($id);

        $validated = $request->validate([
            'name' => 'required|string|max:100|unique:categories,name,' . $category->id,
            'parent_id' => [
                'nullable',
                'integer',
                'exists:categories,id',
                function ($attribute, $value, $fail) use ($category) {
                    if (!empty($value)) {
                        // Prevent category from being its own parent
                        if ((int) $value === (int) $category->id) {
                            $fail('A category cannot be its own parent.');
                            return;
                        }

                        // Prevent a category with children from becoming a subcategory
                        if ($category->children()->exists()) {
                            $fail('Cannot assign a parent to this category because it already has subcategories attached.');
                            return;
                        }

                        $parent = Category::find($value);
                        if (!$parent) {
                            $fail('The selected parent category does not exist.');
                        } elseif ($parent->isSubcategory()) {
                            $fail('A subcategory cannot be assigned as a parent category (only 1 level of nesting allowed).');
                        }
                    }
                },
            ],
            'slug' => 'required|string|max:120|unique:categories,slug,' . $category->id,
            'description' => 'nullable|string|max:500',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,webp,svg|max:2048',
        ]);

        $slug = Str::slug($validated['slug']);
        if (empty($slug)) {
            $slug = Str::slug($validated['name']);
        }

        $category->parent_id = $validated['parent_id'] ?? null;
        $category->name = $validated['name'];
        $category->slug = $slug;
        $category->description = $validated['description'] ?? null;

        if ($request->hasFile('image') && $request->file('image')->isValid()) {
            // Delete old image if exists
            if (!empty($category->image)) {
                $oldPath = public_path('uploads/categories/' . $category->image);
                if (file_exists($oldPath) && is_file($oldPath)) {
                    @unlink($oldPath);
                }
            }

            $file = $request->file('image');
            $fileName = 'category_' . time() . '_' . uniqid() . '.' . $file->getClientOriginalExtension();
            $destinationPath = public_path('uploads/categories');
            if (!file_exists($destinationPath)) {
                mkdir($destinationPath, 0755, true);
            }
            $file->move($destinationPath, $fileName);
            $category->image = $fileName;
        }

        $category->save();

        return redirect()->route('admin.categories.index')->with('success', 'Category updated successfully.');
    }

    /**
     * Update the status of the specified category.
     */
    public function updateStatus(Request $request, string $id)
    {
        $category = Category::findOrFail($id);

        $validated = $request->validate([
            'status' => 'required|string|in:approved,pending,rejected,inactive',
        ]);

        $oldStatus = $category->status;
        $newStatus = $validated['status'];

        if ($newStatus === 'approved') {
            $category->approved_by = \Illuminate\Support\Facades\Auth::guard('admin')->id();
            $category->approved_at = now();
        } elseif ($newStatus === 'pending' || $newStatus === 'rejected') {
            $category->approved_by = null;
            $category->approved_at = null;
        }

        $category->status = $newStatus;
        $category->save();

        // Dispatch notification only if status has actually changed to approved or rejected
        if ($oldStatus !== $newStatus && in_array($newStatus, ['approved', 'rejected'], true)) {
            self::sendCategoryStatusNotification($category, $newStatus);
        }

        $statusLabel = ucfirst($newStatus);
        return redirect()->route('admin.categories.index')->with('success', "Category status updated to {$statusLabel} successfully.");
    }

    /**
     * Dispatch notification to the category's creator developer upon meaningful status transition.
     */
    public static function sendCategoryStatusNotification(Category $category, string $newStatus): bool
    {
        if (empty($category->created_by)) {
            return false;
        }

        $developer = \App\Models\Registration::find($category->created_by);
        if (!$developer || $developer->role !== 'developer') {
            return false;
        }

        if ($newStatus === 'approved') {
            $developer->notify(new \App\Notifications\DeveloperNotification([
                'type' => 'category_approved',
                'title' => 'Category Suggestion Approved',
                'message' => 'Your suggested category "' . $category->name . '" has been approved and is now available on DevMarket Lite.',
                'category_id' => $category->id,
                'category_name' => $category->name,
                'url' => route('developer.categories.suggest'),
                'related_id' => $category->id,
            ]));
            return true;
        }

        if ($newStatus === 'rejected') {
            $developer->notify(new \App\Notifications\DeveloperNotification([
                'type' => 'category_rejected',
                'title' => 'Category Suggestion Rejected',
                'message' => 'Your suggested category "' . $category->name . '" was not approved. Please review the marketplace category guidelines.',
                'category_id' => $category->id,
                'category_name' => $category->name,
                'url' => route('developer.categories.suggest'),
                'related_id' => $category->id,
            ]));
            return true;
        }

        return false;
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Request $request, string $id)
    {
        $category = Category::findOrFail($id);

        // Prevent deletion if child subcategories exist
        if ($category->children()->exists()) {
            return redirect()->route('admin.categories.index')->with('error', 'Cannot delete category "' . $category->name . '" because it has active subcategories. Please delete or reassign them first.');
        }

        // Prevent deletion if linked to projects
        if (method_exists($category, 'projects') && $category->projects()->exists()) {
            return redirect()->route('admin.categories.index')->with('error', 'Cannot delete category "' . $category->name . '" because it is linked to active projects.');
        }

        if (!empty($category->image)) {
            $imagePath = public_path('uploads/categories/' . $category->image);
            if (file_exists($imagePath) && is_file($imagePath)) {
                @unlink($imagePath);
            }
        }
        $categoryName = $category->name;
        $category->delete();
        return redirect()->route('admin.categories.index')->with('success', "Category '{$categoryName}' deleted successfully.");
    }
}
