@extends('layouts.admin')

@section('title', 'Orders')
@section('page_title', 'Orders Management')

@push('styles')
<style>
    .toolbar {
        display: flex;
        flex-wrap: wrap;
        align-items: center;
        justify-content: space-between;
        gap: 12px;
        margin-bottom: 18px;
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
        max-width: 340px;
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
        font-size: 13px;
        font-weight: 700;
        letter-spacing: 0.06em;
        color: var(--color-primary);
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

    .badge-processing {
        background-color: rgba(0, 117, 255, 0.16);
        color: #60a5fa;
    }

    .badge-delivered {
        background-color: rgba(0, 178, 75, 0.16);
        color: #4ade80;
    }

    .badge-cancelled {
        background-color: rgba(239, 68, 68, 0.16);
        color: #fca5a5;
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
    }

    .btn-danger:hover {
        background-color: #ef4444;
    }

    @media (max-width: 640px) {
        .toolbar {
            flex-direction: column;
            align-items: stretch;
        }
        .search-input-wrap {
            flex: 1 1 100%;
            max-width: 100%;
        }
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
            <form action="{{ route('admin.orders.index') }}" method="GET" class="search-form">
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
                        placeholder="Search order ID, name, email, phone or code..."
                    >
                </div>

                <button type="submit" class="btn-secondary">Search</button>

                @if ($search !== '')
                    <a href="{{ route('admin.orders.index') }}" class="btn-secondary">Reset</a>
                @endif
            </form>

            <div style="display: flex; flex-wrap: wrap; gap: 10px; align-items: center;">
                <a href="{{ route('admin.orders.export', request()->only('search')) }}" class="btn-secondary">
                    Export CSV
                </a>

                <button type="button" class="btn-primary" id="openCreateOrderModal">
                    <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M5 12h14" />
                        <path d="M12 5v14" />
                    </svg>
                    <span>Create Order</span>
                </button>
            </div>
        </div>

        <div class="table-wrap">
            <table class="data-table">
                <thead>
                    <tr>
                        <th>Order ID</th>
                        <th>Customer</th>
                        <th>Coupon Code</th>
                        <th>Reseller Details</th>
                        <th>Status</th>
                        <th style="text-align: right;">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($orders as $order)
                        <tr>
                            <td style="font-weight: 700; white-space: nowrap;">ORD-{{ str_pad($order->id, 4, '0', STR_PAD_LEFT) }}</td>
                            <td>
                                <div style="font-weight: 600;">{{ $order->name }}</div>
                                <div style="font-size: 12px; color: var(--color-muted);">{{ $order->email }} &middot; {{ $order->phone }}</div>
                            </td>
                            <td><span class="coupon-code-text">{{ $order->coupon_code }}</span></td>
                            <td>
                                @if ($order->coupon?->user)
                                    <div style="font-weight: 600;">{{ $order->coupon->user->name }}</div>
                                @else
                                    <span style="color: var(--color-faint);">—</span>
                                @endif
                            </td>
                            <td>
                                <span class="badge badge-{{ $order->status ?? 'processing' }}">
                                    {{ $order->status ?? 'processing' }}
                                </span>
                            </td>
                            <td style="text-align: right;">
                                <a href="{{ route('admin.orders.show', $order) }}" class="btn-icon" style="text-decoration: none; display: inline-flex; align-items: center;">
                                    Details
                                </a>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" style="text-align: center; color: var(--color-muted); padding: 28px;">
                                No orders found.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if ($orders->hasPages())
            <div class="pagination-bar">
                <span>Showing {{ $orders->firstItem() }}–{{ $orders->lastItem() }} of {{ $orders->total() }}</span>
                <div class="pagination-links">
                    <a href="{{ $orders->previousPageUrl() ?? '#' }}" class="page-btn {{ $orders->onFirstPage() ? 'disabled' : '' }}">Prev</a>
                    <a href="{{ $orders->nextPageUrl() ?? '#' }}" class="page-btn {{ $orders->hasMorePages() ? '' : 'disabled' }}">Next</a>
                </div>
            </div>
        @endif
    </div>

    <!-- Create / Edit Order Modal -->
    <div class="modal-backdrop" id="orderModal">
        <div class="modal-card">
            <div class="modal-header">
                <h3 class="modal-title" id="orderModalTitle">Create Custom Order</h3>
                <button type="button" class="modal-close" data-close="orderModal">&times;</button>
            </div>

            <form id="orderForm" action="{{ route('admin.orders.store') }}" method="POST">
                @csrf
                <input type="hidden" name="_method" id="orderFormMethod" value="POST">

                <div class="form-group">
                    <label for="modal_name" class="form-label">Full Name</label>
                    <input type="text" id="modal_name" name="name" class="form-input" required>
                </div>

                <div class="form-group">
                    <label for="modal_email" class="form-label">Email Address</label>
                    <input type="email" id="modal_email" name="email" class="form-input" required>
                </div>

                <div class="form-group">
                    <label for="modal_phone" class="form-label">Phone Number</label>
                    <input type="text" id="modal_phone" name="phone" class="form-input" placeholder="01712345678" maxlength="11" minlength="11" pattern="\d{11}" inputmode="numeric" oninput="this.value=this.value.replace(/\D/g,'').slice(0,11)" required>
                </div>

                <div class="form-group">
                    <label for="modal_coupon_code" class="form-label">Coupon Code (8–12 Digits)</label>
                    <input
                        type="text"
                        id="modal_coupon_code"
                        name="coupon_code"
                        class="form-input"
                        list="couponCodesList"
                        maxlength="12"
                        minlength="8"
                        pattern="\d{8,12}"
                        inputmode="numeric"
                        placeholder="Enter or select 8–12 digit code"
                        required
                    >
                    <datalist id="couponCodesList">
                        @foreach ($coupons as $c)
                            <option value="{{ $c->code }}">{{ $c->code }} ({{ $c->status }})</option>
                        @endforeach
                    </datalist>
                </div>

                <div class="form-group">
                    <label for="modal_status" class="form-label">Order Status</label>
                    <select id="modal_status" name="status" class="form-input" required>
                        <option value="processing">Processing</option>
                        <option value="delivered">Delivered</option>
                        <option value="cancelled">Cancelled</option>
                    </select>
                </div>

                <div class="modal-footer">
                    <button type="button" class="btn-secondary" data-close="orderModal">Cancel</button>
                    <button type="submit" class="btn-primary">Save Order</button>
                </div>
            </form>
        </div>
    </div>

    <!-- Custom Delete Confirmation Modal -->
    <div class="modal-backdrop" id="deleteOrderModal">
        <div class="modal-card">
            <div class="modal-header">
                <h3 class="modal-title" style="color: #f87171;">Confirm Delete</h3>
                <button type="button" class="modal-close" data-close="deleteOrderModal">&times;</button>
            </div>

            <p style="font-size: 13px; color: var(--color-muted); line-height: 1.5;">
                Are you sure you want to delete Order <strong id="deleteOrderIdText" style="color: var(--color-ink);"></strong>? This action cannot be undone.
            </p>

            <form id="deleteOrderForm" action="#" method="POST">
                @csrf
                @method('DELETE')
                <div class="modal-footer">
                    <button type="button" class="btn-secondary" data-close="deleteOrderModal">Cancel</button>
                    <button type="submit" class="btn-danger">Yes, Delete</button>
                </div>
            </form>
        </div>
    </div>

    <script>
        (function () {
            const orderModal = document.getElementById('orderModal');
            const deleteOrderModal = document.getElementById('deleteOrderModal');
            const orderForm = document.getElementById('orderForm');
            const orderFormMethod = document.getElementById('orderFormMethod');
            const orderModalTitle = document.getElementById('orderModalTitle');
            const couponInput = document.getElementById('modal_coupon_code');

            const storeUrl = @json(route('admin.orders.store'));
            const baseUrl = @json(url('/admin/orders'));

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

            if (couponInput) {
                couponInput.addEventListener('input', function () {
                    this.value = this.value.replace(/\D/g, '').slice(0, 12);
                });
            }

            document.getElementById('openCreateOrderModal').addEventListener('click', function () {
                orderModalTitle.textContent = 'Create Custom Order';
                orderForm.action = storeUrl;
                orderFormMethod.value = 'POST';
                orderForm.reset();
                document.getElementById('modal_status').value = 'processing';
                openModal(orderModal);
            });

            document.querySelectorAll('.edit-order-btn').forEach(function (btn) {
                btn.addEventListener('click', function () {
                    const id = this.dataset.id;
                    orderModalTitle.textContent = 'Edit Order ORD-' + String(id).padStart(4, '0');
                    orderForm.action = baseUrl + '/' + id;
                    orderFormMethod.value = 'PUT';

                    document.getElementById('modal_name').value = this.dataset.name || '';
                    document.getElementById('modal_email').value = this.dataset.email || '';
                    document.getElementById('modal_phone').value = this.dataset.phone || '';
                    couponInput.value = this.dataset.coupon || '';
                    document.getElementById('modal_status').value = this.dataset.status || 'processing';

                    openModal(orderModal);
                });
            });

            document.querySelectorAll('.delete-order-btn').forEach(function (btn) {
                btn.addEventListener('click', function () {
                    const id = this.dataset.id;
                    document.getElementById('deleteOrderIdText').textContent = '#' + id;
                    document.getElementById('deleteOrderForm').action = baseUrl + '/' + id;
                    openModal(deleteOrderModal);
                });
            });
        })();
    </script>
@endsection
