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

        // Sales and Earnings metrics (if no sales system exists yet, keep transparent / null for real empty state)
        $totalSalesCount = 0;
        $totalEarnings = 0.00;
        $hasSalesSystem = false; // System flag indicating monetization/orders system is pending

        return view('developer.dashboard', compact(
            'developer',
            'myProjects',
            'totalProjectsCount',
            'approvedProjectsCount',
            'pendingProjectsCount',
            'rejectedProjectsCount',
            'totalSalesCount',
            'totalEarnings',
            'hasSalesSystem'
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
