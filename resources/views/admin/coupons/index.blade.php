@extends('layouts.admin')

@section('title', 'Coupons')
@section('page_title', 'Coupons Management')

@push('styles')
<style>
    .toolbar {
        display: flex;
        flex-wrap: wrap;
        align-items: center;
        justify-content: space-between;
        gap: 10px;
        margin-bottom: 14px;
    }

    .bulk-bar {
        display: none;
        flex-wrap: wrap;
        align-items: center;
        justify-content: space-between;
        gap: 10px;
        padding: 10px 14px;
        margin-bottom: 14px;
        border-radius: 10px;
        background-color: rgba(46, 48, 53, 0.65);
        border: 1px solid var(--color-hairline);
    }

    .search-form {
        display: flex;
        flex-wrap: wrap;
        align-items: center;
        gap: 10px;
        flex: 1;
        min-width: 240px;
    }

    .search-input-wrap {
        position: relative;
        flex: 1;
        min-width: 200px;
        max-width: 320px;
    }

    .search-input {
        width: 100%;
        height: 40px;
        padding: 0 14px 0 38px;
        border-radius: 10px;
        background-color: var(--color-surface);
        border: 1px solid var(--color-hairline);
        color: var(--color-ink);
        font-family: 'Inter', sans-serif;
        font-size: 13px;
        font-weight: 500;
        outline: none;
    }

    .search-input:focus {
        border-color: var(--color-primary);
    }

    .search-icon {
        position: absolute;
        left: 12px;
        top: 50%;
        transform: translateY(-50%);
        color: var(--color-muted);
        pointer-events: none;
    }

    .filter-select {
        height: 40px;
        padding: 0 12px;
        border-radius: 10px;
        background-color: var(--color-surface);
        border: 1px solid var(--color-hairline);
        color: var(--color-ink);
        font-family: 'Inter', sans-serif;
        font-size: 13px;
        font-weight: 600;
        outline: none;
        cursor: pointer;
    }

    .btn-primary {
        height: 34px;
        padding: 0 12px;
        border: none;
        border-radius: 8px;
        background-color: var(--color-primary);
        color: var(--color-on-primary);
        font-family: 'Inter', sans-serif;
        font-size: 12px;
        font-weight: 700;
        cursor: pointer;
        display: inline-flex;
        align-items: center;
        gap: 6px;
    }

    .btn-primary:hover {
        background-color: var(--color-primary-hover);
    }

    .btn-primary:disabled,
    .btn-bulk:disabled {
        opacity: 0.65;
        cursor: not-allowed;
    }

    .btn-bulk {
        height: 34px;
        padding: 0 12px;
        border: none;
        border-radius: 8px;
        background-color: var(--color-secondary);
        color: var(--color-on-primary);
        font-family: 'Inter', sans-serif;
        font-size: 12px;
        font-weight: 700;
        cursor: pointer;
        display: inline-flex;
        align-items: center;
        gap: 6px;
    }

    .btn-bulk:hover {
        opacity: 0.92;
    }

    .toolbar-actions {
        display: flex;
        flex-wrap: wrap;
        align-items: center;
        gap: 10px;
    }

    @media (max-width: 640px) {
        .toolbar {
            flex-direction: column;
            align-items: stretch;
        }
        .search-form {
            width: 100%;
        }
        .search-input-wrap {
            flex: 1 1 100%;
            max-width: 100%;
        }
        .toolbar-actions {
            width: 100%;
        }
        .toolbar-actions .btn-primary,
        .toolbar-actions .btn-bulk {
            flex: 1;
            justify-content: center;
        }
    }

    .btn-secondary {
        height: 34px;
        padding: 0 12px;
        border: 1px solid var(--color-hairline);
        border-radius: 8px;
        background-color: var(--color-surface);
        color: var(--color-ink);
        font-family: 'Inter', sans-serif;
        font-size: 12px;
        font-weight: 600;
        cursor: pointer;
        text-decoration: none;
        display: inline-flex;
        align-items: center;
    }

    .table-wrap {
        overflow-x: auto;
    }

    .data-table {
        width: 100%;
        border-collapse: collapse;
        text-align: left;
    }

    .data-table th {
        font-size: 11px;
        font-weight: 700;
        text-transform: uppercase;
        letter-spacing: 0.06em;
        color: var(--color-muted);
        padding: 12px 14px;
        border-bottom: 1px solid var(--color-hairline);
    }

    .data-table td {
        padding: 13px 14px;
        font-size: 13px;
        font-weight: 500;
        color: var(--color-ink);
        border-bottom: 1px solid var(--color-hairline);
        vertical-align: middle;
    }

    .data-table tbody tr:last-child td {
        border-bottom: none;
    }

    .coupon-code-text {
        font-family: ui-monospace, SFMono-Regular, Menlo, Monaco, Consolas, monospace;
        font-size: 14px;
        font-weight: 700;
        letter-spacing: 0.08em;
        color: var(--color-ink);
    }

    .copy-wrap {
        position: relative;
        display: inline-flex;
        align-items: center;
    }

    .copy-icon-btn {
        width: 26px;
        height: 26px;
        border-radius: 6px;
        border: 1px solid var(--color-hairline);
        background-color: var(--color-surface);
        color: var(--color-muted);
        display: inline-flex;
        align-items: center;
        justify-content: center;
        cursor: pointer;
        transition: color 0.15s ease, background-color 0.15s ease;
    }

    .copy-icon-btn:hover {
        color: var(--color-ink);
        background-color: #383b42;
    }

    .copy-tooltip {
        position: absolute;
        bottom: calc(100% + 6px);
        left: 50%;
        transform: translateX(-50%) translateY(4px);
        background-color: var(--color-primary);
        color: var(--color-on-primary);
        font-size: 10px;
        font-weight: 700;
        padding: 3px 7px;
        border-radius: 6px;
        white-space: nowrap;
        opacity: 0;
        pointer-events: none;
        transition: opacity 0.15s ease, transform 0.15s ease;
        z-index: 20;
    }

    .copy-tooltip.show {
        opacity: 1;
        transform: translateX(-50%) translateY(0);
    }

    .badge {
        display: inline-flex;
        align-items: center;
        padding: 3px 9px;
        border-radius: 999px;
        font-size: 11px;
        font-weight: 700;
        text-transform: capitalize;
    }

    .badge-active {
        background-color: rgba(0, 178, 75, 0.16);
        color: #4ade80;
    }

    .badge-inactive {
        background-color: rgba(239, 68, 68, 0.16);
        color: #fca5a5;
    }

    .badge-used {
        background-color: rgba(0, 117, 255, 0.16);
        color: #60a5fa;
    }

    .badge-expired {
        background-color: rgba(245, 158, 11, 0.16);
        color: #fbbf24;
    }

    .action-group {
        display: inline-flex;
        align-items: center;
        gap: 8px;
    }

    .btn-icon {
        height: 32px;
        padding: 0 10px;
        border-radius: 8px;
        border: 1px solid var(--color-hairline);
        background-color: var(--color-surface);
        color: var(--color-ink);
        font-family: 'Inter', sans-serif;
        font-size: 12px;
        font-weight: 600;
        cursor: pointer;
    }

    .btn-icon:hover {
        background-color: #383b42;
    }

    .btn-icon.danger {
        color: #f87171;
        border-color: rgba(239, 68, 68, 0.25);
    }

    .btn-icon.danger:hover {
        background-color: rgba(239, 68, 68, 0.15);
    }

    .pagination-bar {
        margin-top: 16px;
        display: flex;
        align-items: center;
        justify-content: space-between;
        font-size: 12px;
        color: var(--color-muted);
    }

    .pagination-links {
        display: flex;
        gap: 6px;
    }

    .page-btn {
        padding: 6px 11px;
        border-radius: 8px;
        background-color: var(--color-surface);
        border: 1px solid var(--color-hairline);
        color: var(--color-ink);
        text-decoration: none;
        font-weight: 600;
    }

    .page-btn.disabled {
        opacity: 0.45;
        pointer-events: none;
    }

    /* Modals */
    .modal-backdrop {
        position: fixed;
        inset: 0;
        background: rgba(0, 0, 0, 0.72);
        backdrop-filter: blur(4px);
        display: none;
        align-items: center;
        justify-content: center;
        padding: 20px;
        z-index: 100;
    }

    .modal-backdrop.open {
        display: flex;
    }

    .modal-card {
        width: 100%;
        max-width: 440px;
        max-height: 90dvh;
        overflow-y: auto;
        background-color: var(--color-surface-card);
        border: 1px solid var(--color-hairline);
        border-radius: 16px;
        padding: 24px;
        box-shadow: 0 24px 64px rgba(0, 0, 0, 0.7);
    }

    .modal-header {
        display: flex;
        align-items: center;
        justify-content: space-between;
        margin-bottom: 18px;
    }

    .modal-title {
        font-size: 17px;
        font-weight: 800;
    }

    .modal-close {
        background: transparent;
        border: none;
        color: var(--color-muted);
        font-size: 20px;
        cursor: pointer;
        line-height: 1;
    }

    .form-group {
        margin-bottom: 14px;
    }

    .form-label {
        display: block;
        font-size: 12px;
        font-weight: 600;
        color: var(--color-ink);
        margin-bottom: 6px;
    }

    .input-with-btn {
        display: flex;
        gap: 8px;
    }

    .form-input {
        width: 100%;
        height: 42px;
        padding: 0 12px;
        border-radius: 10px;
        background-color: var(--color-surface);
        border: 1px solid var(--color-hairline);
        color: var(--color-ink);
        font-family: 'Inter', sans-serif;
        font-size: 13px;
        outline: none;
    }

    .form-input:focus {
        border-color: var(--color-primary);
    }

    .modal-footer {
        display: flex;
        justify-content: flex-end;
        gap: 10px;
        margin-top: 20px;
    }

    .btn-danger {
        height: 40px;
        padding: 0 16px;
        border: none;
        border-radius: 10px;
        background-color: #dc2626;
        color: #ffffff;
        font-family: 'Inter', sans-serif;
        font-size: 13px;
        font-weight: 700;
        cursor: pointer;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 4px;
    }

    .btn-danger:hover {
        background-color: #ef4444;
    }
</style>
@endpush

@section('content')
    @if (session('status'))
        <div class="alert-success">{{ session('status') }}</div>
    @endif

    @if ($errors->any())
        <div class="alert-error">{{ $errors->first() }}</div>
    @endif

    <div class="panel-card">
        <div class="toolbar">
            <form action="{{ route('admin.coupons.index') }}" method="GET" class="search-form">
                <div class="search-input-wrap">
                    <svg class="search-icon" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                        <circle cx="11" cy="11" r="8" />
                        <path d="m21 21-4.3-4.3" />
                    </svg>
                    <input
                        type="text"
                        name="search"
                        value="{{ $search }}"
                        class="search-input"
                        placeholder="Search 11-digit code..."
                    >
                </div>

                <select name="status" class="filter-select" onchange="this.form.submit()">
                    <option value="">All Status</option>
                    <option value="active" {{ $status === 'active' ? 'selected' : '' }}>Active</option>
                    <option value="inactive" {{ $status === 'inactive' ? 'selected' : '' }}>Inactive</option>
                    <option value="used" {{ $status === 'used' ? 'selected' : '' }}>Used</option>
                    <option value="expired" {{ $status === 'expired' ? 'selected' : '' }}>Expired</option>
                </select>

                <select name="reseller_id" class="filter-select" onchange="this.form.submit()">
                    <option value="">All Resellers</option>
                    @foreach ($users->where('role', 'reseller') as $r)
                        <option value="{{ $r->id }}" {{ (string) $resellerId === (string) $r->id ? 'selected' : '' }}>
                            {{ $r->name }}
                        </option>
                    @endforeach
                </select>

                <button type="submit" class="btn-secondary">Search</button>

                @if ($search !== '' || $status !== '' || $resellerId !== '')
                    <a href="{{ route('admin.coupons.index') }}" class="btn-secondary">Reset</a>
                @endif
            </form>

            <div class="toolbar-actions">
                <a href="{{ route('admin.coupons.export', request()->only(['search', 'status'])) }}" class="btn-secondary">
                    Export CSV
                </a>

                <button type="button" class="btn-bulk" id="openBulkModal">
                    <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M12 3v18" />
                        <path d="M3 12h18" />
                    </svg>
                    <span>Generate Bulk</span>
                </button>

                <button type="button" class="btn-primary" id="openAddModal">
                    <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M5 12h14" />
                        <path d="M12 5v14" />
                    </svg>
                    <span>Add Coupon</span>
                </button>
            </div>
        </div>

        <div class="bulk-bar" id="bulkBar">
            <span style="font-size: 13px; font-weight: 700; color: var(--color-ink);">
                <span id="selectedCount">0</span> coupon(s) selected
            </span>

            <div style="display: flex; flex-wrap: wrap; align-items: center; gap: 8px;">
                <form id="bulkStatusForm" action="{{ route('admin.coupons.bulk-status') }}" method="POST" style="display: inline-flex; align-items: center; gap: 6px; margin: 0;">
                    @csrf
                    @method('PATCH')
                    <div id="bulkStatusInputs"></div>
                    <select name="status" class="filter-select" style="height: 34px; font-size: 12px;" required>
                        <option value="active">Set Active</option>
                        <option value="inactive">Set Inactive</option>
                        <option value="used">Set Used</option>
                        <option value="expired">Set Expired</option>
                    </select>
                    <button type="submit" class="btn-secondary">Apply</button>
                </form>

                <button type="button" class="btn-danger" id="bulkDeleteBtn" style="height: 34px; font-size: 12px;">
                    Delete Selected
                </button>
            </div>
        </div>

        <div class="table-wrap">
            <table class="data-table">
                <thead>
                    <tr>
                        <th style="width: 40px;">
                            <input type="checkbox" id="selectAllCoupons" style="width: 16px; height: 16px; accent-color: var(--color-primary); cursor: pointer;">
                        </th>
                        <th>Coupon Code</th>
                        <th>Assigned User</th>
                        <th>Expiry Date</th>
                        <th>Status</th>
                        <th style="text-align: right;">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($coupons as $coupon)
                        <tr>
                            <td>
                                <input type="checkbox" class="coupon-checkbox" value="{{ $coupon->id }}" style="width: 16px; height: 16px; accent-color: var(--color-primary); cursor: pointer;">
                            </td>
                            <td>
                                <div style="display: inline-flex; align-items: center; gap: 8px;">
                                    <span class="coupon-code-text">{{ $coupon->code }}</span>
                                    <span class="copy-wrap">
                                        <button
                                            type="button"
                                            class="copy-icon-btn copy-coupon-btn"
                                            data-code="{{ $coupon->code }}"
                                            title="Copy coupon code"
                                            aria-label="Copy coupon code"
                                        >
                                            <svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                                <rect width="14" height="14" x="8" y="8" rx="2" ry="2" />
                                                <path d="M4 16c-1.1 0-2-.9-2-2V4c0-1.1.9-2 2-2h10c1.1 0 2 .9 2 2" />
                                            </svg>
                                        </button>
                                        <span class="copy-tooltip">Copied!</span>
                                    </span>
                                </div>
                            </td>
                            <td style="color: var(--color-muted);">
                                @if ($coupon->user)
                                    {{ $coupon->user->name }} <span style="font-size: 11px; color: var(--color-faint);">({{ $coupon->user->role }})</span>
                                @else
                                    Unassigned
                                @endif
                            </td>
                            <td style="color: var(--color-muted);">{{ $coupon->expires_at?->format('Y-m-d') ?? '—' }}</td>
                            <td>
                                <span class="badge badge-{{ $coupon->status }}">
                                    {{ $coupon->status }}
                                </span>
                            </td>
                            <td style="text-align: right;">
                                <div class="action-group">
                                    <button
                                        type="button"
                                        class="btn-icon edit-coupon-btn"
                                        data-id="{{ $coupon->id }}"
                                        data-code="{{ $coupon->code }}"
                                        data-expires="{{ $coupon->expires_at?->format('Y-m-d') }}"
                                        data-status="{{ $coupon->status }}"
                                        data-user="{{ $coupon->user_id ?? '' }}"
                                    >
                                        Edit
                                    </button>
                                    <button
                                        type="button"
                                        class="btn-icon danger delete-coupon-btn"
                                        data-id="{{ $coupon->id }}"
                                        data-code="{{ $coupon->code }}"
                                    >
                                        Delete
                                    </button>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" style="text-align: center; color: var(--color-muted); padding: 28px;">
                                No coupons found.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if ($coupons->hasPages())
            <div class="pagination-bar">
                <span>Showing {{ $coupons->firstItem() }}–{{ $coupons->lastItem() }} of {{ $coupons->total() }}</span>
                <div class="pagination-links">
                    <a href="{{ $coupons->previousPageUrl() ?? '#' }}" class="page-btn {{ $coupons->onFirstPage() ? 'disabled' : '' }}">Prev</a>
                    <a href="{{ $coupons->nextPageUrl() ?? '#' }}" class="page-btn {{ $coupons->hasMorePages() ? '' : 'disabled' }}">Next</a>
                </div>
            </div>
        @endif
    </div>

    <!-- Add / Edit Coupon Modal -->
    <div class="modal-backdrop" id="couponModal">
        <div class="modal-card">
            <div class="modal-header">
                <h3 class="modal-title" id="couponModalTitle">Add Coupon</h3>
                <button type="button" class="modal-close" data-close="couponModal">&times;</button>
            </div>

            <form id="couponForm" action="{{ route('admin.coupons.store') }}" method="POST">
                @csrf
                <input type="hidden" name="_method" id="couponFormMethod" value="POST">

                <div class="form-group">
                    <label for="modal_code" class="form-label">Coupon Code (8–12 Digits)</label>
                    <div class="input-with-btn">
                        <input
                            type="text"
                            id="modal_code"
                            name="code"
                            class="form-input"
                            maxlength="12"
                            minlength="8"
                            pattern="\d{8,12}"
                            inputmode="numeric"
                            placeholder="8 to 12-digit number"
                            required
                        >
                        <select id="singleCodeLength" class="form-input" style="width: 82px; flex-shrink: 0;">
                            <option value="8">8d</option>
                            <option value="9">9d</option>
                            <option value="10">10d</option>
                            <option value="11" selected>11d</option>
                            <option value="12">12d</option>
                        </select>
                        <button type="button" class="btn-secondary" id="generateCodeBtn" style="height: 42px; white-space: nowrap;">Generate</button>
                    </div>
                </div>

                <div class="form-group">
                    <label for="modal_expires_at" class="form-label">Expiry Date (Optional)</label>
                    <input type="date" id="modal_expires_at" name="expires_at" class="form-input">
                </div>

                <div class="form-group">
                    <label for="modal_status" class="form-label">Status</label>
                    <select id="modal_status" name="status" class="form-input" required>
                        <option value="active">Active</option>
                        <option value="inactive">Inactive</option>
                        <option value="used">Used</option>
                        <option value="expired">Expired</option>
                    </select>
                </div>

                <div class="form-group">
                    <label for="modal_user_id" class="form-label">Assign to User</label>
                    <select id="modal_user_id" name="user_id" class="form-input" required>
                        @foreach ($users as $u)
                            <option value="{{ $u->id }}" {{ auth()->id() === $u->id ? 'selected' : '' }}>
                                {{ $u->name }} ({{ ucfirst($u->role) }})
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="modal-footer">
                    <button type="button" class="btn-secondary" data-close="couponModal">Cancel</button>
                    <button type="submit" class="btn-primary">Save Coupon</button>
                </div>
            </form>
        </div>
    </div>

    <!-- Bulk Generate Modal -->
    <div class="modal-backdrop" id="bulkModal">
        <div class="modal-card">
            <div class="modal-header">
                <h3 class="modal-title">Generate Bulk Coupons</h3>
                <button type="button" class="modal-close" data-close="bulkModal">&times;</button>
            </div>

            <form id="bulkForm" action="{{ route('admin.coupons.bulk') }}" method="POST">
                @csrf

                <div class="form-group">
                    <label for="bulk_amount" class="form-label">Amount (How many coupons)</label>
                    <input
                        type="number"
                        id="bulk_amount"
                        name="amount"
                        class="form-input"
                        min="1"
                        max="500"
                        value="10"
                        required
                    >
                </div>

                <div class="form-group">
                    <label for="bulk_code_length" class="form-label">Coupon Code Length (Digits)</label>
                    <select id="bulk_code_length" name="code_length" class="form-input" required>
                        <option value="8">8 Digits</option>
                        <option value="9">9 Digits</option>
                        <option value="10">10 Digits</option>
                        <option value="11" selected>11 Digits</option>
                        <option value="12">12 Digits</option>
                    </select>
                </div>

                <div class="form-group">
                    <label for="bulk_expires_at" class="form-label">Expiry Date (Optional)</label>
                    <input type="date" id="bulk_expires_at" name="expires_at" class="form-input">
                </div>

                <div class="form-group">
                    <label for="bulk_user_id" class="form-label">Assign to User</label>
                    <select id="bulk_user_id" name="user_id" class="form-input" required>
                        @foreach ($users as $u)
                            <option value="{{ $u->id }}" data-role="{{ $u->role }}" {{ auth()->id() === $u->id ? 'selected' : '' }}>
                                {{ $u->name }} ({{ ucfirst($u->role) }})
                            </option>
                        @endforeach
                    </select>
                </div>

                <div id="bulkInvoiceFields" style="display: none;">
                    <div class="form-group">
                        <label for="bulk_total_amount" class="form-label">Total Amount (BDT)</label>
                        <input type="number" id="bulk_total_amount" name="total_amount" class="form-input" min="0" step="0.01" value="0">
                    </div>

                    <div class="form-group">
                        <label for="bulk_payment_status" class="form-label">Payment Type</label>
                        <select id="bulk_payment_status" name="payment_status" class="form-input">
                            <option value="unpaid" selected>Unpaid (Credit)</option>
                            <option value="paid">Paid (Cash)</option>
                        </select>
                    </div>

                    <div class="form-group" id="bulkCreditDaysGroup">
                        <label for="bulk_paid_amount" class="form-label" style="margin-bottom: 6px;">Paid Amount (BDT, Optional)</label>
                        <input type="number" id="bulk_paid_amount" name="paid_amount" class="form-input" min="0" step="0.01" value="0" style="margin-bottom: 14px;">

                        <label for="bulk_credit_days" class="form-label">Credit Period (Days)</label>
                        <input type="number" id="bulk_credit_days" name="credit_days" class="form-input" min="1" max="255" value="15" placeholder="e.g. 15 or 30">
                    </div>
                </div>

                <div class="form-group">
                    <label for="bulk_status" class="form-label">Status</label>
                    <select id="bulk_status" name="status" class="form-input" required>
                        <option value="active" selected>Active</option>
                        <option value="inactive">Inactive</option>
                        <option value="used">Used</option>
                    </select>
                </div>

                <div class="modal-footer">
                    <button type="button" class="btn-secondary" data-close="bulkModal">Cancel</button>
                    <button type="submit" class="btn-bulk" id="bulkSubmitBtn">Generate</button>
                </div>
            </form>
        </div>
    </div>

    <!-- Custom Delete Confirmation Modal -->
    <div class="modal-backdrop" id="deleteModal">
        <div class="modal-card">
            <div class="modal-header">
                <h3 class="modal-title" style="color: #f87171;">Confirm Delete</h3>
                <button type="button" class="modal-close" data-close="deleteModal">&times;</button>
            </div>

            <p style="font-size: 13px; color: var(--color-muted); line-height: 1.5;">
                Are you sure you want to delete coupon <strong id="deleteCouponCode" style="color: var(--color-ink);"></strong>? This action cannot be undone.
            </p>

            <form id="deleteForm" action="#" method="POST">
                @csrf
                @method('DELETE')
                <div class="modal-footer">
                    <button type="button" class="btn-secondary" data-close="deleteModal">Cancel</button>
                    <button type="submit" class="btn-danger">Yes, Delete</button>
                </div>
            </form>
        </div>
    </div>

    <!-- Bulk Delete Confirmation Modal -->
    <div class="modal-backdrop" id="bulkDeleteModal">
        <div class="modal-card">
            <div class="modal-header">
                <h3 class="modal-title" style="color: #f87171;">Confirm Bulk Delete</h3>
                <button type="button" class="modal-close" data-close="bulkDeleteModal">&times;</button>
            </div>

            <p style="font-size: 13px; color: var(--color-muted); line-height: 1.5;">
                Are you sure you want to delete <strong id="bulkDeleteCountText" style="color: var(--color-ink);"></strong> selected coupons? This action cannot be undone.
            </p>

            <form id="bulkDeleteForm" action="{{ route('admin.coupons.bulk-destroy') }}" method="POST">
                @csrf
                @method('DELETE')
                <div id="bulkDeleteInputs"></div>
                <div class="modal-footer">
                    <button type="button" class="btn-secondary" data-close="bulkDeleteModal">Cancel</button>
                    <button type="submit" class="btn-danger">Yes, Delete Selected</button>
                </div>
            </form>
        </div>
    </div>

    <script>
        (function () {
            const couponModal = document.getElementById('couponModal');
            const bulkModal = document.getElementById('bulkModal');
            const deleteModal = document.getElementById('deleteModal');
            const couponForm = document.getElementById('couponForm');
            const couponFormMethod = document.getElementById('couponFormMethod');
            const couponModalTitle = document.getElementById('couponModalTitle');
            const codeInput = document.getElementById('modal_code');

            const storeUrl = @json(route('admin.coupons.store'));
            const baseUrl = @json(url('/admin/coupons'));

            function openModal(el) {
                if (el) el.classList.add('open');
            }

            function closeModal(el) {
                if (el) el.classList.remove('open');
            }

            document.querySelectorAll('[data-close]').forEach(function (btn) {
                btn.addEventListener('click', function () {
                    closeModal(document.getElementById(this.getAttribute('data-close')));
                });
            });

            // Restrict coupon code input to digits only (8-12)
            if (codeInput) {
                codeInput.addEventListener('input', function () {
                    this.value = this.value.replace(/\D/g, '').slice(0, 12);
                });
            }

            document.getElementById('generateCodeBtn').addEventListener('click', function () {
                const len = parseInt(document.getElementById('singleCodeLength').value || '11', 10);
                let code = '';
                for (let i = 0; i < len; i++) {
                    code += Math.floor(Math.random() * 10);
                }
                codeInput.value = code;
            });

            document.getElementById('openAddModal').addEventListener('click', function () {
                couponModalTitle.textContent = 'Add Coupon';
                couponForm.action = storeUrl;
                couponFormMethod.value = 'POST';
                couponForm.reset();
                document.getElementById('modal_status').value = 'active';
                document.getElementById('modal_user_id').value = @json((string) auth()->id());
                openModal(couponModal);
            });

            document.getElementById('openBulkModal').addEventListener('click', function () {
                openModal(bulkModal);
            });

            const bulkForm = document.getElementById('bulkForm');
            const bulkSubmitBtn = document.getElementById('bulkSubmitBtn');
            const bulkUserSelect = document.getElementById('bulk_user_id');
            const bulkInvoiceFields = document.getElementById('bulkInvoiceFields');
            const bulkPaymentStatus = document.getElementById('bulk_payment_status');
            const bulkCreditDaysGroup = document.getElementById('bulkCreditDaysGroup');

            function toggleBulkInvoiceFields() {
                if (!bulkUserSelect || !bulkInvoiceFields) return;
                const selectedOpt = bulkUserSelect.options[bulkUserSelect.selectedIndex];
                const isReseller = selectedOpt && selectedOpt.dataset.role === 'reseller';
                bulkInvoiceFields.style.display = isReseller ? 'block' : 'none';
            }

            function toggleCreditDays() {
                if (!bulkPaymentStatus || !bulkCreditDaysGroup) return;
                bulkCreditDaysGroup.style.display = bulkPaymentStatus.value === 'unpaid' ? 'block' : 'none';
            }

            if (bulkUserSelect) bulkUserSelect.addEventListener('change', toggleBulkInvoiceFields);
            if (bulkPaymentStatus) bulkPaymentStatus.addEventListener('change', toggleCreditDays);
            toggleBulkInvoiceFields();
            toggleCreditDays();

            if (bulkForm && bulkSubmitBtn) {
                bulkForm.addEventListener('submit', function () {
                    bulkSubmitBtn.disabled = true;
                    bulkSubmitBtn.textContent = 'Generating...';
                });
            }

            document.querySelectorAll('.copy-coupon-btn').forEach(function (btn) {
                btn.addEventListener('click', function (e) {
                    e.stopPropagation();
                    const code = this.dataset.code;
                    const tooltip = this.parentElement.querySelector('.copy-tooltip');
                    navigator.clipboard.writeText(code).then(() => {
                        if (tooltip) {
                            tooltip.classList.add('show');
                            setTimeout(() => tooltip.classList.remove('show'), 1200);
                        }
                    });
                });
            });

            document.querySelectorAll('.edit-coupon-btn').forEach(function (btn) {
                btn.addEventListener('click', function () {
                    const id = this.dataset.id;
                    couponModalTitle.textContent = 'Edit Coupon';
                    couponForm.action = baseUrl + '/' + id;
                    couponFormMethod.value = 'PUT';

                    codeInput.value = this.dataset.code || '';
                    document.getElementById('modal_expires_at').value = this.dataset.expires || '';
                    document.getElementById('modal_status').value = this.dataset.status || 'active';
                    document.getElementById('modal_user_id').value = this.dataset.user || '';

                    openModal(couponModal);
                });
            });

            document.querySelectorAll('.delete-coupon-btn').forEach(function (btn) {
                btn.addEventListener('click', function () {
                    const id = this.dataset.id;
                    const code = this.dataset.code;
                    document.getElementById('deleteCouponCode').textContent = code;
                    document.getElementById('deleteForm').action = baseUrl + '/' + id;
                    openModal(deleteModal);
                });
            });

            // Bulk Select & Bulk Delete
            const selectAll = document.getElementById('selectAllCoupons');
            const checkboxes = document.querySelectorAll('.coupon-checkbox');
            const bulkBar = document.getElementById('bulkBar');
            const bulkDeleteBtn = document.getElementById('bulkDeleteBtn');
            const bulkStatusInputs = document.getElementById('bulkStatusInputs');
            const selectedCountEl = document.getElementById('selectedCount');
            const bulkDeleteModal = document.getElementById('bulkDeleteModal');

            function updateBulkState() {
                const checked = Array.from(checkboxes).filter(cb => cb.checked);
                selectedCountEl.textContent = checked.length;
                if (bulkBar) {
                    bulkBar.style.display = checked.length > 0 ? 'flex' : 'none';
                }
                if (bulkStatusInputs) {
                    bulkStatusInputs.innerHTML = '';
                    checked.forEach(cb => {
                        const input = document.createElement('input');
                        input.type = 'hidden';
                        input.name = 'ids[]';
                        input.value = cb.value;
                        bulkStatusInputs.appendChild(input);
                    });
                }
                if (selectAll && checkboxes.length > 0) {
                    selectAll.checked = checked.length === checkboxes.length;
                }
            }

            if (selectAll) {
                selectAll.addEventListener('change', function () {
                    checkboxes.forEach(cb => { cb.checked = selectAll.checked; });
                    updateBulkState();
                });
            }

            checkboxes.forEach(cb => cb.addEventListener('change', updateBulkState));

            document.querySelectorAll('.data-table tbody tr').forEach(function (row) {
                const cb = row.querySelector('.coupon-checkbox');
                if (!cb) return;

                row.style.cursor = 'pointer';
                row.addEventListener('click', function (e) {
                    if (e.target.closest('button, a, input')) return;
                    cb.checked = !cb.checked;
                    updateBulkState();
                });
            });

            if (bulkDeleteBtn) {
                bulkDeleteBtn.addEventListener('click', function () {
                    const checked = Array.from(checkboxes).filter(cb => cb.checked);
                    if (checked.length === 0) return;

                    document.getElementById('bulkDeleteCountText').textContent = checked.length;
                    const container = document.getElementById('bulkDeleteInputs');
                    container.innerHTML = '';
                    checked.forEach(cb => {
                        const input = document.createElement('input');
                        input.type = 'hidden';
                        input.name = 'ids[]';
                        input.value = cb.value;
                        container.appendChild(input);
                    });

                    openModal(bulkDeleteModal);
                });
            }
        })();
    </script>
@endsection
