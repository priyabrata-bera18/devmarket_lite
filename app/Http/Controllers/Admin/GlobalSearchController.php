<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Order;
use App\Models\Project;
use App\Models\Registration;
use App\Models\Technology;
use App\Models\WithdrawalRequest;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;

class GlobalSearchController extends Controller
{
    public function search(Request $request): JsonResponse
    {
        if (!Auth::guard('admin')->check()) {
            return response()->json(['success' => false, 'message' => 'Unauthorized.'], 401);
        }

        $q = trim((string) $request->query('q', ''));
        if (mb_strlen($q) > 100) {
            return response()->json(['success' => false, 'message' => 'Query too long.'], 422);
        }

        $like = '%' . str_replace(['%', '_'], ['\\%', '\\_'], $q) . '%';
        $groups = [];

        // 1. Navigation & Quick Actions
        $navLinks = array_values(array_filter([
            ['title' => 'Admin Dashboard', 'subtitle' => 'Overview & stats', 'route' => 'admin.dashboard', 'type' => 'nav'],
            ['title' => 'Projects', 'subtitle' => 'Review & manage listings', 'route' => 'admin.projects.index', 'type' => 'nav'],
            ['title' => 'Categories', 'subtitle' => 'Manage taxonomy', 'route' => 'admin.categories.index', 'type' => 'nav'],
            ['title' => 'Technologies', 'subtitle' => 'Manage tech catalog', 'route' => 'admin.technologies.index', 'type' => 'nav'],
            ['title' => 'Users', 'subtitle' => 'Manage buyers & developers', 'route' => 'admin.users.index', 'type' => 'nav'],
            ['title' => 'Orders', 'subtitle' => 'Manage marketplace orders', 'route' => 'admin.orders.index', 'type' => 'nav'],
            ['title' => 'Downloads', 'subtitle' => 'Track source ZIP downloads', 'route' => 'admin.downloads.index', 'type' => 'nav'],
            ['title' => 'Withdrawals', 'subtitle' => 'Approve & process payouts', 'route' => 'admin.withdrawals.index', 'type' => 'nav'],
        ], fn ($item) => Route::has($item['route'])));

        if ($q !== '') {
            $navLinks = array_values(array_filter(
                $navLinks,
                fn ($item) => stripos($item['title'], $q) !== false || stripos($item['subtitle'], $q) !== false
            ));
        }

        if (!empty($navLinks)) {
            $groups[] = [
                'label' => 'Navigation',
                'items' => array_map(fn ($item) => [
                    'title' => $item['title'],
                    'subtitle' => $item['subtitle'],
                    'url' => route($item['route']),
                    'icon' => 'arrow',
                ], array_slice($navLinks, 0, 6)),
            ];
        }

        if ($q === '') {
            $actions = array_values(array_filter([
                ['title' => 'Review Pending Projects', 'route' => 'admin.projects.index'],
                ['title' => 'Manage Orders', 'route' => 'admin.orders.index'],
                ['title' => 'Manage Withdrawals', 'route' => 'admin.withdrawals.index'],
                ['title' => 'Manage Users', 'route' => 'admin.users.index'],
            ], fn ($item) => Route::has($item['route'])));

            if (!empty($actions)) {
                $groups[] = [
                    'label' => 'Quick Actions',
                    'items' => array_map(fn ($item) => [
                        'title' => $item['title'],
                        'subtitle' => 'Admin shortcut',
                        'url' => route($item['route']),
                        'icon' => 'bolt',
                    ], $actions),
                ];
            }

            return response()->json(['success' => true, 'groups' => $groups]);
        }

        // 2. Projects
        $projects = Project::with(['developer:id,name', 'category:id,name'])
            ->where(function ($query) use ($like, $q) {
                $query->where('title', 'like', $like)
                    ->orWhere('status', 'like', $like);
                if (ctype_digit($q)) {
                    $query->orWhere('id', (int) $q);
                }
            })
            ->latest()
            ->limit(5)
            ->get(['id', 'title', 'status', 'developer_id', 'category_id']);

        if ($projects->isNotEmpty() && Route::has('admin.projects.show')) {
            $groups[] = [
                'label' => 'Projects',
                'items' => $projects->map(fn ($p) => [
                    'title' => $p->title,
                    'subtitle' => '#' . $p->id . ' · ' . ($p->developer?->name ?? 'Developer') . ' · ' . strtoupper((string) $p->status),
                    'url' => route('admin.projects.show', $p->id),
                    'icon' => 'project',
                ])->values()->all(),
            ];
        }

        // 3. Users (no sensitive fields)
        $users = Registration::where(function ($query) use ($like, $q) {
            $query->where('name', 'like', $like)
                ->orWhere('email', 'like', $like)
                ->orWhere('role', 'like', $like);
            if (ctype_digit($q)) {
                $query->orWhere('id', (int) $q);
            }
        })
            ->latest()
            ->limit(5)
            ->get(['id', 'name', 'email', 'role']);

        if ($users->isNotEmpty() && Route::has('admin.users.index')) {
            $groups[] = [
                'label' => 'Users',
                'items' => $users->map(fn ($u) => [
                    'title' => $u->name,
                    'subtitle' => $u->email . ' · ' . ucfirst((string) $u->role),
                    'url' => route('admin.users.index', ['search' => $u->email]),
                    'icon' => 'user',
                ])->values()->all(),
            ];
        }

        // 4. Orders
        $orders = Order::with('buyer:id,name,email')
            ->where(function ($query) use ($like) {
                $query->where('order_number', 'like', $like)
                    ->orWhere('status', 'like', $like);
            })
            ->latest()
            ->limit(5)
            ->get(['id', 'order_number', 'buyer_id', 'subtotal_amount', 'currency', 'status']);

        if ($orders->isNotEmpty() && Route::has('admin.orders.show')) {
            $groups[] = [
                'label' => 'Orders',
                'items' => $orders->map(fn ($o) => [
                    'title' => $o->order_number,
                    'subtitle' => ($o->buyer?->name ?? 'Buyer') . ' · ' . strtoupper((string) $o->currency) . ' ' . number_format((float) $o->subtotal_amount, 2) . ' · ' . strtoupper((string) $o->status),
                    'url' => route('admin.orders.show', $o->id),
                    'icon' => 'order',
                ])->values()->all(),
            ];
        }

        // 5. Withdrawals (no payout account numbers/secrets)
        $withdrawals = WithdrawalRequest::with('developer:id,name')
            ->where(function ($query) use ($like) {
                $query->where('withdrawal_number', 'like', $like)
                    ->orWhere('status', 'like', $like);
            })
            ->latest()
            ->limit(5)
            ->get(['id', 'withdrawal_number', 'developer_id', 'amount', 'currency', 'status']);

        if ($withdrawals->isNotEmpty() && Route::has('admin.withdrawals.index')) {
            $groups[] = [
                'label' => 'Withdrawals',
                'items' => $withdrawals->map(fn ($w) => [
                    'title' => $w->withdrawal_number,
                    'subtitle' => ($w->developer?->name ?? 'Developer') . ' · ' . strtoupper((string) $w->currency) . ' ' . number_format((float) $w->amount, 2) . ' · ' . strtoupper((string) $w->status),
                    'url' => route('admin.withdrawals.index'),
                    'icon' => 'wallet',
                ])->values()->all(),
            ];
        }

        // 6. Categories & Technologies
        $cats = Category::where('name', 'like', $like)->limit(4)->get(['id', 'name']);
        if ($cats->isNotEmpty() && Route::has('admin.categories.index')) {
            $groups[] = [
                'label' => 'Categories',
                'items' => $cats->map(fn ($c) => [
                    'title' => $c->name,
                    'subtitle' => 'Category',
                    'url' => route('admin.categories.index'),
                    'icon' => 'tag',
                ])->values()->all(),
            ];
        }

        $techs = Technology::where('name', 'like', $like)->limit(4)->get(['id', 'name']);
        if ($techs->isNotEmpty() && Route::has('admin.technologies.index')) {
            $groups[] = [
                'label' => 'Technologies',
                'items' => $techs->map(fn ($t) => [
                    'title' => $t->name,
                    'subtitle' => 'Technology',
                    'url' => route('admin.technologies.index'),
                    'icon' => 'code',
                ])->values()->all(),
            ];
        }

        return response()->json(['success' => true, 'groups' => $groups]);
    }
}
