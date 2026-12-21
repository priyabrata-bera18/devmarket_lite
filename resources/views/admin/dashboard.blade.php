@extends('admin.layouts.app')
@section('title', 'Admin | Dashboard')
@section('content')

{{-- ==========================================
         DASHBOARD HEADER
    =========================================== --}}

<div class="admin-page-header">
    <div class="page-header-text">
        <h1 class="page-title">
            Welcome back,
            {{ Auth::guard('admin')->user()->name ?? 'Administrator' }}
        </h1>
        <p class="page-subtitle">Here's what's happening across DevMarket Lite today.</p>
    </div>

    <div class="page-header-actions">
        <div class="date-badge">
            <i class="fa-regular fa-calendar"></i>
            <span>
                {{ now()->format('F j, Y') }}
            </span>
        </div>

        <button type="button" class="btn btn-export-report" onclick="window.print()">
            <i class="fa-solid fa-arrow-down-to-line"></i>
            <span>Export Report</span>
        </button>
    </div>
</div>



{{-- ==========================================
         STATISTICS CARDS
    =========================================== --}}

<div class="admin-stats-grid">
    {{-- Total Users --}}
    <div class="stat-card stat-card-blue">
        <div class="stat-watermark-icon">
            <i class="fa-solid fa-users"></i>
        </div>
        <div class="stat-card-top">
            <span class="stat-label">
                Total Users
            </span>
            <div class="stat-icon-box stat-icon-blue">
                <i class="fa-solid fa-users"></i>
            </div>
        </div>

        <div class="stat-number">
            {{ number_format($overview['total_users'] ?? ($totalUsers ?? 0)) }}
        </div>

        @php $t = $overview['trends']['users'] ?? ['direction' => 'neutral', 'percentage' => 0, 'text' => 'from previous period']; @endphp
        <div class="stat-trend {{ $t['direction'] === 'up' ? 'trend-positive' : ($t['direction'] === 'down' ? 'trend-negative' : 'trend-neutral') }}">
            <i class="fa-solid {{ $t['direction'] === 'up' ? 'fa-arrow-trend-up' : ($t['direction'] === 'down' ? 'fa-arrow-trend-down' : 'fa-minus') }}"></i>
            <span>{{ $t['percentage'] > 0 ? '+' : '' }}{{ number_format($t['percentage'], 1) }}%</span>
            <span class="trend-text">{{ $t['text'] }}</span>
        </div>
    </div>

    {{-- Developers --}}
    <div class="stat-card stat-card-indigo">
        <div class="stat-watermark-icon">
            <i class="fa-solid fa-terminal"></i>
        </div>
        <div class="stat-card-top">
            <span class="stat-label">
                Developers
            </span>
            <div class="stat-icon-box stat-icon-indigo">
                <i class="fa-solid fa-terminal"></i>
            </div>
        </div>

        <div class="stat-number">
            {{ number_format($overview['total_developers'] ?? ($totalDevelopers ?? 0)) }}
        </div>

        @php $t = $overview['trends']['developers'] ?? ['direction' => 'neutral', 'percentage' => 0, 'text' => 'from previous period']; @endphp
        <div class="stat-trend {{ $t['direction'] === 'up' ? 'trend-positive' : ($t['direction'] === 'down' ? 'trend-negative' : 'trend-neutral') }}">
            <i class="fa-solid {{ $t['direction'] === 'up' ? 'fa-arrow-trend-up' : ($t['direction'] === 'down' ? 'fa-arrow-trend-down' : 'fa-minus') }}"></i>
            <span>{{ $t['percentage'] > 0 ? '+' : '' }}{{ number_format($t['percentage'], 1) }}%</span>
            <span class="trend-text">{{ $t['text'] }}</span>
        </div>
    </div>

    {{-- Buyers --}}
    <div class="stat-card stat-card-cyan">
        <div class="stat-watermark-icon">
            <i class="fa-solid fa-bag-shopping"></i>
        </div>
        <div class="stat-card-top">
            <span class="stat-label">
                Buyers
            </span>
            <div class="stat-icon-box stat-icon-cyan">
                <i class="fa-solid fa-bag-shopping"></i>
            </div>
        </div>

        <div class="stat-number">
            {{ number_format($overview['total_buyers'] ?? ($totalBuyers ?? 0)) }}
        </div>

        @php $t = $overview['trends']['buyers'] ?? ['direction' => 'neutral', 'percentage' => 0, 'text' => 'from previous period']; @endphp
        <div class="stat-trend {{ $t['direction'] === 'up' ? 'trend-positive' : ($t['direction'] === 'down' ? 'trend-negative' : 'trend-neutral') }}">
            <i class="fa-solid {{ $t['direction'] === 'up' ? 'fa-arrow-trend-up' : ($t['direction'] === 'down' ? 'fa-arrow-trend-down' : 'fa-minus') }}"></i>
            <span>{{ $t['percentage'] > 0 ? '+' : '' }}{{ number_format($t['percentage'], 1) }}%</span>
            <span class="trend-text">{{ $t['text'] }}</span>
        </div>
    </div>

    {{-- Projects --}}
    <div class="stat-card stat-card-purple">
        <div class="stat-watermark-icon">
            <i class="fa-solid fa-layer-group"></i>
        </div>
        <div class="stat-card-top">
            <span class="stat-label">
                Total Projects
            </span>
            <div class="stat-icon-box stat-icon-purple">
                <i class="fa-solid fa-layer-group"></i>
            </div>
        </div>

        <div class="stat-number">
            {{ number_format($overview['total_projects'] ?? ($totalProjects ?? 0)) }}
        </div>

        @php $t = $overview['trends']['projects'] ?? ['direction' => 'neutral', 'percentage' => 0, 'text' => 'from previous period']; @endphp
        <div class="stat-trend {{ $t['direction'] === 'up' ? 'trend-positive' : ($t['direction'] === 'down' ? 'trend-negative' : 'trend-neutral') }}">
            <i class="fa-solid {{ $t['direction'] === 'up' ? 'fa-arrow-trend-up' : ($t['direction'] === 'down' ? 'fa-arrow-trend-down' : 'fa-minus') }}"></i>
            <span>{{ $t['percentage'] > 0 ? '+' : '' }}{{ number_format($t['percentage'], 1) }}%</span>
            <span class="trend-text">{{ $t['text'] }}</span>
        </div>
    </div>

    {{-- Orders --}}
    <div class="stat-card stat-card-amber">
        <div class="stat-watermark-icon">
            <i class="fa-solid fa-cart-shopping"></i>
        </div>
        <div class="stat-card-top">
            <span class="stat-label">
                Total Orders
            </span>
            <div class="stat-icon-box stat-icon-amber">
                <i class="fa-solid fa-cart-shopping"></i>
            </div>
        </div>

        <div class="stat-number">
            {{ number_format($overview['total_orders'] ?? ($totalOrders ?? 0)) }}
        </div>

        @php $t = $overview['trends']['orders'] ?? ['direction' => 'neutral', 'percentage' => 0, 'text' => 'from previous period']; @endphp
        <div class="stat-trend {{ $t['direction'] === 'up' ? 'trend-positive' : ($t['direction'] === 'down' ? 'trend-negative' : 'trend-neutral') }}">
            <i class="fa-solid {{ $t['direction'] === 'up' ? 'fa-arrow-trend-up' : ($t['direction'] === 'down' ? 'fa-arrow-trend-down' : 'fa-minus') }}"></i>
            <span>{{ $t['percentage'] > 0 ? '+' : '' }}{{ number_format($t['percentage'], 1) }}%</span>
            <span class="trend-text">{{ $t['text'] }}</span>
        </div>
    </div>

    {{-- Revenue --}}
    <div class="stat-card stat-card-emerald">
        <div class="stat-watermark-icon">
            <i class="fa-solid fa-indian-rupee-sign"></i>
        </div>
        <div class="stat-card-top">
            <span class="stat-label">
                Revenue <small style="font-weight:500;opacity:0.75;">(Test Mode)</small>
            </span>
            <div class="stat-icon-box stat-icon-emerald">
                <i class="fa-solid fa-indian-rupee-sign" id="statRevenueIcon"></i>
            </div>
        </div>

        <div class="stat-number" id="statRevenueAmount">
            {{ $totalRevenue ?? '₹0.00' }}
        </div>

        @php $t = $overview['trends']['revenue'] ?? ['direction' => 'neutral', 'percentage' => 0, 'text' => 'from previous period']; @endphp
        <div id="statRevenueTrend" class="stat-trend {{ $t['direction'] === 'up' ? 'trend-positive' : ($t['direction'] === 'down' ? 'trend-negative' : 'trend-neutral') }}">
            <i class="fa-solid {{ $t['direction'] === 'up' ? 'fa-arrow-trend-up' : ($t['direction'] === 'down' ? 'fa-arrow-trend-down' : 'fa-minus') }}"></i>
            <span>{{ $t['percentage'] > 0 ? '+' : '' }}{{ number_format($t['percentage'], 1) }}%</span>
            <span class="trend-text">{{ $t['text'] }}</span>
        </div>
    </div>
</div>



{{-- ==========================================
         REVENUE + PROJECT STATUS
    =========================================== --}}

<div class="dashboard-grid-row grid-2-1">


    {{-- Revenue --}}
    <div class="admin-panel-card">

        <div class="panel-card-header">

            <div>

                <h2 class="panel-card-title">
                    Revenue Overview
                </h2>

                <p class="panel-card-subtitle">
                    Marketplace revenue performance
                </p>

            </div>


            <div class="d-flex flex-wrap align-items-center gap-2">
                <div class="chart-filter-pills" aria-label="Currency selector">
                    <button type="button"
                        class="chart-filter-btn currency-filter-btn {{ ($currency ?? 'INR') === 'INR' ? 'active' : '' }}"
                        data-currency="INR">
                        INR
                    </button>
                    <button type="button"
                        class="chart-filter-btn currency-filter-btn {{ ($currency ?? 'INR') === 'USD' ? 'active' : '' }}"
                        data-currency="USD">
                        USD
                    </button>
                </div>

                <div class="chart-filter-pills" aria-label="Time range selector">
                    @foreach(['7D', '30D', '90D', '1Y'] as $rangeOption)
                        <button type="button"
                            class="chart-filter-btn range-filter-btn {{ ($period ?? '30D') === $rangeOption ? 'active' : '' }}"
                            data-range="{{ $rangeOption }}">
                            {{ $rangeOption }}
                        </button>
                    @endforeach
                </div>
            </div>

        </div>


        <div class="panel-card-body">

            <div class="chart-wrapper">

                <canvas id="revenueChart"></canvas>

            </div>

        </div>

    </div>



    {{-- Project Status --}}
    <div class="admin-panel-card">

        <div class="panel-card-header">

            <div>

                <h2 class="panel-card-title">
                    Project Status
                </h2>

                <p class="panel-card-subtitle">
                    Review distribution
                </p>

            </div>

        </div>


        <div class="panel-card-body">

            <div class="chart-wrapper donut-wrapper">

                <canvas id="projectStatusChart"></canvas>

            </div>


            <div class="status-legend-list">

                <div class="status-legend-item">

                    <div class="status-legend-left">

                        <span class="status-dot dot-approved"></span>

                        <span class="status-legend-name">
                            Approved
                        </span>

                    </div>

                    @php
                        $pTotal = max(1, (int) ($totalProjects ?? 0));
                        $appPct = ($totalProjects ?? 0) > 0 ? round((($approvedProjects ?? 0) / $pTotal) * 100) : 0;
                        $penPct = ($totalProjects ?? 0) > 0 ? round((($pendingProjects ?? 0) / $pTotal) * 100) : 0;
                        $rejPct = ($totalProjects ?? 0) > 0 ? round((($rejectedProjects ?? 0) / $pTotal) * 100) : 0;
                        $dftPct = max(0, 100 - ($appPct + $penPct + $rejPct));
                        if (($totalProjects ?? 0) === 0) { $dftPct = 0; }
                    @endphp
                    <span class="status-legend-val">
                        {{ $appPct }}%
                    </span>

                </div>


                <div class="status-legend-item">

                    <div class="status-legend-left">

                        <span class="status-dot dot-pending"></span>

                        <span class="status-legend-name">
                            Pending
                        </span>

                    </div>

                    <span class="status-legend-val">
                        {{ $penPct }}%
                    </span>

                </div>


                <div class="status-legend-item">

                    <div class="status-legend-left">

                        <span class="status-dot dot-rejected"></span>

                        <span class="status-legend-name">
                            Rejected
                        </span>

                    </div>

                    <span class="status-legend-val">
                        {{ $rejPct }}%
                    </span>

                </div>


                <div class="status-legend-item">

                    <div class="status-legend-left">

                        <span class="status-dot dot-draft"></span>

                        <span class="status-legend-name">
                            Draft
                        </span>

                    </div>

                    <span class="status-legend-val">
                        {{ $dftPct }}%
                    </span>

                </div>

            </div>

        </div>

    </div>

</div>



{{-- ==========================================
         RECENT ORDERS + RECENT USERS
    =========================================== --}}

<div class="dashboard-grid-row grid-3-2">


    {{-- Recent Orders --}}
    <div class="admin-panel-card">

        <div class="panel-card-header">

            <div>

                <h2 class="panel-card-title">
                    Recent Orders
                </h2>

                <p class="panel-card-subtitle">
                    Latest marketplace sales and downloads
                </p>

            </div>


            <a href="{{ route('admin.users.index') }}"
                class="panel-card-link">

                View All

                <i class="fa-solid fa-arrow-right"></i>

            </a>

        </div>


        <div class="table-responsive">

            <table class="table admin-table align-middle">

                <thead>

                    <tr>

                        <th>Order ID</th>
                        <th>Buyer</th>
                        <th>Project</th>
                        <th>Amount</th>
                        <th>Status</th>
                        <th>Date</th>
                        <th class="text-end">
                            Action
                        </th>

                    </tr>

                </thead>


                <tbody>
                    <tr>
                        <td colspan="5" class="text-center text-muted py-4">
                            <i class="fa-solid fa-receipt fs-4 d-block mb-2"></i>
                            No orders yet. Checkout and order history module is pending.
                        </td>
                    </tr>
                </tbody>

            </table>

        </div>

    </div>



    {{-- Recent Users --}}
    <div class="admin-panel-card">

        <div class="panel-card-header">

            <div>

                <h2 class="panel-card-title">
                    Recent Users
                </h2>

                <p class="panel-card-subtitle">
                    Newly registered accounts
                </p>

            </div>


            <a href="{{ route('admin.users.index') }}"
                class="panel-card-link">

                View All

                <i class="fa-solid fa-arrow-right"></i>

            </a>

        </div>


        <div class="table-responsive">

            <table class="table admin-table align-middle">

                <thead>

                    <tr>

                        <th>User</th>
                        <th>Role</th>
                        <th>Status</th>
                        <th class="text-end">
                            Action
                        </th>

                    </tr>

                </thead>


                <tbody>
                    @forelse($recentUsers ?? [] as $u)
                        @php
                            $uInitials = strtoupper(substr($u->name ?? 'U', 0, 2));
                            $uRole = strtolower($u->role ?? 'buyer');
                        @endphp
                        <tr>
                            <td>
                                <div class="table-user-cell">
                                    <div class="avatar-circle-sm {{ $uRole === 'developer' ? 'avatar-blue' : 'avatar-purple' }}">
                                        {{ $uInitials }}
                                    </div>
                                    <div>
                                        <div class="table-user-name">{{ $u->name }}</div>
                                        <div class="table-user-email">{{ $u->email }}</div>
                                    </div>
                                </div>
                            </td>
                            <td>
                                @if($uRole === 'developer')
                                    <span class="role-pill pill-developer">
                                        <i class="fa-solid fa-terminal me-1"></i> Developer
                                    </span>
                                @else
                                    <span class="role-pill pill-buyer">
                                        <i class="fa-solid fa-bag-shopping me-1"></i> Buyer
                                    </span>
                                @endif
                            </td>
                            <td>
                                <span class="status-badge {{ ($u->status ?? 'active') === 'active' ? 'badge-completed' : 'badge-pending' }}">
                                    <span class="badge-dot"></span>
                                    {{ ucfirst($u->status ?? 'Active') }}
                                </span>
                            </td>
                            <td class="text-end">
                                <a href="{{ route('admin.users.show', $u->id) }}" class="btn btn-sm btn-light" title="View User">
                                    <i class="fa-solid fa-ellipsis-vertical"></i>
                                </a>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="4" class="text-center text-muted py-4">No registered users found.</td>
                        </tr>
                    @endforelse
                </tbody>

            </table>

        </div>

    </div>

</div>



{{-- ==========================================
         ACTIVITY + SYSTEM STATUS + QUICK ACTIONS
    =========================================== --}}

<div class="dashboard-grid-row grid-3-col">


    {{-- Recent Activity --}}
    <div class="admin-panel-card">

        <div class="panel-card-header">

            <div>

                <h2 class="panel-card-title">
                    Recent Activity
                </h2>

                <p class="panel-card-subtitle">
                    Recent platform events
                </p>

            </div>

        </div>


        <div class="panel-card-body">

            <div class="activity-timeline">
                @forelse($recentProjects ?? [] as $proj)
                    <div class="activity-item">
                        <div class="activity-icon-node {{ $proj->status === 'approved' ? 'node-blue' : ($proj->status === 'rejected' ? 'node-amber' : 'node-indigo') }}">
                            <i class="fa-solid {{ $proj->status === 'approved' ? 'fa-check-double' : 'fa-code' }}"></i>
                        </div>
                        <div class="activity-content">
                            <div class="activity-text">
                                {{ $proj->developer->name ?? 'Developer' }}
                                @if($proj->status === 'approved')
                                    published project
                                @elseif($proj->status === 'rejected')
                                    submitted rejected project
                                @else
                                    uploaded project
                                @endif
                                <strong>"{{ $proj->title }}"</strong>
                            </div>
                            <div class="activity-meta">
                                {{ $proj->created_at ? $proj->created_at->diffForHumans() : 'Recently' }}
                            </div>
                        </div>
                    </div>
                @empty
                    <div class="text-center text-muted py-4 small">
                        No recent platform activity recorded yet.
                    </div>
                @endforelse
            </div>

        </div>

    </div>



    {{-- System Status --}}
    <div class="admin-panel-card">

        <div class="panel-card-header">

            <div>

                <h2 class="panel-card-title">
                    System Status
                </h2>

                <p class="panel-card-subtitle">
                    Core services
                </p>

            </div>


            <span class="system-healthy-pill">

                <span class="healthy-dot"></span>

                Operational

            </span>

        </div>


        <div class="panel-card-body">

            <div class="health-services-list">


                <div class="health-item">

                    <div class="health-item-info">

                        <i class="fa-solid fa-server health-service-icon"></i>

                        <div>

                            <div class="health-service-title">
                                Application
                            </div>

                            <div class="health-service-meta">
                                Laravel Application
                            </div>

                        </div>

                    </div>


                    <span class="service-status-pill status-operational">

                        <span class="pill-dot"></span>

                        Operational

                    </span>

                </div>


                <div class="health-item">

                    <div class="health-item-info">

                        <i class="fa-solid fa-database health-service-icon"></i>

                        <div>

                            <div class="health-service-title">
                                Database
                            </div>

                            <div class="health-service-meta">
                                MySQL
                            </div>

                        </div>

                    </div>


                    <span class="service-status-pill status-operational">

                        <span class="pill-dot"></span>

                        Operational

                    </span>

                </div>


                <div class="health-item">

                    <div class="health-item-info">

                        <i class="fa-solid fa-shield-halved health-service-icon"></i>

                        <div>

                            <div class="health-service-title">
                                Admin Authentication
                            </div>

                            <div class="health-service-meta">
                                Admin Guard
                            </div>

                        </div>

                    </div>


                    <span class="service-status-pill status-operational">

                        <span class="pill-dot"></span>

                        Operational

                    </span>

                </div>


            </div>

        </div>

    </div>



    {{-- Quick Actions --}}
    <div class="admin-panel-card">

        <div class="panel-card-header">

            <div>

                <h2 class="panel-card-title">
                    Quick Actions
                </h2>

                <p class="panel-card-subtitle">
                    Frequently used tasks
                </p>

            </div>

        </div>


        <div class="panel-card-body">

            <div class="quick-actions-grid">


                <a href="{{ route('admin.categories.index') }}"
                    class="quick-action-btn action-primary">

                    <div class="quick-action-icon">

                        <i class="fa-solid fa-folder-plus"></i>

                    </div>

                    <div class="quick-action-info">

                        <span class="quick-action-name">
                            Add Category
                        </span>

                        <span class="quick-action-sub">
                            Organize marketplace
                        </span>

                    </div>

                </a>


                <a href="{{ route('admin.technologies.index') }}"
                    class="quick-action-btn action-indigo">
                    <div class="quick-action-icon">
                        <i class="fa-solid fa-microchip"></i>
                    </div>

                    <div class="quick-action-info">
                        <span class="quick-action-name">
                            Add Technology
                        </span>
                        <span class="quick-action-sub">
                            Frameworks & languages
                        </span>
                    </div>
                </a>


                <a href="{{ route('admin.projects.index') }}"
                    class="quick-action-btn action-amber">
                    <div class="quick-action-icon">
                        <i class="fa-solid fa-list-check"></i>
                    </div>
                    <div class="quick-action-info">
                        <span class="quick-action-name">
                            Review Projects
                        </span>
                        <span class="quick-action-sub">
                            Pending approvals
                        </span>
                    </div>
                </a>


                <a href="{{ route('admin.users.index') }}"
                    class="quick-action-btn action-cyan">
                    <div class="quick-action-icon">
                        <i class="fa-solid fa-users-gear"></i>
                    </div>
                    <div class="quick-action-info">
                        <span class="quick-action-name">
                            View Users
                        </span>
                        <span class="quick-action-sub">
                            Manage accounts
                        </span>
                    </div>
                </a>
            </div>
        </div>
    </div>
</div>

@endsection



{{-- ==========================================
     DASHBOARD SCRIPTS
=========================================== --}}

@push('scripts')
{{-- Chart.js CDN for Admin dashboard charts --}}
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
@php
    $initialRevenueChart = $revenueChart ?? ['labels' => [], 'revenue' => [], 'orders' => [], 'currency' => 'INR'];
    $initialProjectStatus = $projectStatus ?? ['total' => 0, 'distribution' => []];
@endphp
<script>
document.addEventListener('DOMContentLoaded', function () {
    const analyticsUrl = @json(route('admin.dashboard.analytics'));
    let currentPeriod = @json($period ?? '30D');
    let currentCurrency = @json($currency ?? 'INR');
    const initialRevenueData = @json($initialRevenueChart);
    const projectStatusData = @json($initialProjectStatus);

    let revenueChartInstance = null;
    let statusChartInstance = null;

    function formatCurrencyValue(amount, currency) {
        const symbol = currency === 'USD' ? '$' : '₹';
        return symbol + Number(amount || 0).toLocaleString('en-IN', { minimumFractionDigits: 2, maximumFractionDigits: 2 });
    }

    function renderRevenueChart(chartData) {
        const canvas = document.getElementById('revenueChart');
        if (!canvas || typeof Chart === 'undefined') return;

        const labels = chartData.labels || [];
        const revenues = chartData.revenue || [];
        const orders = chartData.orders || [];
        const currency = chartData.currency || currentCurrency;
        const symbol = currency === 'USD' ? '$' : '₹';

        if (revenueChartInstance) {
            revenueChartInstance.destroy();
        }

        const ctx = canvas.getContext('2d');
        const gradient = ctx.createLinearGradient(0, 0, 0, 280);
        gradient.addColorStop(0, 'rgba(99, 102, 241, 0.25)');
        gradient.addColorStop(1, 'rgba(99, 102, 241, 0.0)');

        revenueChartInstance = new Chart(ctx, {
            type: 'line',
            data: {
                labels: labels,
                datasets: [{
                    label: 'Paid Revenue (' + currency + ')',
                    data: revenues,
                    borderColor: '#6366f1',
                    backgroundColor: gradient,
                    borderWidth: 2.5,
                    tension: 0.35,
                    fill: true,
                    pointRadius: 3,
                    pointHoverRadius: 5,
                    pointBackgroundColor: '#6366f1'
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                interaction: { mode: 'index', intersect: false },
                plugins: {
                    legend: { display: false },
                    tooltip: {
                        callbacks: {
                            label: function (context) {
                                const val = context.parsed.y || 0;
                                const ord = orders[context.dataIndex] || 0;
                                return symbol + val.toLocaleString('en-IN', { minimumFractionDigits: 2, maximumFractionDigits: 2 }) + ' (' + ord + ' paid orders)';
                            }
                        }
                    }
                },
                scales: {
                    x: { grid: { display: false }, ticks: { maxTicksLimit: 10 } },
                    y: {
                        beginAtZero: true,
                        ticks: {
                            callback: function (value) {
                                return symbol + Number(value).toLocaleString('en-IN');
                            }
                        }
                    }
                }
            }
        });
    }

    function renderProjectStatusChart(statusData) {
        const canvas = document.getElementById('projectStatusChart');
        if (!canvas || typeof Chart === 'undefined') return;

        const dist = statusData.distribution || {};
        const approved = dist.approved ? dist.approved.count : 0;
        const pending = dist.pending ? dist.pending.count : 0;
        const rejected = dist.rejected ? dist.rejected.count : 0;
        const draft = dist.draft ? dist.draft.count : 0;

        const hasData = (approved + pending + rejected + draft) > 0;

        if (statusChartInstance) {
            statusChartInstance.destroy();
        }

        statusChartInstance = new Chart(canvas.getContext('2d'), {
            type: 'doughnut',
            data: {
                labels: hasData ? ['Approved', 'Pending', 'Rejected', 'Draft'] : ['No Projects'],
                datasets: [{
                    data: hasData ? [approved, pending, rejected, draft] : [1],
                    backgroundColor: hasData
                        ? ['#10b981', '#f59e0b', '#ef4444', '#94a3b8']
                        : ['#e2e8f0'],
                    borderWidth: 0
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                cutout: '72%',
                plugins: {
                    legend: { display: false }
                }
            }
        });
    }

    function updateRevenueStatCard(overview) {
        const amountEl = document.getElementById('statRevenueAmount');
        const trendEl = document.getElementById('statRevenueTrend');
        if (amountEl && overview) {
            amountEl.textContent = formatCurrencyValue(overview.total_revenue, overview.currency);
        }
        if (trendEl && overview && overview.trends && overview.trends.revenue) {
            const revTrend = overview.trends.revenue;
            trendEl.className = 'stat-trend ' + (revTrend.direction === 'up' ? 'trend-positive' : (revTrend.direction === 'down' ? 'trend-negative' : 'trend-neutral'));
            const iconClass = revTrend.direction === 'up' ? 'fa-arrow-trend-up' : (revTrend.direction === 'down' ? 'fa-arrow-trend-down' : 'fa-minus');
            const sign = revTrend.percentage > 0 ? '+' : '';
            trendEl.innerHTML = '<i class="fa-solid ' + iconClass + '"></i><span>' + sign + Number(revTrend.percentage).toFixed(1) + '%</span><span class="trend-text">' + revTrend.text + '</span>';
        }
    }

    async function fetchAndUpdateAnalytics() {
        try {
            const url = analyticsUrl + '?period=' + encodeURIComponent(currentPeriod) + '&currency=' + encodeURIComponent(currentCurrency);
            const res = await fetch(url, { headers: { 'Accept': 'application/json', 'X-Requested-With': 'XMLHttpRequest' } });
            if (!res.ok) return;
            const data = await res.json();
            if (data.success) {
                renderRevenueChart(data.revenue_chart);
                updateRevenueStatCard(data.overview);
            }
        } catch (err) {
            console.error('Failed to load dashboard analytics', err);
        }
    }

    document.querySelectorAll('.range-filter-btn').forEach(function (btn) {
        btn.addEventListener('click', function () {
            document.querySelectorAll('.range-filter-btn').forEach(b => b.classList.remove('active'));
            this.classList.add('active');
            currentPeriod = this.getAttribute('data-range') || '30D';
            fetchAndUpdateAnalytics();
        });
    });

    document.querySelectorAll('.currency-filter-btn').forEach(function (btn) {
        btn.addEventListener('click', function () {
            document.querySelectorAll('.currency-filter-btn').forEach(b => b.classList.remove('active'));
            this.classList.add('active');
            currentCurrency = this.getAttribute('data-currency') || 'INR';
            fetchAndUpdateAnalytics();
        });
    });

    renderRevenueChart(initialRevenueData);
    renderProjectStatusChart(projectStatusData);
});
</script>
@endpush