<?php

namespace App\Services\AI;

use App\Models\Category;
use App\Models\Order;
use App\Models\Project;
use App\Models\ProjectDownload;
use App\Models\Technology;
use App\Models\WithdrawalRequest;
use App\Services\DeveloperBalanceService;

class MarketplaceAssistantTools
{
    public function __construct(
        protected DeveloperBalanceService $balanceService,
        protected MarketplaceKnowledgeBase $knowledgeBase
    ) {}

    /**
     * Return Gemini functionDeclarations allowed for the given role.
     */
    public function declarationsForRole(string $role): array
    {
        $declarations = [
            [
                'name' => 'search_projects',
                'description' => 'Search approved marketplace software projects by keyword, category, technology, budget, or demo availability.',
                'parameters' => [
                    'type' => 'OBJECT',
                    'properties' => [
                        'query' => ['type' => 'STRING', 'description' => 'Search keyword for title or description'],
                        'category' => ['type' => 'STRING', 'description' => 'Category or subcategory name or slug'],
                        'technology' => ['type' => 'STRING', 'description' => 'Technology name or slug (e.g. Laravel, React, Python)'],
                        'max_price' => ['type' => 'NUMBER', 'description' => 'Maximum price filter'],
                        'min_price' => ['type' => 'NUMBER', 'description' => 'Minimum price filter'],
                        'has_demo' => ['type' => 'BOOLEAN', 'description' => 'Only return projects with a demo/preview URL'],
                    ],
                ],
            ],
            [
                'name' => 'get_project_details',
                'description' => 'Get public details for a specific approved project by slug or ID.',
                'parameters' => [
                    'type' => 'OBJECT',
                    'properties' => [
                        'slug' => ['type' => 'STRING', 'description' => 'Project slug'],
                        'project_id' => ['type' => 'INTEGER', 'description' => 'Project ID'],
                    ],
                ],
            ],
            [
                'name' => 'get_marketplace_categories',
                'description' => 'List approved marketplace categories and subcategories.',
                'parameters' => ['type' => 'OBJECT', 'properties' => (object) []],
            ],
            [
                'name' => 'get_technology_catalog',
                'description' => 'List active technologies supported in the marketplace.',
                'parameters' => ['type' => 'OBJECT', 'properties' => (object) []],
            ],
            [
                'name' => 'get_platform_faq',
                'description' => 'Get verified DevMarket Lite platform policies and how-to information (buying, selling, approvals, downloads, support).',
                'parameters' => [
                    'type' => 'OBJECT',
                    'properties' => [
                        'topic' => ['type' => 'STRING', 'description' => 'Topic such as buying, selling, downloads, approval, support'],
                    ],
                ],
            ],
            [
                'name' => 'compare_projects',
                'description' => 'Compare two or more approved marketplace projects side-by-side by IDs or slugs.',
                'parameters' => [
                    'type' => 'OBJECT',
                    'properties' => [
                        'project_ids' => [
                            'type' => 'ARRAY',
                            'items' => ['type' => 'INTEGER'],
                            'description' => 'List of approved project IDs to compare (2-4)',
                        ],
                        'slugs' => [
                            'type' => 'ARRAY',
                            'items' => ['type' => 'STRING'],
                            'description' => 'List of approved project slugs to compare (2-4)',
                        ],
                    ],
                ],
            ],
        ];

        if ($role === 'buyer') {
            $declarations[] = [
                'name' => 'get_buyer_orders',
                'description' => 'Get the authenticated buyer\'s own recent orders and payment statuses.',
                'parameters' => ['type' => 'OBJECT', 'properties' => (object) []],
            ];
            $declarations[] = [
                'name' => 'get_buyer_download_status',
                'description' => 'Check download eligibility and recent downloads for the authenticated buyer\'s purchased projects.',
                'parameters' => ['type' => 'OBJECT', 'properties' => (object) []],
            ];
            $declarations[] = [
                'name' => 'get_buyer_reviews',
                'description' => 'List the authenticated buyer\'s own submitted project reviews.',
                'parameters' => ['type' => 'OBJECT', 'properties' => (object) []],
            ];
        }

        if ($role === 'developer') {
            $declarations[] = [
                'name' => 'get_developer_projects',
                'description' => 'List the authenticated developer\'s own project listings and approval statuses.',
                'parameters' => ['type' => 'OBJECT', 'properties' => (object) []],
            ];
            $declarations[] = [
                'name' => 'get_developer_earnings',
                'description' => 'Get the authenticated developer\'s authoritative gross sales, commission, net earnings, and available balance.',
                'parameters' => [
                    'type' => 'OBJECT',
                    'properties' => [
                        'currency' => ['type' => 'STRING', 'description' => 'Currency code, default INR'],
                    ],
                ],
            ];
            $declarations[] = [
                'name' => 'get_developer_withdrawals',
                'description' => 'List the authenticated developer\'s own withdrawal requests and statuses.',
                'parameters' => ['type' => 'OBJECT', 'properties' => (object) []],
            ];
            $declarations[] = [
                'name' => 'get_developer_sales',
                'description' => 'List the authenticated developer\'s recent paid project sales.',
                'parameters' => ['type' => 'OBJECT', 'properties' => (object) []],
            ];
            $declarations[] = [
                'name' => 'get_developer_performance_summary',
                'description' => 'Get the authenticated developer\'s project counts, total sales, and authoritative earnings summary.',
                'parameters' => ['type' => 'OBJECT', 'properties' => (object) []],
            ];
        }

        if (in_array($role, ['buyer', 'developer', 'admin'], true)) {
            $declarations[] = [
                'name' => 'get_my_notifications',
                'description' => 'Retrieve and summarize the authenticated user\'s own recent notifications (read-only).',
                'parameters' => [
                    'type' => 'OBJECT',
                    'properties' => [
                        'limit' => ['type' => 'INTEGER', 'description' => 'Number of recent notifications to return (max 10, default 5)'],
                        'unread_only' => ['type' => 'BOOLEAN', 'description' => 'If true, return only unread notifications'],
                        'category' => ['type' => 'STRING', 'description' => 'Optional category/type filter such as order, project, withdrawal, message'],
                    ],
                ],
            ];
        }

        return $declarations;
    }

    /**
     * Execute an allowlisted read-only tool with strict role & ownership checks.
     *
     * @return array{result: array, projects?: array}
     */
    public function execute(string $name, array $args, ?int $userId, string $guard, string $role): array
    {
        return match ($name) {
            'search_projects' => $this->searchProjects($args),
            'get_project_details' => $this->getProjectDetails($args),
            'get_marketplace_categories' => ['result' => $this->getMarketplaceCategories()],
            'get_technology_catalog' => ['result' => $this->getTechnologyCatalog()],
            'get_platform_faq' => ['result' => $this->getPlatformFaq((string) ($args['topic'] ?? ''))],
            'compare_projects' => $this->compareProjects($args),
            'get_buyer_orders' => $this->getBuyerOrders($userId, $guard, $role),
            'get_buyer_download_status' => $this->getBuyerDownloadStatus($userId, $guard, $role),
            'get_buyer_reviews' => $this->getBuyerReviews($userId, $guard, $role),
            'get_developer_projects' => $this->getDeveloperProjects($userId, $guard, $role),
            'get_developer_earnings' => $this->getDeveloperEarnings($args, $userId, $guard, $role),
            'get_developer_withdrawals' => $this->getDeveloperWithdrawals($userId, $guard, $role),
            'get_developer_sales' => $this->getDeveloperSales($userId, $guard, $role),
            'get_developer_performance_summary' => $this->getDeveloperPerformanceSummary($userId, $guard, $role),
            'get_my_notifications' => $this->getMyNotifications($args, $userId, $guard, $role),
            default => ['result' => ['error' => 'Tool not allowed.']],
        };
    }

    protected function searchProjects(array $args): array
    {
        $query = Project::query()
            ->where('status', 'approved')
            ->with(['category:id,name,slug', 'technologies:id,name,slug', 'developer:id,name'])
            ->latest();

        if (!empty($args['query'])) {
            $term = mb_substr(trim((string) $args['query']), 0, 100);
            $query->where(function ($q) use ($term) {
                $q->where('title', 'like', "%{$term}%")
                  ->orWhere('description', 'like', "%{$term}%");
            });
        }

        if (!empty($args['category'])) {
            $cat = mb_substr(trim((string) $args['category']), 0, 80);
            $query->whereHas('category', function ($q) use ($cat) {
                $q->where('name', 'like', "%{$cat}%")
                  ->orWhere('slug', 'like', "%{$cat}%");
            });
        }

        if (!empty($args['technology'])) {
            $tech = mb_substr(trim((string) $args['technology']), 0, 60);
            $query->whereHas('technologies', function ($q) use ($tech) {
                $q->where('name', 'like', "%{$tech}%")
                  ->orWhere('slug', 'like', "%{$tech}%");
            });
        }

        $minPrice = isset($args['min_price']) && is_numeric($args['min_price']) ? max(0, (float) $args['min_price']) : null;
        $maxPrice = isset($args['max_price']) && is_numeric($args['max_price']) ? max(0, (float) $args['max_price']) : null;

        if ($minPrice !== null && $maxPrice !== null && $minPrice > $maxPrice) {
            return ['result' => ['error' => 'Invalid price range: min_price cannot exceed max_price.']];
        }

        if ($minPrice !== null) {
            $query->where('price', '>=', $minPrice);
        }

        if ($maxPrice !== null) {
            $query->where('price', '<=', $maxPrice);
        }

        if (!empty($args['has_demo'])) {
            $query->whereNotNull('demo_url')->where('demo_url', '!=', '');
        }

        $projects = $query->limit(6)->get()->map(fn (Project $p) => [
            'id' => $p->id,
            'title' => $p->title,
            'slug' => $p->slug,
            'url' => route('project.show', $p->slug),
            'price' => (float) $p->price,
            'currency' => $p->currency ?? 'INR',
            'category' => $p->category?->name,
            'technologies' => $p->technologies->pluck('name')->values()->all(),
            'has_demo' => !empty($p->demo_url)
                && filter_var($p->demo_url, FILTER_VALIDATE_URL) !== false
                && in_array(strtolower((string) parse_url($p->demo_url, PHP_URL_SCHEME)), ['http', 'https'], true),
            'thumbnail' => $p->thumbnail ? asset('uploads/' . $p->thumbnail) : null,
            'developer' => $p->developer?->name,
        ])->values()->all();

        return [
            'result' => ['count' => count($projects), 'projects' => $projects],
            'projects' => $projects,
        ];
    }

    protected function getProjectDetails(array $args): array
    {
        $query = Project::where('status', 'approved')
            ->with(['category:id,name', 'technologies:id,name', 'developer:id,name']);

        if (!empty($args['slug'])) {
            $project = $query->where('slug', (string) $args['slug'])->first();
        } elseif (!empty($args['project_id'])) {
            $project = $query->where('id', (int) $args['project_id'])->first();
        } else {
            return ['result' => ['error' => 'Provide slug or project_id.']];
        }

        if (!$project) {
            return ['result' => ['error' => 'Approved project not found.']];
        }

        $data = [
            'id' => $project->id,
            'title' => $project->title,
            'slug' => $project->slug,
            'url' => route('project.show', $project->slug),
            'price' => (float) $project->price,
            'currency' => $project->currency ?? 'INR',
            'category' => $project->category?->name,
            'technologies' => $project->technologies->pluck('name')->values()->all(),
            'has_demo' => !empty($project->demo_url),
            'preview_type' => $project->previewTypeLabel(),
            'developer' => $project->developer?->name,
        ];

        return ['result' => $data, 'projects' => [$data]];
    }

    protected function getMarketplaceCategories(): array
    {
        $cats = Category::where('status', 'approved')
            ->whereNull('parent_id')
            ->with(['approvedChildren:id,parent_id,name,slug'])
            ->orderBy('name')
            ->limit(25)
            ->get(['id', 'name', 'slug']);

        return ['categories' => $cats->toArray()];
    }

    protected function getTechnologyCatalog(): array
    {
        $techs = Technology::active()->orderBy('name')->limit(40)->get(['id', 'name', 'slug']);
        return ['technologies' => $techs->toArray()];
    }

    protected function getPlatformFaq(string $topic): array
    {
        return $this->knowledgeBase->getByTopic($topic);
    }

    protected function getBuyerOrders(?int $userId, string $guard, string $role): array
    {
        if ($guard !== 'test' || $role !== 'buyer' || !$userId) {
            return ['result' => ['error' => 'Unauthorized: Buyer authentication required.']];
        }

        $orders = Order::where('buyer_id', $userId)
            ->with(['items:id,order_id,project_id,project_title_snapshot,unit_price,currency'])
            ->latest()
            ->limit(10)
            ->get(['id', 'order_number', 'status', 'subtotal_amount', 'currency', 'paid_at', 'created_at']);

        return ['result' => ['orders' => $orders->toArray()]];
    }

    protected function getBuyerDownloadStatus(?int $userId, string $guard, string $role): array
    {
        if ($guard !== 'test' || $role !== 'buyer' || !$userId) {
            return ['result' => ['error' => 'Unauthorized: Buyer authentication required.']];
        }

        $paidOrders = Order::where('buyer_id', $userId)
            ->where('status', 'paid')
            ->with('items:id,order_id,project_id,project_title_snapshot')
            ->latest()
            ->limit(10)
            ->get(['id', 'order_number', 'paid_at']);

        $downloadsCount = ProjectDownload::where('buyer_id', $userId)->count();

        return [
            'result' => [
                'purchased_orders' => $paidOrders->toArray(),
                'total_downloads' => $downloadsCount,
                'dashboard_url' => route('buyer.dashboard'),
            ],
        ];
    }

    protected function getDeveloperProjects(?int $userId, string $guard, string $role): array
    {
        if ($guard !== 'test' || $role !== 'developer' || !$userId) {
            return ['result' => ['error' => 'Unauthorized: Developer authentication required.']];
        }

        $projects = Project::where('developer_id', $userId)
            ->latest()
            ->limit(15)
            ->get(['id', 'title', 'slug', 'price', 'currency', 'status', 'created_at']);

        return ['result' => ['projects' => $projects->toArray()]];
    }

    protected function getDeveloperEarnings(array $args, ?int $userId, string $guard, string $role): array
    {
        if ($guard !== 'test' || $role !== 'developer' || !$userId) {
            return ['result' => ['error' => 'Unauthorized: Developer authentication required.']];
        }

        $currency = strtoupper(trim((string) ($args['currency'] ?? 'INR')));
        $summary = $this->balanceService->getBalanceSummary($userId, $currency);

        return ['result' => $summary];
    }

    protected function getDeveloperWithdrawals(?int $userId, string $guard, string $role): array
    {
        if ($guard !== 'test' || $role !== 'developer' || !$userId) {
            return ['result' => ['error' => 'Unauthorized: Developer authentication required.']];
        }

        $withdrawals = WithdrawalRequest::where('developer_id', $userId)
            ->latest()
            ->limit(10)
            ->get(['id', 'withdrawal_number', 'amount', 'currency', 'status', 'requested_at', 'processed_at']);

        return ['result' => ['withdrawals' => $withdrawals->toArray()]];
    }

    protected function getMyNotifications(array $args, ?int $userId, string $guard, string $role): array
    {
        if (!$userId || !in_array($role, ['buyer', 'developer', 'admin'], true)) {
            return ['result' => ['error' => 'Please sign in to view your notifications.']];
        }

        $owner = match ($guard) {
            'admin' => \App\Models\Admin::find($userId),
            'test' => \App\Models\Registration::find($userId),
            default => null,
        };

        if (!$owner) {
            return ['result' => ['error' => 'Unauthorized: Account not found.']];
        }

        $limit = max(1, min(10, (int) ($args['limit'] ?? 5)));
        $unreadOnly = (bool) ($args['unread_only'] ?? false);
        $category = trim((string) ($args['category'] ?? ''));

        $query = $owner->notifications()->latest();

        if ($unreadOnly) {
            $query->whereNull('read_at');
        }

        if ($category !== '') {
            $like = '%' . str_replace(['%', '_'], ['\\%', '\\_'], $category) . '%';
            $query->where(function ($q) use ($like) {
                $q->where('data->type', 'like', $like)
                    ->orWhere('data->category', 'like', $like)
                    ->orWhere('data->title', 'like', $like);
            });
        }

        $notifications = $query->limit($limit)->get()->map(function ($n) {
            $data = is_array($n->data) ? $n->data : [];
            $type = (string) ($data['type'] ?? 'general');
            $rawLink = $data['url'] ?? ($data['action_url'] ?? ($data['link'] ?? null));

            return [
                'title' => (string) ($data['title'] ?? ($data['subject'] ?? \Illuminate\Support\Str::headline($type))),
                'message' => \Illuminate\Support\Str::limit((string) ($data['message'] ?? ($data['body'] ?? '')), 200),
                'type' => $type,
                'category' => (string) ($data['category'] ?? $type),
                'is_read' => !is_null($n->read_at),
                'created_at' => $n->created_at?->toDateTimeString(),
                'link' => $this->sanitizeInternalUrl(is_string($rawLink) ? $rawLink : null),
            ];
        })->values()->all();

        return [
            'result' => [
                'unread_count' => $owner->unreadNotifications()->count(),
                'total_returned' => count($notifications),
                'notifications' => $notifications,
            ],
        ];
    }

    protected function sanitizeInternalUrl(?string $url): ?string
    {
        if (!$url) {
            return null;
        }
        $url = trim($url);
        if (str_starts_with($url, '/') && !str_starts_with($url, '//')) {
            return $url;
        }
        $appHost = parse_url((string) config('app.url'), PHP_URL_HOST);
        $linkHost = parse_url($url, PHP_URL_HOST);
        if ($appHost && $linkHost && strcasecmp($appHost, $linkHost) === 0) {
            return $url;
        }
        return null;
    }

    protected function compareProjects(array $args): array
    {
        $ids = array_values(array_filter(array_map('intval', (array) ($args['project_ids'] ?? []))));
        $slugs = array_values(array_filter(array_map('strval', (array) ($args['slugs'] ?? []))));

        if (empty($ids) && empty($slugs)) {
            return ['result' => ['error' => 'Provide at least two project IDs or slugs to compare.']];
        }

        $query = Project::where('status', 'approved')
            ->with(['category.parent', 'technologies', 'developer:id,name']);

        if (!empty($ids)) {
            $query->whereIn('id', array_slice($ids, 0, 4));
        } else {
            $query->whereIn('slug', array_slice($slugs, 0, 4));
        }

        $projects = $query->limit(4)->get();
        if ($projects->isEmpty()) {
            return ['result' => ['error' => 'No matching approved projects found to compare.']];
        }

        $comparison = [];
        $cards = [];
        foreach ($projects as $p) {
            $comparison[] = [
                'id' => $p->id,
                'title' => $p->title,
                'slug' => $p->slug,
                'price' => (float) $p->price,
                'currency' => $p->currency ?? 'INR',
                'main_category' => $p->category?->parent?->name ?? $p->category?->name,
                'subcategory' => $p->category?->parent ? $p->category->name : null,
                'technologies' => $p->technologies->pluck('name')->values()->all(),
                'has_demo' => !empty($p->demo_url),
                'preview_type' => $p->preview_type ?? 'none',
                'developer' => $p->developer?->name,
                'url' => url('/projects/' . $p->slug),
            ];
            $cards[] = [
                'id' => $p->id,
                'title' => $p->title,
                'slug' => $p->slug,
                'price' => (float) $p->price,
                'currency' => $p->currency ?? 'INR',
                'category' => $p->category?->name,
                'technologies' => $p->technologies->pluck('name')->take(4)->values()->all(),
                'url' => url('/projects/' . $p->slug),
            ];
        }

        return [
            'result' => ['comparison' => $comparison],
            'projects' => $cards,
        ];
    }

    protected function getBuyerReviews(?int $userId, string $guard, string $role): array
    {
        if ($guard !== 'test' || $role !== 'buyer' || !$userId) {
            return ['result' => ['error' => 'Unauthorized: Buyer authentication required.']];
        }

        if (!class_exists(\App\Models\ProjectReview::class)) {
            return ['result' => ['reviews' => []]];
        }

        $reviews = \App\Models\ProjectReview::where('buyer_id', $userId)
            ->with('project:id,title,slug')
            ->latest()
            ->limit(10)
            ->get()
            ->map(fn ($r) => [
                'project' => $r->project?->title,
                'rating' => $r->rating,
                'comment' => \Illuminate\Support\Str::limit((string) ($r->comment ?? ''), 150),
                'created_at' => $r->created_at?->toDateTimeString(),
            ])->values()->all();

        return ['result' => ['reviews' => $reviews]];
    }

    protected function getDeveloperSales(?int $userId, string $guard, string $role): array
    {
        if ($guard !== 'test' || $role !== 'developer' || !$userId) {
            return ['result' => ['error' => 'Unauthorized: Developer authentication required.']];
        }

        $sales = \App\Models\OrderItem::where('developer_id', $userId)
            ->whereHas('order', fn ($q) => $q->where('status', 'paid'))
            ->with('order:id,order_number,paid_at,currency')
            ->latest()
            ->limit(10)
            ->get()
            ->map(fn ($item) => [
                'order_number' => $item->order?->order_number,
                'project_title' => $item->project_title_snapshot,
                'unit_price' => (float) $item->unit_price,
                'currency' => $item->currency ?? ($item->order?->currency ?? 'INR'),
                'paid_at' => $item->order?->paid_at?->toDateTimeString(),
            ])->values()->all();

        return ['result' => ['sales' => $sales]];
    }

    protected function getDeveloperPerformanceSummary(?int $userId, string $guard, string $role): array
    {
        if ($guard !== 'test' || $role !== 'developer' || !$userId) {
            return ['result' => ['error' => 'Unauthorized: Developer authentication required.']];
        }

        $totalProjects = Project::where('developer_id', $userId)->count();
        $approvedProjects = Project::where('developer_id', $userId)->where('status', 'approved')->count();
        $pendingProjects = Project::where('developer_id', $userId)->where('status', 'pending')->count();
        $paidSalesCount = \App\Models\OrderItem::where('developer_id', $userId)
            ->whereHas('order', fn ($q) => $q->where('status', 'paid'))
            ->count();
        $balance = $this->balanceService->getBalanceSummary($userId, 'INR');

        return [
            'result' => [
                'total_projects' => $totalProjects,
                'approved_projects' => $approvedProjects,
                'pending_projects' => $pendingProjects,
                'paid_sales_count' => $paidSalesCount,
                'balance_summary' => $balance,
            ],
        ];
    }
}
