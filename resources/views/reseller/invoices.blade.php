@extends('layouts.reseller')

@section('title', 'My Invoices')
@section('page_title', 'My Invoices')

@push('styles')
<style>
    .data-table { width: 100%; border-collapse: collapse; text-align: left; }
    .data-table th { font-size: 11px; font-weight: 700; text-transform: uppercase; color: var(--color-muted); padding: 12px 14px; border-bottom: 1px solid var(--color-hairline); }
    .data-table td { padding: 13px 14px; font-size: 13px; border-bottom: 1px solid var(--color-hairline); }
    .data-table tbody tr:last-child td { border-bottom: none; }
    .badge { display: inline-flex; padding: 3px 9px; border-radius: 999px; font-size: 11px; font-weight: 700; text-transform: capitalize; }
    .badge-paid { background-color: rgba(0, 178, 75, 0.16); color: #4ade80; }
    .badge-unpaid { background-color: rgba(245, 158, 11, 0.16); color: #fbbf24; }
    .badge-overdue { background-color: rgba(239, 68, 68, 0.16); color: #fca5a5; }
    .btn-icon { height: 32px; padding: 0 12px; border-radius: 8px; border: 1px solid var(--color-hairline); background-color: var(--color-surface); color: var(--color-ink); font-size: 12px; font-weight: 600; text-decoration: none; display: inline-flex; align-items: center; }
    .btn-icon:hover { background-color: #383b42; }
</style>
@endpush

@section('content')
    <div class="panel-card">
        <div style="overflow-x: auto;">
            <table class="data-table">
                <thead>
                    <tr>
                        <th>Invoice #</th>
                        <th>Coupons</th>
                        <th>Total Amount</th>
                        <th>Due Date</th>
                        <th>Status</th>
                        <th style="text-align: right;">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($invoices as $invoice)
                        <tr>
                            <td style="font-weight: 700;">{{ $invoice->invoice_number }}</td>
                            <td>{{ $invoice->coupon_quantity }}</td>
                            <td style="font-weight: 700;">{{ number_format($invoice->total_amount, 2) }}</td>
                            <td style="color: {{ $invoice->isOverdue() ? '#f87171' : 'var(--color-muted)' }};">
                                {{ $invoice->due_date?->format('Y-m-d') ?? '—' }}
                            </td>
                            <td>
                                @if ($invoice->isOverdue())
                                    <span class="badge badge-overdue">Overdue</span>
                                @else
                                    <span class="badge badge-{{ $invoice->status }}">{{ $invoice->status }}</span>
                                @endif
                            </td>
                            <td style="text-align: right;">
                                <a href="{{ route('reseller.invoices.show', $invoice) }}" class="btn-icon">Details</a>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" style="text-align: center; color: var(--color-muted); padding: 24px;">No invoices found.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
@endsection
