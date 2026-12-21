<?php

namespace App\Http\Controllers;

use App\Models\Project;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class DeveloperDashboardController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $developer = Auth::guard('test')->user();

        if (!$developer) {
            return redirect()->route('login');
        }

        // Retrieve real projects belonging strictly to this authenticated developer
        $myProjects = Project::where('developer_id', $developer->id)->with('category')->latest()->get();

        // Calculate real metrics directly from developer's data
        $totalProjectsCount = $myProjects->count();
        $approvedProjectsCount = $myProjects->where('status', 'approved')->count();
        $pendingProjectsCount = $myProjects->where('status', 'pending')->count();
        $rejectedProjectsCount = $myProjects->where('status', 'rejected')->count();

        // Real Sales & Gross Revenue metrics (scoped strictly to authenticated developer's paid order items)
        $paidItemsBase = \App\Models\OrderItem::where('developer_id', $developer->id)
            ->whereHas('order', fn ($q) => $q->where('status', \App\Models\Order::STATUS_PAID));

        $totalSalesCount = (clone $paidItemsBase)->count();
        $totalEarnings = (float) (clone $paidItemsBase)->sum('unit_price');
        $distinctProjectsSoldCount = (clone $paidItemsBase)->distinct('project_id')->count('project_id');
        $revenueByCurrency = (clone $paidItemsBase)
            ->selectRaw('currency, SUM(unit_price) as total')
            ->groupBy('currency')
            ->orderBy('currency')
            ->get();
        $recentSales = (clone $paidItemsBase)
            ->with(['order', 'project'])
            ->latest()
            ->take(5)
            ->get();
        $hasSalesSystem = true;
        $balanceSummary = app(\App\Services\DeveloperBalanceService::class)->getBalanceSummary(
            $developer->id,
            $developer->currency_code ?? 'INR'
        );

        return view('developer.dashboard', compact(
            'developer',
            'myProjects',
            'totalProjectsCount',
            'approvedProjectsCount',
            'pendingProjectsCount',
            'rejectedProjectsCount',
            'totalSalesCount',
            'totalEarnings',
            'distinctProjectsSoldCount',
            'revenueByCurrency',
            'recentSales',
            'hasSalesSystem',
            'balanceSummary'
        ));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        //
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
