<?php

namespace App\Http\Controllers;

use App\Jobs\DetectProjectTechnologiesJob;
use App\Models\B2MultipartUpload;
use App\Models\Category;
use App\Models\Project;
use App\Models\ProjectAnalysis;
use App\Models\Technology;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;

class ProjectController extends Controller
{
    /**
     * Display a listing of the resource (Marketplace Catalog).
     */
    public function index(Request $request)
    {
        $query = Project::where('status', 'approved')
            ->with(['category.parent', 'technologies', 'images']);

        // 1. Text Search Filter (Title, Description, or Technology Name)
        if ($request->filled('search')) {
            $search = trim($request->input('search'));
            $query->where(function ($q) use ($search) {
                $q->where('title', 'like', "%{$search}%")
                    ->orWhere('description', 'like', "%{$search}%")
                    ->orWhereHas('technologies', function ($tq) use ($search) {
                        $tq->where('technologies.name', 'like', "%{$search}%")
                            ->orWhere('technologies.slug', 'like', "%{$search}%");
                    });
            });
        }

        // 2. Main Category Filter (Slug or ID)
        if ($request->filled('category')) {
            $catVal = $request->input('category');
            $mainCat = Category::where(function ($q) use ($catVal) {
                $q->where('slug', $catVal)
                    ->orWhere('id', $catVal)
                    ->orWhere('name', $catVal);
            })->first();

            if ($mainCat) {
                // Fetch all child subcategory IDs plus main category ID
                $categoryIds = $mainCat->children()->pluck('id')->push($mainCat->id)->all();
                $query->whereIn('category_id', $categoryIds);
            }
        }

        // 3. Subcategory Filter (Slug or ID)
        if ($request->filled('subcategory')) {
            $subVal = $request->input('subcategory');
            $subCat = Category::where(function ($q) use ($subVal) {
                $q->where('slug', $subVal)
                    ->orWhere('id', $subVal)
                    ->orWhere('name', $subVal);
            })->first();

            if ($subCat) {
                $query->where('category_id', $subCat->id);
            }
        }

        // 4. Technology Relational Filter (Single or Multiple: Comma-separated or Array)
        // Multi-select logic: AND logic (project must possess all specified technologies)
        if ($request->filled('technology')) {
            $techInput = $request->input('technology');
            $techSlugs = is_array($techInput)
                ? $techInput
                : array_filter(array_map('trim', explode(',', $techInput)));

            if (!empty($techSlugs)) {
                foreach ($techSlugs as $slug) {
                    $query->whereHas('technologies', function ($tq) use ($slug) {
                        $tq->where('technologies.slug', $slug)
                            ->orWhere('technologies.id', $slug)
                            ->orWhere('technologies.name', $slug);
                    });
                }
            }
        }

        // 5. Sorting
        $sort = $request->input('sort', 'newest');
        switch ($sort) {
            case 'price-low':
                $query->orderBy('price', 'asc');
                break;
            case 'price-high':
                $query->orderBy('price', 'desc');
                break;
            case 'oldest':
                $query->oldest();
                break;
            case 'newest':
            default:
                $query->latest();
                break;
        }

        $projects = $query->paginate(12)->withQueryString();

        $activeTechnologies = Technology::active()->orderBy('name', 'asc')->get();
        $mainCategories = Category::main()->approved()->with('approvedChildren')->orderBy('name', 'asc')->get();

        return view('user.projects', compact('projects', 'activeTechnologies', 'mainCategories'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $mainCategories = Category::main()
            ->approved()
            ->with(['approvedChildren' => fn ($q) => $q->orderBy('name')])
            ->orderBy('name')
            ->get();

        $categories = Category::where('status', 'approved')->orderBy('name')->get();
        $activeTechnologies = Technology::active()->orderBy('name')->get();

        return view('developer.projects.create', compact('mainCategories', 'categories', 'activeTechnologies'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $developer = Auth::guard('test')->user();

        // Extra authorization protection
        if (!$developer || $developer->role !== 'developer') {
            abort(403, 'Access denied. Developer account required.');
        }

        $validated = $request->validate(array_merge([
            'title' => 'required|string|max:150',
            'main_category_id' => [
                'nullable',
                Rule::exists('categories', 'id')->where(fn ($query) => $query->where('status', 'approved')->whereNull('parent_id')),
            ],
            'category_id' => [
                'required',
                Rule::exists('categories', 'id')->where(function ($query) use ($request) {
                    $query->where('status', 'approved');
                    if ($request->filled('main_category_id')) {
                        $query->where('parent_id', $request->main_category_id);
                    }
                }),
            ],
            'description' => 'required|string',
            'price' => 'required|numeric|min:0',
            'currency' => 'required|in:INR,USD,EUR,GBP,AUD,CAD',
            'thumbnail' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:5120',
            'gallery_images' => 'nullable|array|max:5',
            'gallery_images.*' => 'image|mimes:jpg,jpeg,png,webp|max:5120',
            'primary_image_index' => 'nullable|integer|min:0|max:4',
            'source_zip' => 'nullable|file|mimes:zip|max:51200', // 50MB max ZIP (legacy fallback)
            'b2_upload_session_id' => 'nullable|integer|exists:b2_multipart_uploads,id',
            'demo_url' => ['nullable', 'url:http,https', 'max:255'],
            'preview_type' => ['nullable', 'string', Rule::in(array_keys(Project::PREVIEW_TYPES))],
            'technologies' => 'nullable|array',
            'technologies.*' => [
                'integer',
                Rule::exists('technologies', 'id')->where(fn ($q) => $q->where('status', 'active')),
            ],
        ], \App\Services\ProjectDocumentationService::validationRules()), [
            'title.required' => 'The project title is required.',
            'title.max' => 'The project title may not be greater than 150 characters.',
            'category_id.required' => 'Please select a category for your project.',
            'category_id.exists' => 'The selected category is invalid or currently not approved for new projects.',
            'description.required' => 'Please provide a comprehensive project description.',
            'price.required' => 'A project price is required.',
            'price.numeric' => 'The price must be a valid number.',
            'price.min' => 'The price cannot be negative.',
            'currency.required' => 'Please select a currency.',
            'currency.in' => 'The selected currency is not supported.',
            'thumbnail.image' => 'The thumbnail must be an image file.',
            'thumbnail.mimes' => 'The thumbnail must be a file of type: JPG, JPEG, PNG, or WEBP.',
            'thumbnail.max' => 'The thumbnail may not be greater than 5 MB in size.',
            'gallery_images.array' => 'The gallery images must be an array of files.',
            'gallery_images.max' => 'You may upload a maximum of 5 gallery images.',
            'gallery_images.*.image' => 'Each gallery file must be an image.',
            'gallery_images.*.mimes' => 'Each gallery image must be a file of type: JPG, JPEG, PNG, or WEBP.',
            'gallery_images.*.max' => 'Each gallery image may not exceed 5 MB in size.',
            'source_zip.mimes' => 'The source code must be a valid compressed archive of type: ZIP.',
            'source_zip.max' => 'The source ZIP archive may not exceed 50 MB.',
            'demo_url.url' => 'The demo URL format is invalid. Please include http:// or https://.',
            'demo_url.max' => 'The demo URL may not be greater than 255 characters.',
        ]);

        // Generate unique slug
        $slug = $this->generateUniqueSlug($request->title);

        $uploadPath = public_path('uploads/projects');
        if (!is_dir($uploadPath)) {
            mkdir($uploadPath, 0755, true);
        }

        $uploadedFileNames = [];
        $galleryRecordsData = [];
        $thumbnailName = null;

        // Process gallery images if provided
        if ($request->hasFile('gallery_images')) {
            $galleryFiles = $request->file('gallery_images');
            $primaryIndex = (int) $request->input('primary_image_index', 0);

            foreach ($galleryFiles as $idx => $imgFile) {
                if ($imgFile && $imgFile->isValid()) {
                    $uniqueName = time() . '_' . uniqid() . '.' . $imgFile->getClientOriginalExtension();
                    $imgFile->move($uploadPath, $uniqueName);
                    $uploadedFileNames[] = $uniqueName;

                    $isPrimary = ($idx === $primaryIndex);
                    if ($isPrimary) {
                        $thumbnailName = $uniqueName;
                    }

                    $galleryRecordsData[] = [
                        'image_path' => $uniqueName,
                        'is_primary' => $isPrimary,
                        'sort_order' => $idx,
                    ];
                }
            }

            // If none marked primary yet (e.g. index out of range), mark first image primary
            if (!$thumbnailName && count($galleryRecordsData) > 0) {
                $galleryRecordsData[0]['is_primary'] = true;
                $thumbnailName = $galleryRecordsData[0]['image_path'];
            }
        }

        // Backward compatibility: single thumbnail input
        if (!$thumbnailName && $request->hasFile('thumbnail')) {
            $image = $request->file('thumbnail');
            if ($image && $image->isValid()) {
                $thumbnailName = time() . '_' . uniqid() . '.' . $image->getClientOriginalExtension();
                $image->move($uploadPath, $thumbnailName);
                $uploadedFileNames[] = $thumbnailName;

                $galleryRecordsData[] = [
                    'image_path' => $thumbnailName,
                    'is_primary' => true,
                    'sort_order' => 0,
                ];
            }
        }

        // Resolve source_zip: check for completed B2 multipart session first, fallback to legacy local upload
        $sourceZipPath = null;
        $sourceZipDisk = 'local';
        $b2UploadSession = null;

        if ($request->filled('b2_upload_session_id')) {
            $b2UploadSession = B2MultipartUpload::where('id', $request->input('b2_upload_session_id'))
                ->where('developer_id', $developer->id)
                ->where('status', 'completed')
                ->whereNull('consumed_at')
                ->first();

            if (!$b2UploadSession) {
                return back()->withErrors(['source_zip' => 'The selected cloud upload session is invalid, expired, or has already been attached to a project.'])->withInput();
            }

            $sourceZipPath = $b2UploadSession->object_key;
            $sourceZipDisk = 'b2';
        } elseif ($request->hasFile('source_zip')) {
            $zipFile = $request->file('source_zip');
            $uniqueZipName = 'zip_' . time() . '_' . Str::random(16) . '.zip';
            $sourceZipPath = $zipFile->storeAs('projects/zips', $uniqueZipName, 'local');
            $sourceZipDisk = 'local';
        }

        $project = null;

        // Wrap database insertion in a transaction with cleanup if it fails
        try {
            DB::transaction(function () use ($developer, $request, $slug, $thumbnailName, $sourceZipPath, $sourceZipDisk, $b2UploadSession, $galleryRecordsData, &$project) {
                // Developer ID is strictly assigned from the authenticated test guard
                $project = Project::create([
                    'developer_id' => $developer->id,
                    'category_id' => $request->category_id,
                    'title' => $request->title,
                    'slug' => $slug,
                    'description' => $request->description,
                    'price' => $request->price,
                    'currency' => $request->currency,
                    'thumbnail' => $thumbnailName,
                    'source_zip' => $sourceZipPath,
                    'source_zip_disk' => $sourceZipDisk,
                    'demo_url' => $request->demo_url,
                    'preview_type' => $request->input('preview_type') ?: null,
                    'status' => 'pending',
                ]);

                // Atomically consume B2 upload session
                if ($b2UploadSession) {
                    $b2UploadSession->update([
                        'consumed_at' => now(),
                        'project_id' => $project->id,
                    ]);
                }

                // Create project_images gallery records
                foreach ($galleryRecordsData as $record) {
                    \App\Models\ProjectImage::create([
                        'project_id' => $project->id,
                        'image_path' => $record['image_path'],
                        'is_primary' => $record['is_primary'],
                        'sort_order' => $record['sort_order'],
                    ]);
                }

                if ($sourceZipPath) {
                    ProjectAnalysis::create([
                        'project_id' => $project->id,
                        'status' => 'pending',
                    ]);
                }

                // Synchronize developer-selected technologies
                if ($request->has('technologies')) {
                    $techIds = array_filter(array_map('intval', (array) $request->input('technologies', [])));
                    $project->technologies()->sync($techIds);
                }

                // Synchronize project documentation & files
                $docFilesToDelete = [];
                app(\App\Services\ProjectDocumentationService::class)->sync($request, $project, $docFilesToDelete);
            });
        } catch (\Throwable $e) {
            // Clean up newly uploaded image files if database insertion failed
            foreach ($uploadedFileNames as $fName) {
                $filePath = $uploadPath . DIRECTORY_SEPARATOR . $fName;
                if (is_file($filePath)) {
                    @unlink($filePath);
                }
            }

            // Clean up stored private ZIP if database insertion failed (local only)
            if ($sourceZipPath && $sourceZipDisk === 'local' && Storage::disk('local')->exists($sourceZipPath)) {
                Storage::disk('local')->delete($sourceZipPath);
            }

            throw $e;
        }

        // Dispatch automated technology detection job
        if ($project && $sourceZipPath) {
            DetectProjectTechnologiesJob::dispatch($project->id);
        }

        // Notify all admins of new project submission
        if ($project) {
            foreach (\App\Models\Admin::all() as $admin) {
                $admin->notify(new \App\Notifications\AdminNotification([
                    'type' => 'project_submitted',
                    'title' => $project->title,
                    'message' => ($developer->name ?? 'A developer') . ' submitted a new project for review.',
                    'url' => route('admin.projects.show', $project->id),
                    'related_id' => $project->id,
                ]));
            }
        }

        return redirect()->route('developer.projects.index')->with('success', 'Project submitted successfully and is waiting for admin approval.');
    }

    /**
     * Display the specified resource.
     */
    public function show(string $slug)
    {
        $project = Project::where('slug', $slug)
            ->where('status', 'approved')
            ->with(['developer', 'category', 'analysis', 'images', 'technologies'])
            ->firstOrFail();

        $relatedProjects = Project::where('status', 'approved')
            ->where('id', '!=', $project->id)
            ->when($project->category_id, fn ($q) => $q->where('category_id', $project->category_id))
            ->with(['developer', 'category', 'images', 'technologies'])
            ->latest()
            ->limit(4)
            ->get();

        $reviews = \App\Models\ProjectReview::where('project_id', $project->id)
            ->where('is_hidden', false)
            ->with('buyer:id,name')
            ->latest()
            ->get();

        $totalReviews = $reviews->count();
        $averageRating = $totalReviews > 0 ? round($reviews->avg('rating'), 1) : 0.0;
        $ratingDistribution = [];
        for ($star = 5; $star >= 1; $star--) {
            $count = $reviews->where('rating', $star)->count();
            $ratingDistribution[$star] = [
                'count' => $count,
                'percent' => $totalReviews > 0 ? round(($count / $totalReviews) * 100) : 0,
            ];
        }

        $buyerReview = null;
        $canReview = false;
        $buyer = Auth::guard('test')->user();
        if ($buyer && $buyer->role === 'buyer' && (int) $project->developer_id !== (int) $buyer->id) {
            $buyerReview = \App\Models\ProjectReview::where('project_id', $project->id)
                ->where('buyer_id', $buyer->id)
                ->first();

            if (!$buyerReview) {
                $canReview = \App\Models\Order::where('buyer_id', $buyer->id)
                    ->where('status', 'paid')
                    ->whereHas('items', fn ($q) => $q->where('project_id', $project->id))
                    ->exists();
            }
        }

        return view('user.project-details', compact(
            'project',
            'relatedProjects',
            'reviews',
            'totalReviews',
            'averageRating',
            'ratingDistribution',
            'canReview',
            'buyerReview'
        ));
    }

    public function downloadDocumentationFile(string $id, int $fileId)
    {
        $project = $this->findDeveloperProject($id);
        $file = $project->documentationFiles()->findOrFail($fileId);
        $disk = $file->storage_disk ?? 'local';

        if (!Storage::disk($disk)->exists($file->file_path)) {
            abort(404, 'Documentation file not found.');
        }

        return Storage::disk($disk)->download(
            $file->file_path,
            $file->original_name ?? basename($file->file_path)
        );
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        $project = $this->findDeveloperProject($id);
        $project->load(['category.parent', 'analysis', 'images', 'technologies']);

        $mainCategories = Category::main()
            ->approved()
            ->with(['approvedChildren' => fn ($q) => $q->orderBy('name')])
            ->orderBy('name')
            ->get();

        $categories = Category::where('status', 'approved')
            ->orderBy('name')
            ->get();

        $activeTechnologies = Technology::active()->orderBy('name')->get();

        return view('developer.projects.edit', compact(
            'project',
            'mainCategories',
            'categories',
            'activeTechnologies'
        ));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $project = $this->findDeveloperProject($id);

        $validated = $request->validate(array_merge([
            'title' => 'required|string|max:150',
            'main_category_id' => [
                'nullable',
                Rule::exists('categories', 'id')->where(fn ($query) => $query->where('status', 'approved')->whereNull('parent_id')),
            ],
            'category_id' => [
                'required',
                Rule::exists('categories', 'id')->where(function ($query) use ($request) {
                    $query->where('status', 'approved');
                    if ($request->filled('main_category_id')) {
                        $query->where('parent_id', $request->main_category_id);
                    }
                }),
            ],
            'description' => 'required|string',
            'price' => 'required|numeric|min:0',
            'currency' => 'required|in:INR,USD,EUR,GBP,AUD,CAD',
            'thumbnail' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:5120',
            'gallery_images' => 'nullable|array|max:5',
            'gallery_images.*' => 'image|mimes:jpg,jpeg,png,webp|max:5120',
            'primary_image_id' => 'nullable|integer',
            'remove_images' => 'nullable|array',
            'remove_images.*' => 'integer',
            'image_order' => 'nullable|array',
            'image_order.*' => 'integer',
            'source_zip' => 'nullable|file|mimes:zip|max:51200',
            'b2_upload_session_id' => 'nullable|integer|exists:b2_multipart_uploads,id',
            'demo_url' => ['nullable', 'url:http,https', 'max:255'],
            'preview_type' => ['nullable', 'string', Rule::in(array_keys(Project::PREVIEW_TYPES))],
            'technologies' => 'nullable|array',
            'technologies.*' => [
                'integer',
                Rule::exists('technologies', 'id')->where(fn ($q) => $q->where('status', 'active')),
            ],
        ], \App\Services\ProjectDocumentationService::validationRules()), [
            'title.required' => 'The project title is required.',
            'title.max' => 'The project title may not be greater than 150 characters.',
            'category_id.required' => 'Please select a category for your project.',
            'category_id.exists' => 'The selected category is invalid or currently not approved for new projects.',
            'description.required' => 'Please provide a comprehensive project description.',
            'price.required' => 'A project price is required.',
            'price.numeric' => 'The price must be a valid number.',
            'price.min' => 'The price cannot be negative.',
            'currency.required' => 'Please select a currency.',
            'currency.in' => 'The selected currency is not supported.',
            'thumbnail.image' => 'The thumbnail must be an image file.',
            'thumbnail.mimes' => 'The thumbnail must be a file of type: JPG, JPEG, PNG, or WEBP.',
            'thumbnail.max' => 'The thumbnail may not be greater than 5 MB in size.',
            'gallery_images.array' => 'The gallery images must be an array of files.',
            'gallery_images.max' => 'You may upload a maximum of 5 gallery images.',
            'gallery_images.*.image' => 'Each gallery file must be an image.',
            'gallery_images.*.mimes' => 'Each gallery image must be a file of type: JPG, JPEG, PNG, or WEBP.',
            'gallery_images.*.max' => 'Each gallery image may not exceed 5 MB in size.',
            'source_zip.mimes' => 'The source code must be a valid compressed archive of type: ZIP.',
            'source_zip.max' => 'The source ZIP archive may not exceed 50 MB.',
            'demo_url.url' => 'The demo URL format is invalid. Please include http:// or https://.',
            'demo_url.max' => 'The demo URL may not be greater than 255 characters.',
        ]);

        // Enforce total image limit (existing minus removed plus new <= 5)
        $currentImageCount = $project->images()->count();
        $removeCount = 0;
        if (!empty($validated['remove_images'])) {
            $removeCount = $project->images()->whereIn('id', $validated['remove_images'])->count();
        }
        $newFilesCount = $request->hasFile('gallery_images') ? count($request->file('gallery_images')) : 0;
        if (($currentImageCount - $removeCount + $newFilesCount) > 5) {
            return back()->withErrors(['gallery_images' => 'A project can have at most 5 gallery images in total.'])->withInput();
        }

        // Regenerate slug only if the title has changed; preserve existing slug otherwise
        if (trim($project->title) !== trim($validated['title'])) {
            $validated['slug'] = $this->generateUniqueSlug($validated['title'], $project->id);
        }

        // Always prevent developer_id tampering
        unset($validated['developer_id']);

        $uploadPath = public_path('uploads/projects');
        if (!is_dir($uploadPath)) {
            mkdir($uploadPath, 0755, true);
        }

        $newlyUploadedFiles = [];
        $newGalleryRecords = [];

        // 1. Process newly uploaded gallery images
        if ($request->hasFile('gallery_images')) {
            $maxSort = (int) $project->images()->max('sort_order');
            foreach ($request->file('gallery_images') as $i => $imgFile) {
                if ($imgFile && $imgFile->isValid()) {
                    $uName = time() . '_' . uniqid() . '.' . $imgFile->getClientOriginalExtension();
                    $imgFile->move($uploadPath, $uName);
                    $newlyUploadedFiles[] = $uName;

                    $newGalleryRecords[] = [
                        'image_path' => $uName,
                        'is_primary' => false,
                        'sort_order' => $maxSort + $i + 1,
                    ];
                }
            }
        }

        // Prepare image paths for safe post-transaction physical deletion
        $filesToDeleteAfterCommit = [];

        // Process legacy single thumbnail upload if sent
        if ($request->hasFile('thumbnail')) {
            $image = $request->file('thumbnail');
            if ($image && $image->isValid()) {
                $uName = time() . '_' . uniqid() . '.' . $image->getClientOriginalExtension();
                $image->move($uploadPath, $uName);
                $newlyUploadedFiles[] = $uName;

                // Mark previous project thumbnail for deletion if it exists
                if (!empty($project->thumbnail)) {
                    $filesToDeleteAfterCommit[] = $project->thumbnail;
                }

                $validated['thumbnail'] = $uName;

                $newGalleryRecords[] = [
                    'image_path' => $uName,
                    'is_primary' => true,
                    'sort_order' => 0,
                ];
            }
        }

        // Handle replacement source ZIP: check for completed B2 multipart session first, fallback to legacy local upload
        $oldZipPath = $project->source_zip;
        $oldZipDisk = $project->source_zip_disk ?? 'local';
        $newZipPath = $oldZipPath;
        $newZipDisk = $oldZipDisk;
        $uploadedNewZip = false;
        $b2UpdateSession = null;

        if ($request->filled('b2_upload_session_id')) {
            $b2UpdateSession = B2MultipartUpload::where('id', $request->input('b2_upload_session_id'))
                ->where('developer_id', $project->developer_id)
                ->where('status', 'completed')
                ->whereNull('consumed_at')
                ->first();

            if (!$b2UpdateSession) {
                return back()->withErrors(['source_zip' => 'The selected cloud upload session is invalid, expired, or has already been attached to a project.'])->withInput();
            }

            $newZipPath = $b2UpdateSession->object_key;
            $newZipDisk = 'b2';
            $uploadedNewZip = true;
        } elseif ($request->hasFile('source_zip')) {
            $zipFile = $request->file('source_zip');
            $uniqueZipName = 'zip_' . time() . '_' . Str::random(16) . '.zip';
            $newZipPath = $zipFile->storeAs('projects/zips', $uniqueZipName, 'local');
            $newZipDisk = 'local';
            $uploadedNewZip = true;
        }

        $validated['source_zip'] = $newZipPath;
        $validated['source_zip_disk'] = $newZipDisk;
        $validated['status'] = 'pending';

        try {
            DB::transaction(function () use (
                $project,
                $validated,
                $newGalleryRecords,
                $uploadedNewZip,
                $b2UpdateSession,
                $request,
                &$filesToDeleteAfterCommit
            ) {
                // If a new legacy thumbnail or new gallery images are set as primary, unmark previous primaries
                if (!empty($validated['thumbnail'])) {
                    $project->images()->update(['is_primary' => false]);
                }

                // Consume B2 upload session
                if ($b2UpdateSession) {
                    $b2UpdateSession->update([
                        'consumed_at' => now(),
                        'project_id' => $project->id,
                    ]);
                }

                // Remove selected existing images
                if (!empty($validated['remove_images'])) {
                    $imagesToDelete = $project->images()->whereIn('id', $validated['remove_images'])->get();
                    foreach ($imagesToDelete as $img) {
                        $filesToDeleteAfterCommit[] = $img->image_path;
                        $img->delete();
                    }
                }

                // Insert newly uploaded images into project_images
                $createdRecords = [];
                foreach ($newGalleryRecords as $rec) {
                    $createdRecords[] = \App\Models\ProjectImage::create([
                        'project_id' => $project->id,
                        'image_path' => $rec['image_path'],
                        'is_primary' => $rec['is_primary'],
                        'sort_order' => $rec['sort_order'],
                    ]);
                }

                // Handle reordering: supports both [imgId => sortOrder] or [sortOrder => imgId]
                if (!empty($validated['image_order'])) {
                    foreach ($validated['image_order'] as $key => $val) {
                        if ($project->images()->where('id', $key)->exists()) {
                            // Format: [imageId => sortOrder]
                            $project->images()->where('id', $key)->update(['sort_order' => (int) $val]);
                        } else {
                            // Format: [sortOrder => imageId]
                            $project->images()->where('id', $val)->update(['sort_order' => (int) $key]);
                        }
                    }
                }

                // Handle primary image selection
                if (!empty($validated['primary_image_id'])) {
                    $targetPrimary = $project->images()->where('id', $validated['primary_image_id'])->first();
                    if ($targetPrimary) {
                        $project->images()->update(['is_primary' => false]);
                        $targetPrimary->update(['is_primary' => true]);
                    }
                } elseif (count($createdRecords) > 0 && empty($validated['thumbnail'])) {
                    // If no primary explicitly picked but new images added and no prior primary left
                    $hasAnyPrimary = $project->images()->where('is_primary', true)->exists();
                    if (!$hasAnyPrimary) {
                        $firstRecord = $project->images()->orderBy('sort_order', 'asc')->first();
                        if ($firstRecord) {
                            $firstRecord->update(['is_primary' => true]);
                        }
                    }
                }

                // Synchronize projects.thumbnail with current primary gallery image
                $currentPrimary = $project->images()->where('is_primary', true)->first();
                if ($currentPrimary) {
                    $validated['thumbnail'] = $currentPrimary->image_path;
                } elseif (!isset($validated['thumbnail'])) {
                    $firstImg = $project->images()->orderBy('sort_order', 'asc')->first();
                    if ($firstImg) {
                        $firstImg->update(['is_primary' => true]);
                        $validated['thumbnail'] = $firstImg->image_path;
                    }
                }

                // Update project record
                $project->update($validated);

                // Synchronize developer-selected technologies
                if ($request->has('technologies')) {
                    $techIds = array_filter(array_map('intval', (array) $request->input('technologies', [])));
                    $project->technologies()->sync($techIds);
                }

                if ($uploadedNewZip) {
                    ProjectAnalysis::updateOrCreate(
                        ['project_id' => $project->id],
                        ['status' => 'pending', 'detected_technologies' => null, 'error_message' => null]
                    );
                }

                // Synchronize project documentation & files
                $docFilesToDeleteAfterCommit = [];
                app(\App\Services\ProjectDocumentationService::class)->sync($request, $project, $docFilesToDeleteAfterCommit);
                if (!empty($docFilesToDeleteAfterCommit)) {
                    app(\App\Services\ProjectDocumentationService::class)->deleteStoredFiles($docFilesToDeleteAfterCommit);
                }
            });
        } catch (\Throwable $e) {
            // Clean up newly uploaded replacement files if database update fails
            foreach ($newlyUploadedFiles as $fName) {
                $fPath = $uploadPath . DIRECTORY_SEPARATOR . $fName;
                if (is_file($fPath)) {
                    @unlink($fPath);
                }
            }

            if ($uploadedNewZip && $newZipPath && $newZipDisk === 'local' && Storage::disk('local')->exists($newZipPath)) {
                Storage::disk('local')->delete($newZipPath);
            }

            throw $e;
        }

        // Delete previous removed files ONLY after database transaction succeeds
        foreach ($filesToDeleteAfterCommit as $delFileName) {
            $delPath = $uploadPath . DIRECTORY_SEPARATOR . $delFileName;
            if (is_file($delPath)) {
                @unlink($delPath);
            }
        }

        // Only delete the previous source ZIP after the database update succeeds
        if ($uploadedNewZip && $oldZipPath && $oldZipPath !== $newZipPath) {
            $oldDisk = $oldZipDisk ?? 'local';
            try {
                if (Storage::disk($oldDisk)->exists($oldZipPath)) {
                    Storage::disk($oldDisk)->delete($oldZipPath);
                }
            } catch (\Throwable $diskEx) {
                // Ignore storage deletion errors for old zip so update response is not broken
            }
        }

        // Dispatch analysis if new ZIP was uploaded
        if ($uploadedNewZip) {
            DetectProjectTechnologiesJob::dispatch($project->id);
        }

        // Notify all admins of project update for review
        foreach (\App\Models\Admin::all() as $admin) {
            $admin->notify(new \App\Notifications\AdminNotification([
                'type' => 'project_updated',
                'title' => $project->title,
                'message' => 'A developer updated this project and submitted it for review.',
                'url' => route('admin.projects.show', $project->id),
                'related_id' => $project->id,
            ]));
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
        $project->load('images');

        $uploadPath = public_path('uploads/projects');

        // Collect all image paths to delete physically
        $imagesToDelete = [];
        if (!empty($project->thumbnail)) {
            $imagesToDelete[] = $project->thumbnail;
        }
        foreach ($project->images as $img) {
            $imagesToDelete[] = $img->image_path;
        }
        $imagesToDelete = array_unique($imagesToDelete);

        // Delete the physical gallery and thumbnail image files
        foreach ($imagesToDelete as $imgName) {
            $imagePath = $uploadPath . DIRECTORY_SEPARATOR . $imgName;
            if (is_file($imagePath)) {
                @unlink($imagePath);
            }
        }

        // Delete the private source ZIP if it exists
        if ($project->source_zip) {
            $zipDisk = $project->source_zip_disk ?? 'local';
            try {
                if (Storage::disk($zipDisk)->exists($project->source_zip)) {
                    Storage::disk($zipDisk)->delete($project->source_zip);
                }
            } catch (\Throwable $e) {
                // Ignore storage deletion errors on cascade delete
            }
        }

        // Delete the project record (cascade deletes project_images)
        $project->delete();

        return redirect()
            ->route('developer.projects.index')
            ->with('success', 'Project and its files deleted successfully.');
    }

    // Developer My Projects
    public function myProjects(Request $request)
    {
        $developer = Auth::guard('test')->user();

        abort_unless($developer && $developer->role === 'developer', 403, 'Access denied. Developer account required.');

        $query = Project::where('developer_id', $developer->id)->with(['category', 'analysis', 'images']);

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

        $projects = (clone $query)->latest()->paginate(6)->withQueryString();

        $totalProjects = Project::where('developer_id', $developer->id)->count();

        $approvedProjects = Project::where('developer_id', $developer->id)->where('status', 'approved')->count();

        $pendingProjects = Project::where('developer_id', $developer->id)->where('status', 'pending')->count();

        $rejectedProjects = Project::where('developer_id', $developer->id)->where('status', 'rejected')->count();

        $categories = Category::approved()->orderBy('name', 'asc')->get();

        return view('developer.projects.index', compact(
            'developer',
            'projects',
            'totalProjects',
            'approvedProjects',
            'pendingProjects',
            'rejectedProjects',
            'categories'
        ));
    }

    /**
     * Find a project owned strictly by the authenticated developer.
     */
    private function findDeveloperProject(string $id): Project
    {
        $developer = Auth::guard('test')->user();
        abort_unless($developer && $developer->role === 'developer', 403, 'Access denied. Developer account required.');

        $project = Project::find($id);
        if (!$project) {
            abort(404, 'Project not found.');
        }

        // Strict authorization check: project must belong to the authenticated developer
        if ((int)$project->developer_id !== (int)$developer->id) {
            abort(403, 'Unauthorized action. You can only manage your own projects.');
        }

        return $project;
    }

    /**
     * Generate a unique slug based on title, handling duplicate titles and ignoring an existing project id.
     */
    private function generateUniqueSlug(string $title, ?int $ignoreId = null): string
    {
        $baseSlug = Str::slug($title);
        if (empty($baseSlug)) {
            $baseSlug = 'project-' . time();
        }

        $slug = $baseSlug;
        $counter = 1;

        while (
            Project::where('slug', $slug)
                ->when($ignoreId, fn($q) => $q->where('id', '!=', $ignoreId))
                ->exists()
        ) {
            $slug = $baseSlug . '-' . $counter++;
        }

        return $slug;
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

    /**
     * Get real-time technology analysis status for a developer's project (AJAX polling endpoint).
     */
    public function analysisStatus(string $id): JsonResponse
    {
        $project = $this->findDeveloperProject($id);
        $project->load('analysis');

        $analysis = $project->analysis;

        return response()->json([
            'success' => true,
            'project_id' => $project->id,
            'status' => $analysis ? $analysis->status : 'none',
            'scanned_at' => $analysis && $analysis->scanned_at ? $analysis->scanned_at->toIso8601String() : null,
            'detected_technologies' => $analysis && $analysis->status === 'completed' ? ($analysis->detected_technologies ?? []) : [],
            'error_message' => $analysis ? $analysis->error_message : null,
        ]);
    }
}



