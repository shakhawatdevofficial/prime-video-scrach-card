@extends('layouts.reseller')

@section('title', 'My Orders')
@section('page_title', 'My Orders')

@push('styles')
<style>
    .data-table { width: 100%; border-collapse: collapse; text-align: left; }
    .data-table th { font-size: 11px; font-weight: 700; text-transform: uppercase; color: var(--color-muted); padding: 12px 14px; border-bottom: 1px solid var(--color-hairline); }
    .data-table td { padding: 13px 14px; font-size: 13px; border-bottom: 1px solid var(--color-hairline); }
    .data-table tbody tr:last-child td { border-bottom: none; }
    .badge { display: inline-flex; padding: 3px 9px; border-radius: 999px; font-size: 11px; font-weight: 700; text-transform: capitalize; }
    .badge-processing { background-color: rgba(139, 92, 246, 0.16); color: #c4b5fd; }
    .badge-delivered { background-color: rgba(0, 178, 75, 0.16); color: #4ade80; }
    .badge-cancelled { background-color: rgba(239, 68, 68, 0.16); color: #fca5a5; }
</style>
@endpush

@section('content')
    <div class="panel-card">
        <div style="overflow-x: auto;">
            <table class="data-table">
                <thead>
                    <tr>
                        <th>Order ID</th>
                        <th>Customer</th>
                        <th>Phone</th>
                        <th>Coupon Code</th>
                        <th>Status</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($orders as $order)
                        <tr>
                            <td style="font-weight: 700;">ORD-{{ str_pad($order->id, 4, '0', STR_PAD_LEFT) }}</td>
                            <td>
                                <div style="font-weight: 600;">{{ $order->name }}</div>
                                <div style="font-size: 12px; color: var(--color-muted);">{{ $order->email }}</div>
                            </td>
                            <td style="color: var(--color-muted);">{{ $order->phone }}</td>
                            <td style="font-family: monospace; color: var(--color-primary); font-weight: 700;">{{ $order->coupon_code }}</td>
                            <td><span class="badge badge-{{ $order->status ?? 'processing' }}">{{ $order->status ?? 'processing' }}</span></td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" style="text-align: center; color: var(--color-muted); padding: 24px;">No orders found.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
@endsection
