<?php

namespace App\Http\Controllers;

use App\Models\Project;
use App\Models\Registration;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AdminController extends Controller
{
    public function login()
    {
        return view('admin.login');
    }

    public function adminlogin(Request $request)
    {
        $request->validate([
            'email' => 'required|email',
            'password' => 'required|string|min:5'
        ]);

        $credentials = [
            'email' => $request->email,
            'password' => $request->password
        ];

        $remember = $request->boolean('remember');
        if (Auth::guard('admin')->attempt($credentials, $remember)) {
            $request->session()->regenerate();
            return redirect()->route('admin.dashboard');
        }

        return back()->withInput($request->only('email'))->with('failed', 'Invalid admin email or password.');
    }

    public function dashboard(Request $request)
    {
        $analytics = app(\App\Services\AdminDashboardAnalyticsService::class);
        $period = $analytics->normalizePeriod($request->query('period', '30D'));
        $currency = $analytics->normalizeCurrency($request->query('currency', 'INR'));

        $overview = $analytics->getOverviewStatistics($period, $currency);
        $revenueChart = $analytics->getRevenueChartData($period, $currency);
        $projectStatus = $analytics->getProjectStatusDistribution();

        $totalUsers = $overview['total_users'];
        $totalDevelopers = $overview['total_developers'];
        $totalBuyers = $overview['total_buyers'];
        $totalProjects = $overview['total_projects'];
        $totalOrders = $overview['total_orders'];
        $totalRevenue = ($currency === 'USD' ? '$' : '₹') . number_format($overview['total_revenue'], 2);

        $approvedProjects = $projectStatus['distribution']['approved']['count'] ?? 0;
        $pendingProjects = $projectStatus['distribution']['pending']['count'] ?? 0;
        $rejectedProjects = $projectStatus['distribution']['rejected']['count'] ?? 0;

        $recentUsers = Registration::latest()->take(5)->get();
        $recentProjects = Project::with(['developer', 'category'])->latest()->take(5)->get();

        return view('admin.dashboard', compact(
            'totalUsers',
            'totalDevelopers',
            'totalBuyers',
            'totalProjects',
            'approvedProjects',
            'pendingProjects',
            'rejectedProjects',
            'recentUsers',
            'recentProjects',
            'totalOrders',
            'totalRevenue',
            'overview',
            'revenueChart',
            'projectStatus',
            'period',
            'currency'
        ));
    }

    public function dashboardAnalytics(Request $request)
    {
        $analytics = app(\App\Services\AdminDashboardAnalyticsService::class);
        $period = $analytics->normalizePeriod($request->query('period', '30D'));
        $currency = $analytics->normalizeCurrency($request->query('currency', 'INR'));

        return response()->json([
            'success' => true,
            'overview' => $analytics->getOverviewStatistics($period, $currency),
            'revenue_chart' => $analytics->getRevenueChartData($period, $currency),
            'project_status' => $analytics->getProjectStatusDistribution(),
        ]);
    }

    public function logout(Request $request)
    {
        Auth::guard('admin')->logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('admin.login')->with('success', 'You have been successfully logged out of the Admin Control Center.');
    }
}
