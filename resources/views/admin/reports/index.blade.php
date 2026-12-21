@extends('admin.layouts.app')

@section('title', 'Reports & Analytics — Admin Panel')

@push('styles')
<link rel="stylesheet" href="{{ asset('assets/css/admin-reports.css') }}">
@endpush

@section('content')
@php
    $isTestMode = str_contains(strtolower((string) $paymentModeLabel), 'test');
@endphp

<div class="container-fluid py-4 dm-rep-page">
    {{-- Page Header --}}
    <header class="dm-rep-header">
        <div>
            <div class="dm-rep-title-row">
                <h1 class="dm-rep-title">Reports &amp; Analytics</h1>
                <span class="dm-rep-mode-badge {{ $isTestMode ? 'is-test' : 'is-live' }}">
                    <span class="dm-rep-mode-dot" aria-hidden="true"></span>
                    <span>{{ $paymentModeLabel }}</span>
                </span>
            </div>
            <p class="dm-rep-subtitle">
                Real-time marketplace metrics with strictly separated currencies &middot;
                <strong>{{ $from->format('M d, Y') }}</strong> – <strong>{{ $to->format('M d, Y') }}</strong>
            </p>
        </div>

        <div class="dm-rep-header-actions">
            <nav class="dm-rep-presets" aria-label="Date range presets">
                @foreach([7, 30, 90, 365] as $d)
                    <a href="{{ route('admin.reports.index', ['days' => $d]) }}"
                       class="dm-rep-preset-btn {{ !$isCustom && $days === $d ? 'is-active' : '' }}">
                        {{ $d === 365 ? '12M' : $d . 'D' }}
                    </a>
                @endforeach
            </nav>

            <a href="{{ route('admin.reports.export', ['days' => $days, 'from' => request('from'), 'to' => request('to')]) }}"
               class="dm-rep-export-btn" id="dmRepExportBtn">
                <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                    <path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4"></path>
                    <polyline points="7 10 12 15 17 10"></polyline>
                    <line x1="12" y1="15" x2="12" y2="3"></line>
                </svg>
                <span>Export CSV</span>
            </a>
        </div>
    </header>

    {{-- Custom Date Range Filter --}}
    <form method="GET" action="{{ route('admin.reports.index') }}" class="dm-rep-filter-card" id="dmRepFilterForm">
        <div class="row g-3 align-items-end">
            <div class="col-sm-6 col-md-3">
                <label for="repFromDate" class="dm-rep-filter-label">From Date</label>
                <input type="date" id="repFromDate" name="from" value="{{ $from->format('Y-m-d') }}" class="form-control dm-rep-filter-input">
            </div>
            <div class="col-sm-6 col-md-3">
                <label for="repToDate" class="dm-rep-filter-label">To Date</label>
                <input type="date" id="repToDate" name="to" value="{{ $to->format('Y-m-d') }}" class="form-control dm-rep-filter-input">
            </div>
            <div class="col-sm-6 col-md-2">
                <button type="submit" class="btn dm-rep-apply-btn w-100" id="dmRepApplyBtn">Apply Range</button>
            </div>
            <div class="col-sm-6 col-md-4 text-md-end">
                <span class="dm-rep-range-meta">
                    {{ $isCustom ? 'Custom range active' : 'Showing last ' . ($days === 365 ? '12 months' : $days . ' days') }}
                </span>
            </div>
        </div>
    </form>

    {{-- 8 KPI / Statistics Cards --}}
    <section class="dm-rep-kpi-grid" aria-label="Key Performance Indicators">
        {{-- 1. Total Users --}}
        <div class="dm-rep-kpi-card">
            <div class="dm-rep-kpi-top">
                <span class="dm-rep-kpi-label">Total Users</span>
                <span class="dm-rep-kpi-icon tone-indigo" aria-hidden="true">
                    <svg width="17" height="17" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.1" stroke-linecap="round" stroke-linejoin="round"><path d="M16 21v-2a4 4 0 0 0-4-4H6a4 4 0 0 0-4 4v2"></path><circle cx="9" cy="7" r="4"></circle><path d="M22 21v-2a4 4 0 0 0-3-3.87"></path><path d="M16 3.13a4 4 0 0 1 0 7.75"></path></svg>
                </span>
            </div>
            <div class="dm-rep-kpi-value">{{ number_format($totalUsers) }}</div>
            <div class="dm-rep-kpi-sub">Buyers &amp; developers</div>
        </div>

        {{-- 2. Buyers --}}
        <div class="dm-rep-kpi-card">
            <div class="dm-rep-kpi-top">
                <span class="dm-rep-kpi-label">Buyers</span>
                <span class="dm-rep-kpi-icon tone-sky" aria-hidden="true">
                    <svg width="17" height="17" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.1" stroke-linecap="round" stroke-linejoin="round"><path d="M6 2 3 6v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2V6l-3-4Z"></path><path d="M3 6h18"></path><path d="M16 10a4 4 0 0 1-8 0"></path></svg>
                </span>
            </div>
            <div class="dm-rep-kpi-value">{{ number_format($totalBuyers) }}</div>
            <div class="dm-rep-kpi-sub">Registered buyer accounts</div>
        </div>

        {{-- 3. Developers --}}
        <div class="dm-rep-kpi-card">
            <div class="dm-rep-kpi-top">
                <span class="dm-rep-kpi-label">Developers</span>
                <span class="dm-rep-kpi-icon tone-violet" aria-hidden="true">
                    <svg width="17" height="17" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.1" stroke-linecap="round" stroke-linejoin="round"><polyline points="16 18 22 12 16 6"></polyline><polyline points="8 6 2 12 8 18"></polyline></svg>
                </span>
            </div>
            <div class="dm-rep-kpi-value">{{ number_format($totalDevelopers) }}</div>
            <div class="dm-rep-kpi-sub">Active creator accounts</div>
        </div>

        {{-- 4. Total Projects --}}
        <div class="dm-rep-kpi-card">
            <div class="dm-rep-kpi-top">
                <span class="dm-rep-kpi-label">Total Projects</span>
                <span class="dm-rep-kpi-icon tone-indigo" aria-hidden="true">
                    <svg width="17" height="17" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.1" stroke-linecap="round" stroke-linejoin="round"><polygon points="12 2 2 7 12 12 22 7 12 2"></polygon><polyline points="2 17 12 22 22 17"></polyline><polyline points="2 12 12 17 22 12"></polyline></svg>
                </span>
            </div>
            <div class="dm-rep-kpi-value">{{ number_format($totalProjects) }}</div>
            <div class="dm-rep-kpi-sub">All marketplace listings</div>
        </div>

        {{-- 5. Paid Orders --}}
        <div class="dm-rep-kpi-card">
            <div class="dm-rep-kpi-top">
                <span class="dm-rep-kpi-label">Paid Orders</span>
                <span class="dm-rep-kpi-icon tone-emerald" aria-hidden="true">
                    <svg width="17" height="17" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.1" stroke-linecap="round" stroke-linejoin="round"><circle cx="9" cy="21" r="1"></circle><circle cx="20" cy="21" r="1"></circle><path d="M1 1h4l2.68 13.39a2 2 0 0 0 2 1.61h9.72a2 2 0 0 0 2-1.61L23 6H6"></path></svg>
                </span>
            </div>
            <div class="dm-rep-kpi-value" style="color: #059669;">{{ number_format($totalPaidOrders) }}</div>
            <div class="dm-rep-kpi-sub">Completed purchases</div>
        </div>

        {{-- 6. Downloads --}}
        <div class="dm-rep-kpi-card">
            <div class="dm-rep-kpi-top">
                <span class="dm-rep-kpi-label">Downloads</span>
                <span class="dm-rep-kpi-icon tone-sky" aria-hidden="true">
                    <svg width="17" height="17" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.1" stroke-linecap="round" stroke-linejoin="round"><path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4"></path><polyline points="7 10 12 15 17 10"></polyline><line x1="12" y1="15" x2="12" y2="3"></line></svg>
                </span>
            </div>
            <div class="dm-rep-kpi-value" style="color: #0284c7;">{{ number_format($totalDownloads) }}</div>
            <div class="dm-rep-kpi-sub">Buyer ZIP downloads</div>
        </div>

        {{-- 7. Average Rating --}}
        <div class="dm-rep-kpi-card">
            <div class="dm-rep-kpi-top">
                <span class="dm-rep-kpi-label">Average Rating</span>
                <span class="dm-rep-kpi-icon tone-amber" aria-hidden="true">
                    <svg width="17" height="17" viewBox="0 0 24 24" fill="currentColor"><polygon points="12 2 15.09 8.26 22 9.27 17 14.14 18.18 21.02 12 17.77 5.82 21.02 7 14.14 2 9.27 8.91 8.26 12 2"></polygon></svg>
                </span>
            </div>
            <div class="dm-rep-kpi-value">{{ number_format($avgRating, 2) }} <span style="font-size: 1rem; color: #d97706;">&#9733;</span></div>
            <div class="dm-rep-kpi-sub">Verified buyer reviews</div>
        </div>

        {{-- 8. Verified Volume (Currency-Separated) --}}
        <div class="dm-rep-kpi-card">
            <div class="dm-rep-kpi-top">
                <span class="dm-rep-kpi-label">Verified Volume</span>
                <span class="dm-rep-kpi-icon tone-emerald" aria-hidden="true">
                    <svg width="17" height="17" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.1" stroke-linecap="round" stroke-linejoin="round"><line x1="12" y1="1" x2="12" y2="23"></line><path d="M17 5H9.5a3.5 3.5 0 0 0 0 7h5a3.5 3.5 0 0 1 0 7H6"></path></svg>
                </span>
            </div>
            <div class="dm-rep-kpi-value is-volume">
                @forelse($revenueByCurrency as $curr => $total)
                    <div class="dm-rep-volume-row">
                        <span class="dm-rep-curr-tag">{{ strtoupper((string) $curr) }}</span>
                        <span>{{ number_format((float) $total, 2) }}</span>
                    </div>
                @empty
                    <span class="text-muted">No volume yet</span>
                @endforelse
            </div>
            <div class="dm-rep-kpi-sub">Currencies kept separate</div>
        </div>
    </section>

    {{-- Chart.js Analytics Grid --}}
    <div class="row g-3 mb-4">
        {{-- A. Verified Revenue Trend --}}
        <div class="col-lg-6">
            <div class="dm-rep-card">
                <div class="dm-rep-card-head">
                    <div>
                        <h2 class="dm-rep-card-title">Verified Revenue Trend</h2>
                        <p class="dm-rep-card-sub">Daily verified payment volume split by currency</p>
                    </div>
                </div>
                <div class="dm-rep-chart-box" id="revChartWrap">
                    <canvas id="revChart"></canvas>
                </div>
            </div>
        </div>

        {{-- B. Orders Trend --}}
        <div class="col-lg-6">
            <div class="dm-rep-card">
                <div class="dm-rep-card-head">
                    <div>
                        <h2 class="dm-rep-card-title">Orders Trend</h2>
                        <p class="dm-rep-card-sub">Order volume across the selected period</p>
                    </div>
                </div>
                <div class="dm-rep-chart-box" id="ordersChartWrap">
                    <canvas id="ordersChart"></canvas>
                </div>
            </div>
        </div>

        {{-- C. Project Approval Distribution --}}
        <div class="col-lg-4">
            <div class="dm-rep-card">
                <div class="dm-rep-card-head">
                    <div>
                        <h2 class="dm-rep-card-title">Project Approval Distribution</h2>
                        <p class="dm-rep-card-sub">Breakdown by moderation status</p>
                    </div>
                </div>
                <div class="dm-rep-chart-box is-compact" id="projectStatusChartWrap">
                    <canvas id="projectStatusChart"></canvas>
                </div>
            </div>
        </div>

        {{-- D. Top Technologies --}}
        <div class="col-lg-4">
            <div class="dm-rep-card">
                <div class="dm-rep-card-head">
                    <div>
                        <h2 class="dm-rep-card-title">Top Technologies</h2>
                        <p class="dm-rep-card-sub">Most-used stacks in marketplace listings</p>
                    </div>
                </div>
                <div class="dm-rep-chart-box is-compact" id="techChartWrap">
                    <canvas id="techChart"></canvas>
                </div>
            </div>
        </div>

        {{-- E. Most Downloaded Projects --}}
        <div class="col-lg-4">
            <div class="dm-rep-card">
                <div class="dm-rep-card-head">
                    <div>
                        <h2 class="dm-rep-card-title">Most Downloaded Projects</h2>
                        <p class="dm-rep-card-sub">Highest buyer ZIP download counts</p>
                    </div>
                </div>
                <div class="dm-rep-chart-box is-compact" id="downloadsChartWrap">
                    <canvas id="downloadsChart"></canvas>
                </div>
            </div>
        </div>
    </div>

    {{-- Rankings & Recent Transactions --}}
    <div class="row g-3">
        {{-- Top Selling Projects --}}
        <div class="col-lg-6">
            <div class="dm-rep-card">
                <div class="dm-rep-card-head">
                    <div>
                        <h2 class="dm-rep-card-title">Top Selling Projects</h2>
                        <p class="dm-rep-card-sub">Highest-grossing paid projects in range</p>
                    </div>
                </div>
                <div class="dm-rep-table-wrap">
                    <table class="dm-rep-table">
                        <thead>
                            <tr>
                                <th>Project</th>
                                <th class="text-end">Sales</th>
                                <th class="text-end">Gross</th>
                                <th>Currency</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($topSellingProjects as $row)
                                <tr>
                                    <td class="fw-semibold">{{ $row->title ?? ('#' . $row->project_id) }}</td>
                                    <td class="dm-rep-num">{{ number_format((int) $row->sales_count) }}</td>
                                    <td class="dm-rep-num fw-semibold">{{ number_format((float) $row->gross_total, 2) }}</td>
                                    <td><span class="dm-rep-curr-tag">{{ strtoupper((string) $row->curr) }}</span></td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="4" class="text-center text-muted py-4">No paid sales in this period.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        {{-- Top Developers --}}
        <div class="col-lg-6">
            <div class="dm-rep-card">
                <div class="dm-rep-card-head">
                    <div>
                        <h2 class="dm-rep-card-title">Top Developers</h2>
                        <p class="dm-rep-card-sub">Leading creators by gross paid revenue</p>
                    </div>
                </div>
                <div class="dm-rep-table-wrap">
                    <table class="dm-rep-table">
                        <thead>
                            <tr>
                                <th>Developer</th>
                                <th class="text-end">Sales</th>
                                <th class="text-end">Projects</th>
                                <th class="text-end">Gross</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($topDevelopers as $row)
                                <tr>
                                    <td class="fw-semibold">{{ $row->developer?->name ?? ('#' . $row->developer_id) }}</td>
                                    <td class="dm-rep-num">{{ number_format((int) $row->sales_count) }}</td>
                                    <td class="dm-rep-num">{{ number_format((int) $row->projects_sold) }}</td>
                                    <td class="dm-rep-num fw-semibold">
                                        <span class="dm-rep-curr-tag me-1">{{ strtoupper((string) $row->curr) }}</span>
                                        {{ number_format((float) $row->gross_total, 2) }}
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="4" class="text-center text-muted py-4">No developer sales in this period.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        {{-- Recent Transactions --}}
        <div class="col-12">
            <div class="dm-rep-card">
                <div class="dm-rep-card-head">
                    <div>
                        <h2 class="dm-rep-card-title">Recent Transactions</h2>
                        <p class="dm-rep-card-sub">Latest payment records (no private buyer data exposed)</p>
                    </div>
                </div>
                <div class="dm-rep-table-wrap">
                    <table class="dm-rep-table">
                        <thead>
                            <tr>
                                <th>Order</th>
                                <th>Payment Ref</th>
                                <th class="text-end">Amount</th>
                                <th>Status</th>
                                <th>Date</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($recentTransactions as $tx)
                                @php
                                    $txStatus = strtolower((string) $tx->status);
                                    $statusClass = match ($txStatus) {
                                        'verified', 'paid', 'captured', 'completed' => 'is-success',
                                        'pending', 'created', 'initiated' => 'is-pending',
                                        'failed', 'cancelled', 'refunded' => 'is-failed',
                                        default => 'is-neutral',
                                    };
                                @endphp
                                <tr>
                                    <td class="dm-rep-mono">{{ $tx->order?->order_number ?? '—' }}</td>
                                    <td class="dm-rep-mono">{{ $tx->provider_payment_id ?? $tx->provider_order_id ?? ('#' . $tx->id) }}</td>
                                    <td class="dm-rep-num fw-semibold">
                                        <span class="dm-rep-curr-tag me-1">{{ strtoupper((string) $tx->currency) }}</span>
                                        {{ number_format((float) $tx->amount, 2) }}
                                    </td>
                                    <td><span class="dm-rep-status {{ $statusClass }}">{{ ucfirst($txStatus) }}</span></td>
                                    <td class="text-muted small text-nowrap">{{ $tx->created_at?->format('M d, Y H:i') }}</td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="5" class="text-center text-muted py-4">No transactions in this period.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.3/dist/chart.umd.min.js"></script>
<script>
(function () {
    const revTrend = @json($revTrend);
    const ordersTrend = @json($ordersTrend);
    const projectStatus = @json($projectStatusDist);
    const topTechs = @json($topTechnologies);
    const topDownloads = @json($topDownloaded);

    const gridColor = 'rgba(148, 163, 184, 0.16)';
    const tickColor = '#64748b';
    const fontFamily = "'Plus Jakarta Sans', 'Inter', system-ui, sans-serif";

    function showEmpty(wrapId, title, sub) {
        const wrap = document.getElementById(wrapId);
        if (!wrap) return;
        wrap.innerHTML =
            '<div class="dm-rep-empty">' +
            '<div class="dm-rep-empty-icon"><svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M3 3v18h18"></path><path d="m7 14 4-4 3 3 5-6"></path></svg></div>' +
            '<div class="dm-rep-empty-title">' + title + '</div>' +
            '<div class="dm-rep-empty-sub">' + sub + '</div>' +
            '</div>';
    }

    const baseTooltip = {
        backgroundColor: '#0f172a',
        titleColor: '#f8fafc',
        bodyColor: '#e2e8f0',
        padding: 10,
        cornerRadius: 8,
        displayColors: true,
        boxPadding: 4,
        titleFont: { family: fontFamily, weight: '700', size: 12 },
        bodyFont: { family: fontFamily, size: 12 }
    };

    // A. Verified Revenue Trend
    if (!revTrend.length) {
        showEmpty('revChartWrap', 'No verified revenue yet', 'Try selecting a wider date range.');
    } else {
        const revDates = [...new Set(revTrend.map(r => r.dt))];
        const currencies = [...new Set(revTrend.map(r => r.curr))];
        const linePalette = ['#4f46e5', '#059669', '#d97706', '#dc2626'];
        new Chart(document.getElementById('revChart'), {
            type: 'line',
            data: {
                labels: revDates,
                datasets: currencies.map((c, i) => ({
                    label: c,
                    data: revDates.map(d => Number((revTrend.find(r => r.dt === d && r.curr === c) || {}).total || 0)),
                    borderColor: linePalette[i % linePalette.length],
                    backgroundColor: linePalette[i % linePalette.length] + '18',
                    borderWidth: 2.2,
                    tension: 0.35,
                    fill: true,
                    pointRadius: 3,
                    pointHoverRadius: 5
                }))
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                interaction: { mode: 'index', intersect: false },
                plugins: {
                    legend: { position: 'bottom', labels: { usePointStyle: true, boxWidth: 8, color: tickColor, font: { family: fontFamily, size: 12 } } },
                    tooltip: {
                        ...baseTooltip,
                        callbacks: {
                            label: ctx => ' ' + ctx.dataset.label + ' ' + Number(ctx.parsed.y || 0).toLocaleString('en-IN', { minimumFractionDigits: 2, maximumFractionDigits: 2 })
                        }
                    }
                },
                scales: {
                    x: { grid: { display: false }, ticks: { color: tickColor, maxTicksLimit: 8, font: { family: fontFamily, size: 11 } } },
                    y: { beginAtZero: true, grid: { color: gridColor }, ticks: { color: tickColor, font: { family: fontFamily, size: 11 } } }
                }
            }
        });
    }

    // B. Orders Trend
    if (!ordersTrend.length) {
        showEmpty('ordersChartWrap', 'No orders in this period', 'Orders will appear here once placed.');
    } else {
        const ordDates = [...new Set(ordersTrend.map(r => r.dt))];
        new Chart(document.getElementById('ordersChart'), {
            type: 'bar',
            data: {
                labels: ordDates,
                datasets: [{
                    label: 'Orders',
                    data: ordDates.map(d => ordersTrend.filter(r => r.dt === d).reduce((s, r) => s + Number(r.total), 0)),
                    backgroundColor: '#6366f1',
                    borderRadius: 6,
                    maxBarThickness: 28
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: { display: false },
                    tooltip: baseTooltip
                },
                scales: {
                    x: { grid: { display: false }, ticks: { color: tickColor, maxTicksLimit: 8, font: { family: fontFamily, size: 11 } } },
                    y: { beginAtZero: true, grid: { color: gridColor }, ticks: { precision: 0, color: tickColor, font: { family: fontFamily, size: 11 } } }
                }
            }
        });
    }

    // C. Project Approval Distribution
    const statusVals = Object.values(projectStatus || {}).map(Number);
    const statusSum = statusVals.reduce((a, b) => a + b, 0);
    if (!statusSum) {
        showEmpty('projectStatusChartWrap', 'No projects yet', 'Status breakdown appears once projects exist.');
    } else {
        new Chart(document.getElementById('projectStatusChart'), {
            type: 'doughnut',
            data: {
                labels: Object.keys(projectStatus).map(k => k.charAt(0).toUpperCase() + k.slice(1)),
                datasets: [{
                    data: statusVals,
                    backgroundColor: ['#10b981', '#f59e0b', '#ef4444', '#94a3b8'],
                    borderWidth: 2,
                    borderColor: '#ffffff'
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                cutout: '68%',
                plugins: {
                    legend: { position: 'bottom', labels: { usePointStyle: true, boxWidth: 8, color: tickColor, font: { family: fontFamily, size: 11 } } },
                    tooltip: baseTooltip
                }
            }
        });
    }

    // D. Top Technologies
    if (!topTechs.length) {
        showEmpty('techChartWrap', 'No technology data', 'Assign technologies to projects to populate.');
    } else {
        new Chart(document.getElementById('techChart'), {
            type: 'bar',
            data: {
                labels: topTechs.map(t => t.name),
                datasets: [{
                    label: 'Projects',
                    data: topTechs.map(t => t.projects_count),
                    backgroundColor: '#7c3aed',
                    borderRadius: 6,
                    barThickness: 16
                }]
            },
            options: {
                indexAxis: 'y',
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: { display: false },
                    tooltip: baseTooltip
                },
                scales: {
                    x: { beginAtZero: true, grid: { color: gridColor }, ticks: { precision: 0, color: tickColor, font: { family: fontFamily, size: 11 } } },
                    y: { grid: { display: false }, ticks: { color: '#334155', font: { family: fontFamily, size: 11, weight: '600' } } }
                }
            }
        });
    }

    // E. Most Downloaded Projects
    if (!topDownloads.length) {
        showEmpty('downloadsChartWrap', 'No downloads yet', 'Buyer ZIP downloads will appear here.');
    } else {
        new Chart(document.getElementById('downloadsChart'), {
            type: 'bar',
            data: {
                labels: topDownloads.map(d => {
                    const t = d.project ? d.project.title : ('#' + d.project_id);
                    return t.length > 22 ? t.slice(0, 21) + '…' : t;
                }),
                datasets: [{
                    label: 'Downloads',
                    data: topDownloads.map(d => d.downloads_count),
                    backgroundColor: '#0284c7',
                    borderRadius: 6,
                    barThickness: 16
                }]
            },
            options: {
                indexAxis: 'y',
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: { display: false },
                    tooltip: baseTooltip
                },
                scales: {
                    x: { beginAtZero: true, grid: { color: gridColor }, ticks: { precision: 0, color: tickColor, font: { family: fontFamily, size: 11 } } },
                    y: { grid: { display: false }, ticks: { color: '#334155', font: { family: fontFamily, size: 11, weight: '600' } } }
                }
            }
        });
    }

    // Subtle loading feedback when applying custom range
    document.getElementById('dmRepFilterForm')?.addEventListener('submit', function () {
        const btn = document.getElementById('dmRepApplyBtn');
        if (btn) {
            btn.disabled = true;
            btn.textContent = 'Applying...';
        }
    });
})();
</script>
@endsection
