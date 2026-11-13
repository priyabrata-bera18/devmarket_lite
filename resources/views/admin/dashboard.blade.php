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
            {{ number_format($totalUsers ?? 1248) }}
        </div>

        <div class="stat-trend trend-positive">
            <i class="fa-solid fa-arrow-trend-up"></i>
            <span>+12.8%</span>
            <span class="trend-text">
                from last month
            </span>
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
            {{ number_format($totalDevelopers ?? 428) }}
        </div>

        <div class="stat-trend trend-positive">
            <i class="fa-solid fa-arrow-trend-up"></i>
            <span>+8.4%</span>
            <span class="trend-text">
                from last month
            </span>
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
            {{ number_format($totalBuyers ?? 820) }}
        </div>

        <div class="stat-trend trend-positive">
            <i class="fa-solid fa-arrow-trend-up"></i>
            <span>+15.2%</span>
            <span class="trend-text">
                from last month
            </span>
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
            {{ number_format($totalProjects ?? 356) }}
        </div>

        <div class="stat-trend trend-positive">
            <i class="fa-solid fa-arrow-trend-up"></i>
            <span>+6.1%</span>
            <span class="trend-text">
                from last month
            </span>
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
            {{ number_format($totalOrders ?? 1024) }}
        </div>

        <div class="stat-trend trend-positive">
            <i class="fa-solid fa-arrow-trend-up"></i>
            <span>+18.7%</span>
            <span class="trend-text">
                from last month
            </span>
        </div>
    </div>

    {{-- Revenue --}}
    <div class="stat-card stat-card-emerald">
        <div class="stat-watermark-icon">
            <i class="fa-solid fa-indian-rupee-sign"></i>
        </div>
        <div class="stat-card-top">
            <span class="stat-label">
                Revenue
            </span>
            <div class="stat-icon-box stat-icon-emerald">
                <i class="fa-solid fa-indian-rupee-sign"></i>
            </div>
        </div>

        <div class="stat-number">
            {{ $totalRevenue ?? '₹2.48L' }}
        </div>

        <div class="stat-trend trend-positive">
            <i class="fa-solid fa-arrow-trend-up"></i>
            <span>+24.3%</span>
            <span class="trend-text">
                from last month
            </span>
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


            <div class="chart-filter-pills">

                <button type="button"
                    class="chart-filter-btn"
                    data-range="7D">
                    7D
                </button>

                <button type="button"
                    class="chart-filter-btn active"
                    data-range="30D">
                    30D
                </button>

                <button type="button"
                    class="chart-filter-btn"
                    data-range="90D">
                    90D
                </button>

                <button type="button"
                    class="chart-filter-btn"
                    data-range="1Y">
                    1Y
                </button>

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

                    <span class="status-legend-val">
                        68%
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
                        18%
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
                        9%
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
                        5%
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


            <a href="#"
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

                        <td class="font-mono text-primary font-semibold">
                            #ORD-1024
                        </td>

                        <td>

                            <div class="table-user-cell">

                                <div class="avatar-circle-sm avatar-indigo">
                                    RK
                                </div>

                                <span class="table-user-name">
                                    Rahul Kumar
                                </span>

                            </div>

                        </td>

                        <td class="table-project-cell">

                            <i class="fa-brands fa-laravel text-danger me-1"></i>

                            Laravel CRM Pro

                        </td>

                        <td class="table-amount-cell">
                            ₹2,499
                        </td>

                        <td>

                            <span class="status-badge badge-completed">

                                <span class="badge-dot"></span>

                                Completed

                            </span>

                        </td>

                        <td class="table-date-cell">
                            Today, 2:40 PM
                        </td>

                        <td class="text-end">

                            <button class="btn btn-action-icon"
                                title="View Details">

                                <i class="fa-solid fa-eye"></i>

                            </button>

                        </td>

                    </tr>


                    <tr>

                        <td class="font-mono text-primary font-semibold">
                            #ORD-1023
                        </td>

                        <td>

                            <div class="table-user-cell">

                                <div class="avatar-circle-sm avatar-emerald">
                                    AS
                                </div>

                                <span class="table-user-name">
                                    Ananya Sen
                                </span>

                            </div>

                        </td>

                        <td class="table-project-cell">

                            <i class="fa-brands fa-react text-info me-1"></i>

                            Next.js SaaS Starter

                        </td>

                        <td class="table-amount-cell">
                            ₹3,999
                        </td>

                        <td>

                            <span class="status-badge badge-completed">

                                <span class="badge-dot"></span>

                                Completed

                            </span>

                        </td>

                        <td class="table-date-cell">
                            Today, 1:15 PM
                        </td>

                        <td class="text-end">

                            <button class="btn btn-action-icon">

                                <i class="fa-solid fa-eye"></i>

                            </button>

                        </td>

                    </tr>


                    <tr>

                        <td class="font-mono text-primary font-semibold">
                            #ORD-1022
                        </td>

                        <td>

                            <div class="table-user-cell">

                                <div class="avatar-circle-sm avatar-amber">
                                    VP
                                </div>

                                <span class="table-user-name">
                                    Vikram Patel
                                </span>

                            </div>

                        </td>

                        <td class="table-project-cell">

                            <i class="fa-brands fa-vuejs text-success me-1"></i>

                            Vue 3 Admin Kit

                        </td>

                        <td class="table-amount-cell">
                            ₹1,850
                        </td>

                        <td>

                            <span class="status-badge badge-pending">

                                <span class="badge-dot"></span>

                                Pending

                            </span>

                        </td>

                        <td class="table-date-cell">
                            Yesterday
                        </td>

                        <td class="text-end">

                            <button class="btn btn-action-icon">

                                <i class="fa-solid fa-eye"></i>

                            </button>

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


            <a href="#"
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


                    <tr>

                        <td>

                            <div class="table-user-cell">

                                <div class="avatar-circle-sm avatar-blue">
                                    DK
                                </div>

                                <div>

                                    <div class="table-user-name">
                                        Deepak Roy
                                    </div>

                                    <div class="table-user-email">
                                        deepak@devmarket.com
                                    </div>

                                </div>

                            </div>

                        </td>


                        <td>

                            <span class="role-pill pill-developer">

                                <i class="fa-solid fa-terminal me-1"></i>

                                Developer

                            </span>

                        </td>


                        <td>

                            <span class="status-badge badge-completed">

                                <span class="badge-dot"></span>

                                Active

                            </span>

                        </td>


                        <td class="text-end">

                            <button class="btn btn-action-icon">

                                <i class="fa-solid fa-ellipsis-vertical"></i>

                            </button>

                        </td>

                    </tr>


                    <tr>

                        <td>

                            <div class="table-user-cell">

                                <div class="avatar-circle-sm avatar-emerald">
                                    PS
                                </div>

                                <div>

                                    <div class="table-user-name">
                                        Pooja Sharma
                                    </div>

                                    <div class="table-user-email">
                                        pooja.sharma@gmail.com
                                    </div>

                                </div>

                            </div>

                        </td>


                        <td>

                            <span class="role-pill pill-buyer">

                                <i class="fa-solid fa-bag-shopping me-1"></i>

                                Buyer

                            </span>

                        </td>


                        <td>

                            <span class="status-badge badge-completed">

                                <span class="badge-dot"></span>

                                Active

                            </span>

                        </td>


                        <td class="text-end">

                            <button class="btn btn-action-icon">

                                <i class="fa-solid fa-ellipsis-vertical"></i>

                            </button>

                        </td>

                    </tr>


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


                <div class="activity-item">

                    <div class="activity-icon-node node-indigo">

                        <i class="fa-solid fa-code"></i>

                    </div>


                    <div class="activity-content">

                        <div class="activity-text">

                            Developer uploaded new project
                            <strong>
                                "Laravel CRM Dashboard"
                            </strong>

                        </div>

                        <div class="activity-meta">
                            12 minutes ago
                        </div>

                    </div>

                </div>


                <div class="activity-item">

                    <div class="activity-icon-node node-emerald">

                        <i class="fa-solid fa-cart-shopping"></i>

                    </div>


                    <div class="activity-content">

                        <div class="activity-text">

                            Buyer purchased
                            <strong>
                                "Portfolio Builder"
                            </strong>

                        </div>

                        <div class="activity-meta">
                            45 minutes ago
                        </div>

                    </div>

                </div>


                <div class="activity-item">

                    <div class="activity-icon-node node-blue">

                        <i class="fa-solid fa-check-double"></i>

                    </div>


                    <div class="activity-content">

                        <div class="activity-text">

                            Admin approved project
                            <strong>
                                "E-Commerce Platform"
                            </strong>

                        </div>

                        <div class="activity-meta">
                            2 hours ago
                        </div>

                    </div>

                </div>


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


                <a href="#"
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


                <a href="#"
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


                <a href="#"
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


                <a href="#"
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
<script>
    // Initialize admin.js charts once Chart.js CDN is loaded
    if (typeof initCharts === 'function') {
        initCharts();
    }
</script>
@endpush