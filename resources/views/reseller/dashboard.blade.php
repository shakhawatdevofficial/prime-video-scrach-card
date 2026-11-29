@extends('layouts.reseller')

@section('title', 'Dashboard')
@section('page_title', 'Reseller Dashboard')

@push('styles')
<style>
    .stats-grid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
        gap: 16px;
        margin-bottom: 22px;
    }

    .stat-card {
        background-color: var(--color-surface-card);
        border: 1px solid var(--color-hairline);
        border-radius: 16px;
        padding: 20px;
    }

    .stat-label { font-size: 12px; font-weight: 600; color: var(--color-muted); margin-bottom: 8px; }
    .stat-value { font-size: 26px; font-weight: 800; color: var(--color-ink); }

    .charts-grid {
        display: grid;
        grid-template-columns: 2fr 1fr;
        gap: 18px;
        margin-bottom: 22px;
    }

    @media (max-width: 960px) {
        .charts-grid {
            grid-template-columns: 1fr;
        }
    }

    .mini-table { width: 100%; border-collapse: collapse; text-align: left; margin-top: 14px; }
    .mini-table th { font-size: 11px; font-weight: 700; text-transform: uppercase; color: var(--color-muted); padding: 10px 8px; border-bottom: 1px solid var(--color-hairline); }
    .mini-table td { padding: 11px 8px; font-size: 13px; border-bottom: 1px solid var(--color-hairline); }
    .mini-table tbody tr:last-child td { border-bottom: none; }

    .badge { display: inline-flex; padding: 2px 8px; border-radius: 999px; font-size: 11px; font-weight: 700; text-transform: capitalize; }
    .badge-processing { background-color: rgba(139, 92, 246, 0.16); color: #c4b5fd; }
    .badge-delivered { background-color: rgba(0, 178, 75, 0.16); color: #4ade80; }
    .badge-cancelled { background-color: rgba(239, 68, 68, 0.16); color: #fca5a5; }
</style>
@endpush

@section('content')
    <div class="stats-grid">
        <div class="stat-card">
            <div class="stat-label">Assigned Coupons</div>
            <div class="stat-value">{{ $totalCoupons }}</div>
        </div>
        <div class="stat-card">
            <div class="stat-label">Active Coupons</div>
            <div class="stat-value" style="color: var(--color-primary);">{{ $activeCoupons }}</div>
        </div>
        <div class="stat-card">
            <div class="stat-label">Used Coupons</div>
            <div class="stat-value" style="color: #4ade80;">{{ $usedCoupons }}</div>
        </div>
        <div class="stat-card">
            <div class="stat-label">Expired Coupons</div>
            <div class="stat-value" style="color: #fbbf24;">{{ $expiredCoupons }}</div>
        </div>
        <div class="stat-card">
            <div class="stat-label">Unpaid Balance</div>
            <div class="stat-value" style="color: #f87171;">{{ number_format($unpaidAmount, 2) }}</div>
            <div style="font-size: 11px; color: var(--color-muted); margin-top: 4px;">
                {{ $nextDueDate ? 'Due by ' . \Carbon\Carbon::parse($nextDueDate)->format('Y-m-d') : 'No pending dues' }}
            </div>
        </div>
    </div>

    <!-- Charts -->
    <div class="charts-grid">
        <div class="panel-card">
            <h2 style="font-size: 15px; font-weight: 800; margin-bottom: 16px;">My Orders Trend (Last 7 Days)</h2>
            <div style="height: 230px;">
                <canvas id="resellerOrdersChart"></canvas>
            </div>
        </div>

        <div class="panel-card">
            <h2 style="font-size: 15px; font-weight: 800; margin-bottom: 16px;">Coupon Status</h2>
            <div style="height: 230px; display: flex; align-items: center; justify-content: center;">
                <canvas id="resellerCouponChart"></canvas>
            </div>
        </div>
    </div>

    <div class="panel-card">
        <div style="display: flex; justify-content: space-between; align-items: center;">
            <h2 style="font-size: 16px; font-weight: 800;">Recent Orders</h2>
            <a href="{{ route('reseller.orders') }}" style="font-size: 12px; font-weight: 600; color: var(--color-primary); text-decoration: none;">View All &rarr;</a>
        </div>

        <table class="mini-table">
            <thead>
                <tr>
                    <th>Order ID</th>
                    <th>Customer</th>
                    <th>Coupon Code</th>
                    <th>Status</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($recentOrders as $order)
                    <tr>
                        <td style="font-weight: 700;">ORD-{{ str_pad($order->id, 4, '0', STR_PAD_LEFT) }}</td>
                        <td>{{ $order->name }}</td>
                        <td style="font-family: monospace; color: var(--color-primary);">{{ $order->coupon_code }}</td>
                        <td><span class="badge badge-{{ $order->status ?? 'processing' }}">{{ $order->status ?? 'processing' }}</span></td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="4" style="text-align: center; color: var(--color-muted); padding: 20px;">No orders yet.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.3/dist/chart.umd.min.js"></script>
    <script>
        (function () {
            const labels = @json($chartLabels);
            const ordersData = @json($chartOrders);

            const trendCtx = document.getElementById('resellerOrdersChart');
            if (trendCtx) {
                new Chart(trendCtx, {
                    type: 'line',
                    data: {
                        labels: labels,
                        datasets: [{
                            label: 'Orders',
                            data: ordersData,
                            borderColor: '#8b5cf6',
                            backgroundColor: 'rgba(139, 92, 246, 0.16)',
                            borderWidth: 2.5,
                            tension: 0.35,
                            fill: true,
                            pointBackgroundColor: '#8b5cf6',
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

            const statusCtx = document.getElementById('resellerCouponChart');
            if (statusCtx) {
                new Chart(statusCtx, {
                    type: 'doughnut',
                    data: {
                        labels: ['Active', 'Used', 'Expired', 'Inactive'],
                        datasets: [{
                            data: [{{ $activeCoupons }}, {{ $usedCoupons }}, {{ $expiredCoupons }}, {{ $inactiveCoupons }}],
                            backgroundColor: ['#8b5cf6', '#00b24b', '#f59e0b', '#ef4444'],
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
