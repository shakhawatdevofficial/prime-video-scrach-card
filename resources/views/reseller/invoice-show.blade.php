@extends('layouts.reseller')

@section('title', $invoice->invoice_number)
@section('page_title', 'Invoice ' . $invoice->invoice_number)

@push('styles')
<style>
    .print-actions { display: flex; justify-content: space-between; margin-bottom: 18px; gap: 10px; }
    .btn-secondary { height: 38px; padding: 0 14px; border: 1px solid var(--color-hairline); border-radius: 10px; background-color: var(--color-surface); color: var(--color-ink); font-size: 13px; font-weight: 600; text-decoration: none; display: inline-flex; align-items: center; cursor: pointer; }
    .btn-primary { height: 38px; padding: 0 16px; border: none; border-radius: 10px; background-color: var(--color-primary); color: #fff; font-size: 13px; font-weight: 700; cursor: pointer; }
    .inv-grid { display: grid; grid-template-columns: repeat(auto-fit, minmax(220px, 1fr)); gap: 16px; margin: 18px 0; padding: 16px; border-radius: 12px; background-color: var(--color-surface); border: 1px solid var(--color-hairline); }
    .inv-label { font-size: 11px; color: var(--color-muted); text-transform: uppercase; font-weight: 700; margin-bottom: 4px; }
    .inv-val { font-size: 14px; font-weight: 700; color: var(--color-ink); }
    .inv-table { width: 100%; border-collapse: collapse; text-align: left; margin-top: 12px; }
    .inv-table th { font-size: 11px; font-weight: 700; text-transform: uppercase; color: var(--color-muted); padding: 10px 12px; border-bottom: 1px solid var(--color-hairline); }
    .inv-table td { padding: 10px 12px; font-size: 13px; border-bottom: 1px solid var(--color-hairline); }
    .inv-table tbody tr:last-child td { border-bottom: none; }
    @media print {
        .sidebar, .top-nav, .print-actions { display: none !important; }
        body, .panel-card { background: #fff !important; color: #000 !important; border: none !important; }
        .inv-grid { background: #f9fafb !important; color: #000 !important; border-color: #d1d5db !important; }
        .inv-val, .inv-label, .inv-table th, .inv-table td { color: #000 !important; border-color: #d1d5db !important; }
        .content-body, .panel-card { padding: 0 !important; }
        .inv-table th, .inv-table td { padding: 3px 6px !important; font-size: 11px !important; line-height: 1.2 !important; }
    }
</style>
@endpush

@section('content')
    <div class="print-actions">
        <a href="{{ route('reseller.invoices') }}" class="btn-secondary">&larr; Back to My Invoices</a>
        <button type="button" class="btn-primary" onclick="window.print()">Print / Save PDF</button>
    </div>

    <div class="panel-card">
        @php
            $invLogo = \App\Models\Setting::getValue('invoice_logo') ?: \App\Models\Setting::getValue('site_logo');
            $siteUrl = \App\Models\Setting::getValue('site_url', config('app.url'));
            $qrUrl = 'https://api.qrserver.com/v1/create-qr-code/?size=84x84&data=' . urlencode(url()->current());
        @endphp
        <div style="display: flex; justify-content: space-between; align-items: flex-start; flex-wrap: wrap; gap: 12px;">
            <div>
                @if ($invLogo)
                    <img src="{{ asset($invLogo) }}" alt="Logo" style="max-height: 48px; width: auto; margin-bottom: 6px; display: block;">
                @endif
                <p style="font-size: 12px; color: var(--color-muted);">{{ $siteUrl }}</p>
            </div>
            <div style="display: flex; flex-direction: column; align-items: center; gap: 6px;">
                <img src="{{ $qrUrl }}" alt="Invoice QR Code" width="76" height="76" style="border-radius: 8px; background: #fff; padding: 4px;">
                <div style="font-size: 13px; font-weight: 800; color: {{ $invoice->status === 'paid' ? '#4ade80' : '#fbbf24' }};">
                    {{ strtoupper($invoice->status) }}
                </div>
            </div>
        </div>

        <div class="inv-grid">
            <div>
                <div class="inv-label">Invoice Number</div>
                <div class="inv-val" style="font-size: 18px;">{{ $invoice->invoice_number }}</div>
                <div style="font-size: 12px; color: var(--color-muted); margin-top: 2px;">Issued: {{ $invoice->created_at?->format('Y-m-d') }}</div>
            </div>
            <div>
                <div class="inv-label">Reseller</div>
                <div class="inv-val">{{ $invoice->reseller?->name }}</div>
                <div style="font-size: 12px; color: var(--color-muted);">{{ $invoice->reseller?->email }}</div>
                <div style="font-size: 12px; color: var(--color-muted);">Phone: {{ $invoice->reseller?->phone ?: '—' }}</div>
            </div>
            <div>
                <div class="inv-label">Coupon Quantity</div>
                <div class="inv-val">{{ $invoice->coupon_quantity }} Cards</div>
            </div>
            <div>
                <div class="inv-label">Total Amount</div>
                <div class="inv-val">{{ number_format($invoice->total_amount, 2) }}</div>
                <div style="font-size: 12px; color: #4ade80; margin-top: 2px;">Paid: {{ number_format($invoice->paid_amount, 2) }}</div>
            </div>
            <div>
                <div class="inv-label">Due Amount</div>
                <div class="inv-val" style="color: {{ $invoice->dueAmount() > 0 ? '#fbbf24' : '#4ade80' }};">{{ number_format($invoice->dueAmount(), 2) }}</div>
            </div>
            <div>
                <div class="inv-label">{{ $invoice->status === 'paid' ? 'Paid At' : 'Due Date' }}</div>
                <div class="inv-val">
                    {{ $invoice->status === 'paid' ? ($invoice->paid_at?->format('Y-m-d') ?? '—') : ($invoice->due_date?->format('Y-m-d') ?? '—') }}
                </div>
            </div>
        </div>

        <h3 style="font-size: 14px; font-weight: 800; margin-top: 20px;">Assigned Coupon Codes ({{ $invoice->coupons->count() }})</h3>
        <div style="overflow-x: auto;">
            <table class="inv-table">
                <thead>
                    <tr>
                        <th>#</th>
                        <th>Coupon Code</th>
                        <th>Status</th>
                        <th>Expiry Date</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($invoice->coupons as $index => $c)
                        <tr>
                            <td style="color: var(--color-muted);">{{ $index + 1 }}</td>
                            <td style="font-family: monospace; font-weight: 700;">{{ $c->code }}</td>
                            <td style="text-transform: capitalize;">{{ $c->status }}</td>
                            <td style="color: var(--color-muted);">{{ $c->expires_at?->format('Y-m-d') ?? '—' }}</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
@endsection
