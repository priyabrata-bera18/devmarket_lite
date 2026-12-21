<?php

namespace App\Services\Search;

use App\Models\Category;
use App\Models\Project;
use App\Models\Technology;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;

class GlobalSearchService
{
    /**
     * Resolve the authenticated user's role strictly from server-side guards.
     * Never trust role, guard, or user_id parameters from the client.
     */
    public function resolveRole(): string
    {
        $user = Auth::guard('test')->user();
        if ($user) {
            return match ($user->role) {
                'developer' => 'developer',
                'buyer' => 'buyer',
                default => 'guest',
            };
        }

        if (Auth::guard('admin')->check()) {
            return 'admin';
        }

        return 'guest';
    }

    /**
     * Execute a role-aware global search.
     */
    public function search(string $query): array
    {
        $query = trim($query);
        $queryLower = mb_strtolower($query);
        $role = $this->resolveRole();

        $navigation = $this->filterByQuery($this->navigationForRole($role), $queryLower);
        $quickActions = $this->filterByQuery($this->quickActionsForRole($role), $queryLower);

        if ($query === '') {
            return [
                'query' => '',
                'role' => $role,
                'projects' => [],
                'categories' => [],
                'technologies' => [],
                'navigation' => array_values(array_slice($navigation, 0, 6)),
                'quick_actions' => array_values(array_slice($quickActions, 0, 5)),
                'actions' => array_values(array_slice($quickActions, 0, 5)),
            ];
        }

        $like = '%' . addcslashes($query, '%_\\') . '%';

        // Public Projects — STRICTLY approved only
        $projects = Project::query()
            ->where('status', 'approved')
            ->with(['category:id,name,slug', 'technologies:id,name', 'developer:id,name'])
            ->where(function ($sub) use ($like) {
                $sub->where('title', 'like', $like)
                    ->orWhere('description', 'like', $like)
                    ->orWhereHas('category', fn ($q) => $q->where('name', 'like', $like))
                    ->orWhereHas('technologies', fn ($q) => $q->where('name', 'like', $like))
                    ->orWhereHas('developer', fn ($q) => $q->where('name', 'like', $like));
            })
            ->orderByRaw('CASE WHEN LOWER(title) LIKE ? THEN 0 ELSE 1 END', ['%' . $queryLower . '%'])
            ->orderByDesc('created_at')
            ->limit(6)
            ->get()
            ->map(function (Project $project) {
                $thumbnail = null;
                if (!empty($project->thumbnail)) {
                    $thumbnail = str_starts_with($project->thumbnail, 'http')
                        ? $project->thumbnail
                        : asset('storage/' . ltrim($project->thumbnail, '/'));
                }

                return [
                    'id' => $project->id,
                    'title' => $project->title,
                    'url' => route('project.show', $project->slug),
                    'thumbnail' => $thumbnail,
                    'category' => $project->category?->name,
                    'technologies' => $project->technologies->take(3)->pluck('name')->values()->all(),
                    'price' => (float) $project->price,
                    'currency' => $project->currency ?? 'INR',
                    'developer' => $project->developer?->name ?? 'Developer',
                    'has_demo' => !empty($project->live_demo_url),
                ];
            })
            ->values();

        // Public Categories & Subcategories
        $categories = Category::query()
            ->where(function ($q) use ($like) {
                $q->where('name', 'like', $like)
                    ->orWhere('description', 'like', $like);
            })
            ->limit(5)
            ->get()
            ->map(fn (Category $cat) => [
                'id' => $cat->id,
                'name' => $cat->name,
                'url' => route('categories.show', $cat->slug),
                'is_subcategory' => !is_null($cat->parent_id),
            ])
            ->values();

        // Public Technologies
        $technologies = Technology::query()
            ->where('name', 'like', $like)
            ->limit(5)
            ->get()
            ->map(fn (Technology $tech) => [
                'id' => $tech->id,
                'name' => $tech->name,
                'url' => route('projects.index', ['technology' => $tech->name]),
            ])
            ->values();

        return [
            'query' => $query,
            'role' => $role,
            'projects' => $projects,
            'categories' => $categories,
            'technologies' => $technologies,
            'navigation' => array_values(array_slice($navigation, 0, 5)),
            'quick_actions' => array_values(array_slice($quickActions, 0, 5)),
            'actions' => array_values(array_slice($quickActions, 0, 5)),
        ];
    }

    private function safeRoute(string $name, array $params = []): ?string
    {
        return Route::has($name) ? route($name, $params) : null;
    }

    private function filterByQuery(array $items, string $queryLower): array
    {
        return array_filter($items, function ($item) use ($queryLower) {
            if (empty($item['url'])) {
                return false;
            }
            if ($queryLower === '') {
                return true;
            }
            return str_contains(mb_strtolower($item['label']), $queryLower);
        });
    }

    private function publicNavigation(): array
    {
        return [
            ['label' => 'Home', 'url' => $this->safeRoute('home.index'), 'icon' => 'home'],
            ['label' => 'Projects', 'url' => $this->safeRoute('projects.index'), 'icon' => 'layers'],
            ['label' => 'Categories', 'url' => $this->safeRoute('categories'), 'icon' => 'grid'],
            ['label' => 'Technologies', 'url' => $this->safeRoute('technologies.index'), 'icon' => 'code'],
            ['label' => 'About', 'url' => $this->safeRoute('about.about'), 'icon' => 'info'],
        ];
    }

    public function guestNavigation(): array
    {
        return $this->publicNavigation();
    }

    public function buyerNavigation(): array
    {
        return array_merge($this->publicNavigation(), [
            ['label' => 'Buyer Dashboard', 'url' => $this->safeRoute('buyer.dashboard'), 'icon' => 'layout'],
            ['label' => 'My Orders', 'url' => $this->safeRoute('orders.index'), 'icon' => 'shopping-bag'],
            ['label' => 'Wishlist', 'url' => $this->safeRoute('buyer.wishlist.index'), 'icon' => 'heart'],
            ['label' => 'Messages', 'url' => $this->safeRoute('messages.index'), 'icon' => 'message'],
            ['label' => 'Profile', 'url' => $this->safeRoute('profile'), 'icon' => 'user'],
        ]);
    }

    public function developerNavigation(): array
    {
        return array_merge($this->publicNavigation(), [
            ['label' => 'Developer Dashboard', 'url' => $this->safeRoute('developer.dashboard'), 'icon' => 'layout'],
            ['label' => 'My Projects', 'url' => $this->safeRoute('developer.projects.index'), 'icon' => 'folder'],
            ['label' => 'Add Project', 'url' => $this->safeRoute('projects.create'), 'icon' => 'plus'],
            ['label' => 'My Sales', 'url' => $this->safeRoute('developer.sales.index'), 'icon' => 'trending-up'],
            ['label' => 'Earnings', 'url' => $this->safeRoute('developer.earnings'), 'icon' => 'wallet'],
            ['label' => 'Withdrawals', 'url' => $this->safeRoute('developer.withdrawals.index'), 'icon' => 'banknote'],
            ['label' => 'Messages', 'url' => $this->safeRoute('messages.index'), 'icon' => 'message'],
            ['label' => 'Profile', 'url' => $this->safeRoute('profile'), 'icon' => 'user'],
        ]);
    }

    public function adminNavigation(): array
    {
        return array_merge($this->publicNavigation(), [
            ['label' => 'Admin Dashboard', 'url' => $this->safeRoute('admin.dashboard'), 'icon' => 'shield'],
            ['label' => 'Manage Projects', 'url' => $this->safeRoute('admin.projects.index'), 'icon' => 'folder'],
            ['label' => 'Manage Categories', 'url' => $this->safeRoute('admin.categories.index'), 'icon' => 'grid'],
            ['label' => 'Manage Technologies', 'url' => $this->safeRoute('admin.technologies.index'), 'icon' => 'code'],
            ['label' => 'Manage Orders', 'url' => $this->safeRoute('admin.orders.index'), 'icon' => 'shopping-bag'],
            ['label' => 'Manage Withdrawals', 'url' => $this->safeRoute('admin.withdrawals.index'), 'icon' => 'banknote'],
        ]);
    }

    private function navigationForRole(string $role): array
    {
        return match ($role) {
            'admin' => $this->adminNavigation(),
            'developer' => $this->developerNavigation(),
            'buyer' => $this->buyerNavigation(),
            default => $this->guestNavigation(),
        };
    }

    private function quickActionsForRole(string $role): array
    {
        return match ($role) {
            'admin' => [
                ['label' => 'Admin Dashboard', 'url' => $this->safeRoute('admin.dashboard'), 'icon' => 'shield'],
                ['label' => 'Manage Projects', 'url' => $this->safeRoute('admin.projects.index'), 'icon' => 'folder'],
                ['label' => 'Manage Orders', 'url' => $this->safeRoute('admin.orders.index'), 'icon' => 'shopping-bag'],
                ['label' => 'Manage Withdrawals', 'url' => $this->safeRoute('admin.withdrawals.index'), 'icon' => 'banknote'],
            ],
            'developer' => [
                ['label' => 'Add Project', 'url' => $this->safeRoute('projects.create'), 'icon' => 'plus'],
                ['label' => 'Manage My Projects', 'url' => $this->safeRoute('developer.projects.index'), 'icon' => 'folder'],
                ['label' => 'View Earnings', 'url' => $this->safeRoute('developer.earnings'), 'icon' => 'wallet'],
                ['label' => 'View Withdrawals', 'url' => $this->safeRoute('developer.withdrawals.index'), 'icon' => 'banknote'],
                ['label' => 'Open Messages', 'url' => $this->safeRoute('messages.index'), 'icon' => 'message'],
            ],
            'buyer' => [
                ['label' => 'Explore Projects', 'url' => $this->safeRoute('projects.index'), 'icon' => 'compass'],
                ['label' => 'View Orders', 'url' => $this->safeRoute('orders.index'), 'icon' => 'shopping-bag'],
                ['label' => 'Open Messages', 'url' => $this->safeRoute('messages.index'), 'icon' => 'message'],
                ['label' => 'View Profile', 'url' => $this->safeRoute('profile'), 'icon' => 'user'],
            ],
            default => [
                ['label' => 'Explore Projects', 'url' => $this->safeRoute('projects.index'), 'icon' => 'compass'],
                ['label' => 'Browse Categories', 'url' => $this->safeRoute('categories'), 'icon' => 'grid'],
                ['label' => 'Sign In', 'url' => $this->safeRoute('login'), 'icon' => 'log-in'],
                ['label' => 'Register', 'url' => $this->safeRoute('user.register'), 'icon' => 'user-plus'],
            ],
        };
    }
}
