<?php

namespace App\Http\Controllers;

use App\Models\Category;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Str;

class CategoryController extends Controller
{
    /**
     * Display a listing of the approved categories.
     */
    public function index()
    {
        // Admin category management page
        if (request()->is('admin/categories*')) {
            $categories = Category::latest()->paginate(10);

            $totalCategories = Category::count();
            $totalApproved   = Category::where('status', 'approved')->count();
            $totalPending    = Category::where('status', 'pending')->count();
            $totalRejected   = Category::where('status', 'rejected')->count();

            return view('admin.categories', compact(
                'categories',
                'totalCategories',
                'totalApproved',
                'totalPending',
                'totalRejected'
            ));
        }

        $categories = Category::where('status', 'approved')
            ->withCount(['projects' => function ($query) {
                $query->where('status', 'approved');
            }])
            ->orderBy('name', 'asc')
            ->get();
        return view('user.category', compact('categories'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('admin.categories-create');
    }

    /**
     * Store a newly created resource in storage.
     */
    // Save New Category
    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:100|unique:categories,name',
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

        Category::create([
            'name' => $validated['name'],
            'slug' => Str::slug($validated['name']),
            'description' => $validated['description'] ?? null,
            'image' => $imagePath,
            'status' => 'approved',
            'created_by' => null,
            'approved_by' => null,
            'approved_at' => now(),
        ]);

        return redirect()->route('admin.categories.index')->with('success', 'Category created successfully.');
    }

    /**
     * Display the specified resource.
     */
    public function show(string $slug)
    {
        $category = Category::where('slug', $slug)->where('status', 'approved')->firstorFail();

        return view('user.category-details', compact('category'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        $category = Category::findOrFail($id);

        return view('admin.categories-edit', compact('category'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $category = Category::findOrFail($id);

        $validated = $request->validate([
            'name' => 'required|string|max:100|unique:categories,name,' . $category->id,
            'slug' => 'required|string|max:120|unique:categories,slug,' . $category->id,
            'description' => 'nullable|string|max:500',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,webp,svg|max:2048',
        ]);

        $slug = Str::slug($validated['slug']);
        if (empty($slug)) {
            $slug = Str::slug($validated['name']);
        }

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
        $category = Category::findorFail($id);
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
