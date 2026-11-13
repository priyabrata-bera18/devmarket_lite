/**
 * DevMarket Lite - Admin Control Center JS
 * Handles sidebar collapse, mobile drawer, dropdowns, keyboard shortcuts, and chart integrations.
 */

document.addEventListener('DOMContentLoaded', () => {
    initSidebar();
    initTopbarInteractions();
    initCharts();
});

// Prevent Back-Forward Cache (bfcache) resurrecting protected dashboard after logout
window.addEventListener('pageshow', (event) => {
    if (event.persisted || (window.performance && window.performance.navigation && window.performance.navigation.type === 2)) {
        window.location.reload();
    }
});

/**
 * Sidebar collapsible & mobile off-canvas behavior
 */
function initSidebar() {
    const sidebarToggleBtn = document.getElementById('adminSidebarToggle');
    const sidebarOverlay = document.getElementById('adminSidebarOverlay');
    const isMobile = () => window.innerWidth <= 992;

    // Restore desktop collapsed preference from localStorage
    const savedCollapsedState = localStorage.getItem('devmarket_admin_sidebar_collapsed');
    if (savedCollapsedState === 'true' && !isMobile()) {
        document.body.classList.add('admin-sidebar-collapsed');
    }

    function toggleSidebar() {
        if (isMobile()) {
            document.body.classList.toggle('admin-sidebar-mobile-open');
        } else {
            document.body.classList.toggle('admin-sidebar-collapsed');
            const isCollapsed = document.body.classList.contains('admin-sidebar-collapsed');
            localStorage.setItem('devmarket_admin_sidebar_collapsed', isCollapsed);
        }
    }

    // Both topbar toggle button and sidebar chevron collapse button
    const collapseBtn = document.getElementById('sidebarCollapseBtn');
    [sidebarToggleBtn, collapseBtn].forEach(btn => {
        if (btn) {
            btn.addEventListener('click', (e) => {
                e.preventDefault();
                toggleSidebar();
            });
        }
    });

    if (sidebarOverlay) {
        sidebarOverlay.addEventListener('click', () => {
            document.body.classList.remove('admin-sidebar-mobile-open');
        });
    }

    // Keyboard shortcut: Ctrl+B or Cmd+B to toggle sidebar
    window.addEventListener('keydown', (e) => {
        if ((e.ctrlKey || e.metaKey) && (e.key === 'b' || e.key === 'B')) {
            e.preventDefault();
            toggleSidebar();
        }
    });

    // Auto close mobile sidebar when window is resized above 992px
    window.addEventListener('resize', () => {
        if (!isMobile() && document.body.classList.contains('admin-sidebar-mobile-open')) {
            document.body.classList.remove('admin-sidebar-mobile-open');
        }
    });
}

/**
 * Topbar keyboard shortcut (Cmd+K / Ctrl+K) and interactive elements
 */
function initTopbarInteractions() {
    const searchInput = document.getElementById('topbarSearchInput') || document.getElementById('adminGlobalSearch');

    window.addEventListener('keydown', (e) => {
        if ((e.ctrlKey || e.metaKey) && (e.key === 'k' || e.key === 'K')) {
            if (searchInput) {
                e.preventDefault();
                searchInput.focus();
            }
        }
    });
}

/**
 * Initialize Chart.js for Revenue Overview & Project Status
 */
function initCharts() {
    if (typeof Chart === 'undefined') {
        console.warn('Chart.js is not loaded.');
        return;
    }

    // Default chart typography and style
    Chart.defaults.font.family = "'Inter', -apple-system, BlinkMacSystemFont, sans-serif";
    Chart.defaults.color = '#94a3b8';

    // 1. Revenue Overview Area/Line Chart
    const revenueCtx = document.getElementById('revenueChart');
    let revenueChartInstance = null;

    const revenueDatasets = {
        '7D': {
            labels: ['Mon', 'Tue', 'Wed', 'Thu', 'Fri', 'Sat', 'Sun'],
            revenue: [18400, 24500, 21900, 32400, 28100, 39600, 42800],
            orders: [12, 18, 15, 24, 20, 28, 31]
        },
        '30D': {
            labels: ['Week 1', 'Week 2', 'Week 3', 'Week 4'],
            revenue: [112000, 168000, 145000, 198000],
            orders: [85, 124, 110, 142]
        },
        '90D': {
            labels: ['Month 1', 'Month 2', 'Month 3'],
            revenue: [380000, 490000, 560000],
            orders: [280, 350, 410]
        },
        '1Y': {
            labels: ['Jan', 'Feb', 'Mar', 'Apr', 'May', 'Jun', 'Jul', 'Aug', 'Sep', 'Oct', 'Nov', 'Dec'],
            revenue: [120000, 145000, 180000, 195000, 210000, 230000, 220000, 245000, 260000, 285000, 310000, 340000],
            orders: [95, 110, 130, 145, 155, 170, 160, 180, 190, 205, 225, 250]
        }
    };

    if (revenueCtx) {
        const ctx = revenueCtx.getContext('2d');

        // Create subtle gradient for Revenue
        const revenueGradient = ctx.createLinearGradient(0, 0, 0, 300);
        revenueGradient.addColorStop(0, 'rgba(37, 99, 235, 0.22)');
        revenueGradient.addColorStop(1, 'rgba(37, 99, 235, 0.00)');

        // Create subtle gradient for Orders
        const ordersGradient = ctx.createLinearGradient(0, 0, 0, 300);
        ordersGradient.addColorStop(0, 'rgba(6, 182, 212, 0.20)');
        ordersGradient.addColorStop(1, 'rgba(6, 182, 212, 0.00)');

        revenueChartInstance = new Chart(ctx, {
            type: 'line',
            data: {
                labels: revenueDatasets['30D'].labels,
                datasets: [
                    {
                        label: 'Revenue (₹)',
                        data: revenueDatasets['30D'].revenue,
                        borderColor: '#2563eb',
                        borderWidth: 2.5,
                        backgroundColor: revenueGradient,
                        fill: true,
                        tension: 0.38,
                        pointBackgroundColor: '#ffffff',
                        pointBorderColor: '#2563eb',
                        pointBorderWidth: 2,
                        pointRadius: 4,
                        pointHoverRadius: 6,
                        yAxisID: 'y'
                    },
                    {
                        label: 'Orders',
                        data: revenueDatasets['30D'].orders,
                        borderColor: '#06b6d4',
                        borderWidth: 2,
                        backgroundColor: ordersGradient,
                        fill: true,
                        tension: 0.38,
                        pointBackgroundColor: '#ffffff',
                        pointBorderColor: '#06b6d4',
                        pointBorderWidth: 2,
                        pointRadius: 3,
                        pointHoverRadius: 5,
                        yAxisID: 'y1'
                    }
                ]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                interaction: {
                    mode: 'index',
                    intersect: false,
                },
                plugins: {
                    legend: {
                        display: true,
                        position: 'top',
                        align: 'end',
                        labels: {
                            boxWidth: 10,
                            boxHeight: 10,
                            usePointStyle: true,
                            pointStyle: 'circle',
                            padding: 16,
                            font: {
                                size: 12,
                                weight: '500'
                            }
                        }
                    },
                    tooltip: {
                        backgroundColor: '#0f172a',
                        titleColor: '#ffffff',
                        bodyColor: '#e2e8f0',
                        borderColor: 'rgba(255, 255, 255, 0.1)',
                        borderWidth: 1,
                        padding: 12,
                        cornerRadius: 8,
                        boxPadding: 6,
                        usePointStyle: true,
                        callbacks: {
                            label: function(context) {
                                let label = context.dataset.label || '';
                                if (label) {
                                    label += ': ';
                                }
                                if (context.parsed.y !== null) {
                                    if (context.datasetIndex === 0) {
                                        label += '₹' + context.parsed.y.toLocaleString('en-IN');
                                    } else {
                                        label += context.parsed.y + ' orders';
                                    }
                                }
                                return label;
                            }
                        }
                    }
                },
                scales: {
                    x: {
                        grid: {
                            display: false,
                            drawBorder: false
                        },
                        ticks: {
                            font: { size: 11 },
                            color: '#64748b'
                        }
                    },
                    y: {
                        type: 'linear',
                        display: true,
                        position: 'left',
                        grid: {
                            color: 'rgba(226, 232, 240, 0.6)',
                            drawBorder: false
                        },
                        ticks: {
                            font: { size: 11 },
                            color: '#64748b',
                            callback: function(value) {
                                if (value >= 100000) {
                                    return '₹' + (value / 100000).toFixed(1) + 'L';
                                } else if (value >= 1000) {
                                    return '₹' + (value / 1000).toFixed(0) + 'k';
                                }
                                return '₹' + value;
                            }
                        }
                    },
                    y1: {
                        type: 'linear',
                        display: true,
                        position: 'right',
                        grid: {
                            drawOnChartArea: false,
                            drawBorder: false
                        },
                        ticks: {
                            font: { size: 11 },
                            color: '#94a3b8',
                            callback: function(value) {
                                return value;
                            }
                        }
                    }
                }
            }
        });

        // Timeframe filter clicks
        const filterBtns = document.querySelectorAll('.chart-filter-btn');
        filterBtns.forEach(btn => {
            btn.addEventListener('click', (e) => {
                filterBtns.forEach(b => b.classList.remove('active'));
                btn.classList.add('active');

                const range = btn.getAttribute('data-range') || '30D';
                const dataset = revenueDatasets[range];
                if (dataset && revenueChartInstance) {
                    revenueChartInstance.data.labels = dataset.labels;
                    revenueChartInstance.data.datasets[0].data = dataset.revenue;
                    revenueChartInstance.data.datasets[1].data = dataset.orders;
                    revenueChartInstance.update();
                }
            });
        });
    }

    // 2. Project Status Donut Chart
    const statusCtx = document.getElementById('projectStatusChart');
    if (statusCtx) {
        new Chart(statusCtx.getContext('2d'), {
            type: 'doughnut',
            data: {
                labels: ['Approved', 'Pending', 'Rejected', 'Draft'],
                datasets: [{
                    data: [68, 18, 9, 5],
                    backgroundColor: [
                        '#10b981', // emerald-500
                        '#f59e0b', // amber-500
                        '#ef4444', // red-500
                        '#94a3b8'  // slate-400
                    ],
                    borderWidth: 2,
                    borderColor: '#ffffff',
                    hoverOffset: 4
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                cutout: '72%',
                plugins: {
                    legend: {
                        display: false // We use our own customized HTML legend
                    },
                    tooltip: {
                        backgroundColor: '#0f172a',
                        titleColor: '#ffffff',
                        bodyColor: '#e2e8f0',
                        padding: 10,
                        cornerRadius: 8,
                        callbacks: {
                            label: function(context) {
                                return ` ${context.label}: ${context.raw}%`;
                            }
                        }
                    }
                }
            }
        });
    }
}
