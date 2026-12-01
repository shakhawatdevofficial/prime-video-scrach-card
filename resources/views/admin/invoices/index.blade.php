@extends('layouts.admin')

@section('title', 'Invoices')
@section('page_title', 'Reseller Invoices')

@push('styles')
<style>
    .stats-grid { display: grid; grid-template-columns: repeat(auto-fit, minmax(210px, 1fr)); gap: 16px; margin-bottom: 20px; }
    .stat-card { background-color: var(--color-surface-card); border: 1px solid var(--color-hairline); border-radius: 16px; padding: 20px; }
    .stat-label { font-size: 12px; font-weight: 600; color: var(--color-muted); margin-bottom: 8px; }
    .stat-value { font-size: 24px; font-weight: 800; color: var(--color-ink); }
    .toolbar { display: flex; flex-wrap: wrap; gap: 10px; margin-bottom: 18px; }
    .search-input { height: 40px; padding: 0 14px; border-radius: 10px; background-color: var(--color-surface); border: 1px solid var(--color-hairline); color: var(--color-ink); font-size: 13px; outline: none; min-width: 220px; }
    .btn-secondary { height: 34px; padding: 0 12px; border: 1px solid var(--color-hairline); border-radius: 8px; background-color: var(--color-surface); color: var(--color-ink); font-size: 12px; font-weight: 600; cursor: pointer; text-decoration: none; display: inline-flex; align-items: center; }
    .btn-primary-sm { height: 32px; padding: 0 12px; border: none; border-radius: 8px; background-color: var(--color-primary); color: #fff; font-size: 12px; font-weight: 700; cursor: pointer; }
    .btn-icon { height: 32px; padding: 0 10px; border-radius: 8px; border: 1px solid var(--color-hairline); background-color: var(--color-surface); color: var(--color-ink); font-size: 12px; font-weight: 600; text-decoration: none; display: inline-flex; align-items: center; }
    .data-table { width: 100%; border-collapse: collapse; text-align: left; }
    .data-table th { font-size: 11px; font-weight: 700; text-transform: uppercase; color: var(--color-muted); padding: 12px 14px; border-bottom: 1px solid var(--color-hairline); }
    .data-table td { padding: 13px 14px; font-size: 13px; border-bottom: 1px solid var(--color-hairline); vertical-align: middle; }
    .data-table tbody tr:last-child td { border-bottom: none; }
    .badge { display: inline-flex; padding: 3px 9px; border-radius: 999px; font-size: 11px; font-weight: 700; text-transform: capitalize; }
    .badge-paid { background-color: rgba(0, 178, 75, 0.16); color: #4ade80; }
    .badge-unpaid { background-color: rgba(245, 158, 11, 0.16); color: #fbbf24; }
    .badge-overdue { background-color: rgba(239, 68, 68, 0.16); color: #fca5a5; }
    .modal-backdrop { position: fixed; inset: 0; background: rgba(0, 0, 0, 0.72); backdrop-filter: blur(4px); display: none; align-items: center; justify-content: center; padding: 20px; z-index: 100; }
    .modal-backdrop.open { display: flex; }
    .modal-card { width: 100%; max-width: 420px; background-color: var(--color-surface-card); border: 1px solid var(--color-hairline); border-radius: 16px; padding: 24px; box-shadow: 0 24px 64px rgba(0, 0, 0, 0.7); }
    .modal-header { display: flex; align-items: center; justify-content: space-between; margin-bottom: 14px; }
    .modal-title { font-size: 17px; font-weight: 800; color: #4ade80; }
    .modal-close { background: transparent; border: none; color: var(--color-muted); font-size: 20px; cursor: pointer; }
    .modal-footer { display: flex; justify-content: flex-end; gap: 10px; margin-top: 20px; }
    .btn-primary { height: 38px; padding: 0 16px; border: none; border-radius: 10px; background-color: var(--color-primary); color: #fff; font-size: 13px; font-weight: 700; cursor: pointer; }
</style>
@endpush

@section('content')
    @if (session('status'))
        <div class="alert-success">{{ session('status') }}</div>
    @endif

    <div class="stats-grid">
        <div class="stat-card">
            <div class="stat-label">Total Unpaid (Receivable)</div>
            <div class="stat-value" style="color: #fbbf24;">{{ number_format($totalUnpaidAmount, 2) }}</div>
        </div>
        <div class="stat-card">
            <div class="stat-label">Overdue Invoices</div>
            <div class="stat-value" style="color: #f87171;">{{ $overdueCount }}</div>
        </div>
        <div class="stat-card">
            <div class="stat-label">Total Paid</div>
            <div class="stat-value" style="color: var(--color-primary);">{{ number_format($totalPaidAmount, 2) }}</div>
        </div>
    </div>

    <div class="panel-card">
        <form action="{{ route('admin.invoices.index') }}" method="GET" class="toolbar">
            <input type="text" name="search" value="{{ $search }}" class="search-input" placeholder="Search invoice # or reseller...">
            <select name="status" class="search-input" style="min-width: 150px;" onchange="this.form.submit()">
                <option value="">All Invoices</option>
                <option value="unpaid" {{ $status === 'unpaid' ? 'selected' : '' }}>Unpaid</option>
                <option value="overdue" {{ $status === 'overdue' ? 'selected' : '' }}>Overdue</option>
                <option value="paid" {{ $status === 'paid' ? 'selected' : '' }}>Paid</option>
            </select>
            <button type="submit" class="btn-secondary">Search</button>
            @if ($search !== '' || $status !== '')
                <a href="{{ route('admin.invoices.index') }}" class="btn-secondary">Reset</a>
            @endif
        </form>

        <div style="overflow-x: auto;">
            <table class="data-table">
                <thead>
                    <tr>
                        <th>Invoice #</th>
                        <th>Reseller</th>
                        <th>Coupons</th>
                        <th>Total</th>
                        <th>Paid / Due</th>
                        <th>Due Date</th>
                        <th>Status</th>
                        <th style="text-align: right;">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($invoices as $invoice)
                        <tr>
                            <td style="font-weight: 700;">{{ $invoice->invoice_number }}</td>
                            <td>{{ $invoice->reseller?->name ?? '—' }}</td>
                            <td>{{ $invoice->coupon_quantity }}</td>
                            <td style="font-weight: 700;">{{ number_format($invoice->total_amount, 2) }}</td>
                            <td>
                                <div style="font-size: 12px; color: #4ade80; font-weight: 600;">Paid: {{ number_format($invoice->paid_amount, 2) }}</div>
                                <div style="font-size: 12px; color: #fbbf24; font-weight: 600;">Due: {{ number_format($invoice->dueAmount(), 2) }}</div>
                            </td>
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
                                <div style="display: inline-flex; gap: 8px; align-items: center;">
                                    @if ($invoice->status === 'unpaid')
                                        <button
                                            type="button"
                                            class="btn-primary-sm mark-paid-btn"
                                            data-action="{{ route('admin.invoices.paid', $invoice) }}"
                                            data-number="{{ $invoice->invoice_number }}"
                                            data-due="{{ $invoice->dueAmount() }}"
                                            data-duedate="{{ $invoice->due_date?->format('Y-m-d') ?? '' }}"
                                        >
                                            Pay
                                        </button>
                                    @endif
                                    <a href="{{ route('admin.invoices.show', $invoice) }}" class="btn-icon">View / Print</a>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" style="text-align: center; color: var(--color-muted); padding: 24px;">No invoices found.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <!-- Record Payment Modal -->
    <div class="modal-backdrop" id="markPaidModal">
        <div class="modal-card">
            <div class="modal-header">
                <h3 class="modal-title">Record Payment — <span id="paidInvoiceNumber"></span></h3>
                <button type="button" class="modal-close" id="closeMarkPaidModal">&times;</button>
            </div>
            <p style="font-size: 13px; color: var(--color-muted); line-height: 1.5; margin-bottom: 14px;">
                Remaining Due: <strong id="paidInvoiceAmount" style="color: #fbbf24;"></strong>
            </p>
            <form id="markPaidForm" action="#" method="POST">
                @csrf
                @method('PATCH')

                <div style="margin-bottom: 12px;">
                    <label for="pay_amount" style="display: block; font-size: 12px; font-weight: 600; margin-bottom: 6px;">Pay Amount (BDT)</label>
                    <input type="number" id="pay_amount" name="pay_amount" min="0.01" step="0.01" required class="search-input" style="width: 100%;">
                </div>

                <div style="margin-bottom: 14px;">
                    <label for="pay_due_date" style="display: block; font-size: 12px; font-weight: 600; margin-bottom: 6px;">Next Due Date (if partial payment)</label>
                    <input type="date" id="pay_due_date" name="due_date" class="search-input" style="width: 100%;">
                </div>

                <div class="modal-footer">
                    <button type="button" class="btn-secondary" id="cancelMarkPaidModal" style="height: 38px;">Cancel</button>
                    <button type="submit" class="btn-primary">Confirm Payment</button>
                </div>
            </form>
        </div>
    </div>

    <script>
        (function () {
            const modal = document.getElementById('markPaidModal');
            const form = document.getElementById('markPaidForm');
            const numEl = document.getElementById('paidInvoiceNumber');
            const amtEl = document.getElementById('paidInvoiceAmount');
            const payInput = document.getElementById('pay_amount');
            const dueDateInput = document.getElementById('pay_due_date');

            document.querySelectorAll('.mark-paid-btn').forEach(function (btn) {
                btn.addEventListener('click', function () {
                    const due = parseFloat(this.dataset.due || '0');
                    form.action = this.dataset.action;
                    numEl.textContent = this.dataset.number;
                    amtEl.textContent = due.toFixed(2);
                    payInput.max = due;
                    payInput.value = due.toFixed(2);
                    dueDateInput.value = this.dataset.duedate || '';
                    modal.classList.add('open');
                });
            });

            ['closeMarkPaidModal', 'cancelMarkPaidModal'].forEach(function (id) {
                const el = document.getElementById(id);
                if (el) el.addEventListener('click', () => modal.classList.remove('open'));
            });
        })();
    </script>
@endsection
