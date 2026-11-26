<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Registration;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;

class UserController extends Controller
{
    /**
     * Display a paginated listing of buyers and developers with filters and search.
     */
    public function index(Request $request)
    {
        // 1. Base query for users
        $query = Registration::query();

        // 2. Search filter: Name, Email, or Phone
        if ($request->filled('search')) {
            $search = trim($request->input('search'));
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                    ->orWhere('email', 'like', "%{$search}%")
                    ->orWhere('phone', 'like', "%{$search}%")
                    ->orWhere('id', $search);
            });
        }

        // 3. Role filter: all, developer, buyer
        if ($request->filled('role') && in_array(strtolower($request->input('role')), ['developer', 'buyer'])) {
            $query->where('role', strtolower($request->input('role')));
        }

        // 4. Status filter: all, active (1), inactive (0)
        if ($request->filled('status') && in_array($request->input('status'), ['active', 'inactive', '1', '0'])) {
            $statusVal = in_array($request->input('status'), ['active', '1']) ? 1 : 0;
            $query->where('status', $statusVal);
        }

        // 5. Registration Date filter: today, this_week, this_month, this_year, or custom YYYY-MM-DD
        if ($request->filled('date')) {
            $date = $request->input('date');
            if ($date === 'today') {
                $query->whereDate('created_at', Carbon::today());
            } elseif ($date === 'this_week') {
                $query->whereBetween('created_at', [Carbon::now()->startOfWeek(), Carbon::now()->endOfWeek()]);
            } elseif ($date === 'this_month') {
                $query->whereMonth('created_at', Carbon::now()->month)
                    ->whereYear('created_at', Carbon::now()->year);
            } elseif ($date === 'this_year') {
                $query->whereYear('created_at', Carbon::now()->year);
            } elseif (preg_match('/^\d{4}-\d{2}-\d{2}$/', $date)) {
                $query->whereDate('created_at', $date);
            }
        }

        // 6. Sorting: default latest registration
        $sort = $request->input('sort', 'newest');
        switch ($sort) {
            case 'oldest':
                $query->orderBy('created_at', 'asc');
                break;
            case 'name_asc':
                $query->orderBy('name', 'asc');
                break;
            case 'name_desc':
                $query->orderBy('name', 'desc');
                break;
            case 'newest':
            default:
                $query->orderBy('created_at', 'desc');
                break;
        }

        // 7. Eager loading and counts to prevent N+1 queries
        $query->withCount([
            'projects',
            'approvedProjects'
        ]);

        // 8. Paginate with preserved query string (10 per page)
        $users = $query->paginate(10)->withQueryString();

        // 9. Database-driven Statistics for summary cards
        $totalUsers = Registration::count();
        $totalDevelopers = Registration::where('role', 'developer')->count();
        $totalBuyers = Registration::where('role', 'buyer')->count();
        $totalActive = Registration::where('status', 1)->count();
        $totalInactive = Registration::where('status', 0)->count();

        return view('admin.users.index', compact(
            'users',
            'totalUsers',
            'totalDevelopers',
            'totalBuyers',
            'totalActive',
            'totalInactive'
        ));
    }

    /**
     * Display detailed profile and activity information for a specific user.
     */
    public function show($id)
    {
        $user = Registration::withCount([
            'projects',
            'approvedProjects'
        ])->findOrFail($id);

        // Load submitted projects with categories if user is a developer
        $projects = collect();
        if ($user->role === 'developer') {
            $projects = $user->projects()
                ->with('category')
                ->latest()
                ->get();
        }

        // Conversations activity count
        $conversationsCount = DB::table('conversations')
            ->where('buyer_id', $user->id)
            ->orWhere('developer_id', $user->id)
            ->count();

        // Messages sent count
        $messagesSentCount = DB::table('messages')
            ->where('sender_id', $user->id)
            ->count();

        return view('admin.users.show', compact(
            'user',
            'projects',
            'conversationsCount',
            'messagesSentCount'
        ));
    }

    /**
     * Update user account status (Activate / Deactivate).
     */
    public function updateStatus(Request $request, $id)
    {
        $user = Registration::findOrFail($id);

        $validated = $request->validate([
            'status' => ['required', Rule::in([0, 1, '0', '1', 'active', 'inactive'])],
        ]);

        $newStatus = in_array($validated['status'], [1, '1', 'active'], true) ? 1 : 0;

        $user->status = $newStatus;
        $user->save();

        $statusLabel = $newStatus ? 'activated' : 'deactivated';
        $message = "User '{$user->name}' has been successfully {$statusLabel}.";

        if ($request->ajax() || $request->wantsJson()) {
            return response()->json([
                'success' => true,
                'message' => $message,
                'status' => $newStatus,
                'status_label' => $newStatus ? 'Active' : 'Inactive',
                'user_id' => $user->id
            ]);
        }

        return redirect()->back()->with('success', $message);
    }
}

