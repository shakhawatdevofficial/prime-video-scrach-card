@extends('layouts.admin')

@section('title', 'Dashboard')
@section('page_title', 'Dashboard Overview')

@push('styles')
<style>
    .stats-grid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(210px, 1fr));
        gap: 16px;
        margin-bottom: 20px;
    }

    .stat-card {
        background-color: var(--color-surface-card);
        border: 1px solid var(--color-hairline);
        border-radius: 16px;
        padding: 20px;
    }

    .stat-label {
        font-size: 12px;
        font-weight: 600;
        color: var(--color-muted);
        margin-bottom: 8px;
    }

    .stat-value {
        font-size: 28px;
        font-weight: 800;
        color: var(--color-ink);
        line-height: 1.1;
    }

    .stat-sub {
        margin-top: 6px;
        font-size: 12px;
        color: var(--color-muted);
    }

    .charts-grid {
        display: grid;
        grid-template-columns: 2fr 1fr;
        gap: 18px;
        margin-bottom: 20px;
    }

    .tables-grid {
        display: grid;
        grid-template-columns: 1.4fr 1fr;
        gap: 18px;
    }

    .card-head {
        display: flex;
        align-items: center;
        justify-content: space-between;
        margin-bottom: 16px;
    }

    .card-title {
        font-size: 15px;
        font-weight: 800;
        color: var(--color-ink);
    }

    .card-link {
        font-size: 12px;
        font-weight: 600;
        color: var(--color-secondary);
        text-decoration: none;
    }

    .card-link:hover {
        text-decoration: underline;
    }

    .mini-table {
        width: 100%;
        border-collapse: collapse;
        text-align: left;
    }

    .mini-table th {
        font-size: 11px;
        font-weight: 700;
        text-transform: uppercase;
        letter-spacing: 0.05em;
        color: var(--color-muted);
        padding: 10px 8px;
        border-bottom: 1px solid var(--color-hairline);
    }

    .mini-table td {
        padding: 11px 8px;
        font-size: 13px;
        color: var(--color-ink);
        border-bottom: 1px solid var(--color-hairline);
    }

    .mini-table tbody tr:last-child td {
        border-bottom: none;
    }

    .badge {
        display: inline-flex;
        align-items: center;
        padding: 2px 8px;
        border-radius: 999px;
        font-size: 11px;
        font-weight: 700;
        text-transform: capitalize;
    }

    .badge-processing { background-color: rgba(0, 117, 255, 0.16); color: #60a5fa; }
    .badge-delivered { background-color: rgba(0, 178, 75, 0.16); color: #4ade80; }
    .badge-cancelled { background-color: rgba(239, 68, 68, 0.16); color: #fca5a5; }

    .quick-actions {
        display: flex;
        flex-wrap: wrap;
        gap: 10px;
        margin-bottom: 20px;
    }

    .quick-btn {
        height: 32px;
        padding: 0 11px;
        border-radius: 8px;
        background-color: var(--color-surface);
        border: 1px solid var(--color-hairline);
        color: var(--color-ink);
        font-size: 12px;
        font-weight: 600;
        text-decoration: none;
        display: inline-flex;
        align-items: center;
        gap: 6px;
        transition: background-color 0.15s ease;
    }

    .quick-btn:hover {
        background-color: #383b42;
    }

    .quick-btn.primary {
        background-color: var(--color-primary);
        border-color: var(--color-primary);
        color: var(--color-on-primary);
    }

    @media (max-width: 960px) {
        .charts-grid,
        .tables-grid {
            grid-template-columns: 1fr;
        }
    }
</style>
@endpush

@section('content')
    <!-- Quick Actions -->
    <div class="quick-actions">
        <a href="{{ route('admin.coupons.index') }}" class="quick-btn primary">+ Manage Coupons</a>
        <a href="{{ route('admin.orders.index') }}" class="quick-btn">Manage Orders</a>
        <a href="{{ route('admin.users.index') }}" class="quick-btn">Manage Resellers</a>
        <a href="{{ route('admin.statistics') }}" class="quick-btn">View Statistics</a>
    </div>

    <!-- KPI Cards -->
    <div class="stats-grid">
        <div class="stat-card">
            <div class="stat-label">Total Coupons</div>
            <div class="stat-value">{{ $totalCoupons }}</div>
            <div class="stat-sub">{{ $activeCoupons }} active &middot; {{ $usedCoupons }} used</div>
        </div>
        <div class="stat-card">
            <div class="stat-label">Total Orders</div>
            <div class="stat-value" style="color: var(--color-secondary);">{{ $totalOrders }}</div>
            <div class="stat-sub">{{ $processingOrders }} processing &middot; {{ $deliveredOrders }} delivered</div>
        </div>
        <div class="stat-card">
            <div class="stat-label">Delivered Orders</div>
            <div class="stat-value" style="color: var(--color-primary);">{{ $deliveredOrders }}</div>
            <div class="stat-sub">{{ $cancelledOrders }} cancelled</div>
        </div>
        <div class="stat-card">
            <div class="stat-label">Active Resellers</div>
            <div class="stat-value">{{ $activeResellers }}</div>
            <div class="stat-sub">of {{ $totalResellers }} total resellers</div>
        </div>
    </div>

    <!-- Charts -->
    <div class="charts-grid">
        <div class="panel-card">
            <div class="card-head">
                <h2 class="card-title">Orders Trend (Last 7 Days)</h2>
            </div>
            <div style="height: 240px;">
                <canvas id="ordersTrendChart"></canvas>
            </div>
        </div>

        <div class="panel-card">
            <div class="card-head">
                <h2 class="card-title">Coupon Status Breakdown</h2>
            </div>
            <div style="height: 240px; display: flex; align-items: center; justify-content: center;">
                <canvas id="couponStatusChart"></canvas>
            </div>
        </div>
    </div>

    <!-- Recent Orders & Top Resellers -->
    <div class="tables-grid">
        <div class="panel-card">
            <div class="card-head">
                <h2 class="card-title">Recent Orders</h2>
                <a href="{{ route('admin.orders.index') }}" class="card-link">View All &rarr;</a>
            </div>
            <table class="mini-table">
                <thead>
                    <tr>
                        <th>Order ID</th>
                        <th>Customer</th>
                        <th>Coupon</th>
                        <th>Status</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($recentOrders as $order)
                        <tr>
                            <td style="font-weight: 700;">
                                <a href="{{ route('admin.orders.show', $order) }}" style="color: var(--color-ink); text-decoration: none;">
                                    ORD-{{ str_pad($order->id, 4, '0', STR_PAD_LEFT) }}
                                </a>
                            </td>
                            <td>{{ $order->name }}</td>
                            <td style="font-family: monospace; color: var(--color-primary);">{{ $order->coupon_code }}</td>
                            <td>
                                <span class="badge badge-{{ $order->status ?? 'processing' }}">{{ $order->status ?? 'processing' }}</span>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="4" style="text-align: center; color: var(--color-muted); padding: 20px;">No orders yet.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="panel-card">
            <div class="card-head">
                <h2 class="card-title">Top Resellers</h2>
                <a href="{{ route('admin.statistics') }}" class="card-link">Statistics &rarr;</a>
            </div>
            <table class="mini-table">
                <thead>
                    <tr>
                        <th>Reseller</th>
                        <th>Assigned</th>
                        <th>Used</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($topResellers as $reseller)
                        <tr>
                            <td style="font-weight: 600;">{{ $reseller->name }}</td>
                            <td>{{ $reseller->total_coupons_count }}</td>
                            <td style="color: var(--color-primary); font-weight: 700;">{{ $reseller->used_coupons_count }}</td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="3" style="text-align: center; color: var(--color-muted); padding: 20px;">No resellers yet.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <!-- Overdue Reseller Invoices -->
    <div class="panel-card" style="margin-top: 18px;">
        <div class="card-head">
            <h2 class="card-title" style="color: #f87171;">Overdue Reseller Invoices</h2>
            <a href="{{ route('admin.invoices.index', ['status' => 'overdue']) }}" class="card-link">View All &rarr;</a>
        </div>
        <div style="overflow-x: auto;">
            <table class="mini-table">
                <thead>
                    <tr>
                        <th>Invoice #</th>
                        <th>Reseller</th>
                        <th>Phone</th>
                        <th>Amount</th>
                        <th>Due Date</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($overdueInvoices as $inv)
                        <tr>
                            <td style="font-weight: 700;">
                                <a href="{{ route('admin.invoices.show', $inv) }}" style="color: var(--color-ink); text-decoration: none;">
                                    {{ $inv->invoice_number }}
                                </a>
                            </td>
                            <td style="font-weight: 600;">{{ $inv->reseller?->name ?? '—' }}</td>
                            <td style="color: var(--color-muted);">{{ $inv->reseller?->phone ?: '—' }}</td>
                            <td style="font-weight: 700; color: #fbbf24;">{{ number_format($inv->total_amount, 2) }}</td>
                            <td style="color: #f87171; font-weight: 600;">{{ $inv->due_date?->format('Y-m-d') }}</td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" style="text-align: center; color: var(--color-muted); padding: 20px;">No overdue invoices.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.3/dist/chart.umd.min.js"></script>
    <script>
        (function () {
            const labels = @json($chartLabels);
            const ordersData = @json($chartOrders);

            const trendCtx = document.getElementById('ordersTrendChart');
            if (trendCtx) {
                new Chart(trendCtx, {
                    type: 'line',
                    data: {
                        labels: labels,
                        datasets: [{
                            label: 'Orders',
                            data: ordersData,
                            borderColor: '#00b24b',
                            backgroundColor: 'rgba(0, 178, 75, 0.14)',
                            borderWidth: 2.5,
                            tension: 0.35,
                            fill: true,
                            pointBackgroundColor: '#00b24b',
                            pointRadius: 4,
                        }]
                    },
                    options: {
                        responsive: true,
                        maintainAspectRatio: false,
                        plugins: { legend: { display: false } },
                        scales: {
                            x: { grid: { color: '#2d2f33' }, ticks: { color: '#9aa1b1' } },
                            y: { beginAtZero: true, grid: { color: '#2d2f33' }, ticks: { color: '#9aa1b1', precision: 0 } }
                        }
                    }
                });
            }

            const statusCtx = document.getElementById('couponStatusChart');
            if (statusCtx) {
                new Chart(statusCtx, {
                    type: 'doughnut',
                    data: {
                        labels: ['Active', 'Used', 'Expired', 'Inactive'],
                        datasets: [{
                            data: [{{ $activeCoupons }}, {{ $usedCoupons }}, {{ $expiredCoupons }}, {{ $inactiveCoupons }}],
                            backgroundColor: ['#00b24b', '#0075ff', '#f59e0b', '#ef4444'],
                            borderWidth: 0,
                        }]
                    },
                    options: {
                        responsive: true,
                        maintainAspectRatio: false,
                        cutout: '68%',
                        plugins: {
                            legend: {
                                position: 'bottom',
                                labels: { color: '#9aa1b1', boxWidth: 12, padding: 14 }
                            }
                        }
                    }
                });
            }
        })();
    </script>
@endsection
