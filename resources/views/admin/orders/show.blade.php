@extends('layouts.admin')

@section('title', 'Order Details')
@section('page_title', 'Order ORD-' . str_pad($order->id, 4, '0', STR_PAD_LEFT))

@push('styles')
<style>
    .detail-header {
        display: flex;
        flex-wrap: wrap;
        align-items: center;
        justify-content: space-between;
        gap: 12px;
        margin-bottom: 20px;
    }

    .detail-actions {
        display: flex;
        flex-wrap: wrap;
        align-items: center;
        gap: 10px;
    }

    .detail-grid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(280px, 1fr));
        gap: 18px;
    }

    .info-list {
        display: flex;
        flex-direction: column;
        gap: 12px;
        margin-top: 14px;
    }

    .info-row {
        display: flex;
        justify-content: space-between;
        gap: 12px;
        padding-bottom: 10px;
        border-bottom: 1px solid var(--color-hairline);
        font-size: 13px;
    }

    .info-row:last-child {
        border-bottom: none;
        padding-bottom: 0;
    }

    .info-label {
        color: var(--color-muted);
        font-weight: 600;
    }

    .info-value {
        color: var(--color-ink);
        font-weight: 700;
        text-align: right;
    }

    .badge {
        display: inline-flex;
        align-items: center;
        padding: 4px 10px;
        border-radius: 999px;
        font-size: 11px;
        font-weight: 700;
        text-transform: capitalize;
    }

    .badge-processing { background-color: rgba(0, 117, 255, 0.16); color: #60a5fa; }
    .badge-delivered { background-color: rgba(0, 178, 75, 0.16); color: #4ade80; }
    .badge-cancelled { background-color: rgba(239, 68, 68, 0.16); color: #fca5a5; }

    .btn-primary {
        height: 38px;
        padding: 0 14px;
        border: none;
        border-radius: 10px;
        background-color: var(--color-primary);
        color: var(--color-on-primary);
        font-family: 'Inter', sans-serif;
        font-size: 13px;
        font-weight: 700;
        cursor: pointer;
        display: inline-flex;
        align-items: center;
    }

    .btn-secondary {
        height: 38px;
        padding: 0 14px;
        border: 1px solid var(--color-hairline);
        border-radius: 10px;
        background-color: var(--color-surface);
        color: var(--color-ink);
        font-family: 'Inter', sans-serif;
        font-size: 13px;
        font-weight: 600;
        cursor: pointer;
        text-decoration: none;
        display: inline-flex;
        align-items: center;
    }

    .btn-danger {
        height: 38px;
        padding: 0 14px;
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

    .modal-backdrop.open { display: flex; }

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

    .modal-title { font-size: 17px; font-weight: 800; }
    .modal-close { background: transparent; border: none; color: var(--color-muted); font-size: 20px; cursor: pointer; }
    .form-group { margin-bottom: 14px; }
    .form-label { display: block; font-size: 12px; font-weight: 600; color: var(--color-ink); margin-bottom: 6px; }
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
    .modal-footer { display: flex; justify-content: flex-end; gap: 10px; margin-top: 20px; flex-wrap: wrap; }

    /* Toggle Switch */
    .switch-row {
        display: flex;
        align-items: center;
        justify-content: space-between;
        padding: 12px 14px;
        border-radius: 10px;
        background-color: var(--color-surface);
        border: 1px solid var(--color-hairline);
        margin-bottom: 10px;
    }

    .switch-label {
        font-size: 13px;
        font-weight: 600;
        color: var(--color-ink);
    }

    .switch {
        position: relative;
        display: inline-block;
        width: 42px;
        height: 24px;
        flex-shrink: 0;
    }

    .switch input {
        opacity: 0;
        width: 0;
        height: 0;
    }

    .slider {
        position: absolute;
        cursor: pointer;
        inset: 0;
        background-color: #4b5563;
        border-radius: 999px;
        transition: background-color 0.2s ease;
    }

    .slider::before {
        content: "";
        position: absolute;
        height: 18px;
        width: 18px;
        left: 3px;
        bottom: 3px;
        background-color: #ffffff;
        border-radius: 50%;
        transition: transform 0.2s ease;
    }

    .switch input:checked + .slider {
        background-color: var(--color-primary);
    }

    .switch input:checked + .slider::before {
        transform: translateX(18px);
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

    <div class="detail-header">
        <a href="{{ route('admin.orders.index') }}" class="btn-secondary">&larr; Back to Orders</a>

        <div class="detail-actions">
            @if ($order->status !== 'delivered')
                <button type="button" class="btn-primary open-status-modal" data-status="delivered">
                    Mark as Delivered
                </button>
            @endif

            @if ($order->status !== 'cancelled')
                <button type="button" class="btn-danger open-status-modal" data-status="cancelled">
                    Mark as Cancelled
                </button>
            @endif

            <button type="button" class="btn-secondary" id="openEditModal">Edit</button>
            <button type="button" class="btn-danger" id="openDeleteModal">Delete</button>
        </div>
    </div>

    <div class="detail-grid">
        <div class="panel-card">
            <h3 style="font-size: 15px; font-weight: 800;">Customer & Order Info</h3>
            <div class="info-list">
                <div class="info-row">
                    <span class="info-label">Order ID</span>
                    <span class="info-value">ORD-{{ str_pad($order->id, 4, '0', STR_PAD_LEFT) }}</span>
                </div>
                <div class="info-row">
                    <span class="info-label">Status</span>
                    <span class="info-value">
                        <span class="badge badge-{{ $order->status ?? 'processing' }}">{{ $order->status ?? 'processing' }}</span>
                    </span>
                </div>
                <div class="info-row">
                    <span class="info-label">Customer Name</span>
                    <span class="info-value">{{ $order->name }}</span>
                </div>
                <div class="info-row">
                    <span class="info-label">Email</span>
                    <span class="info-value">{{ $order->email }}</span>
                </div>
                <div class="info-row">
                    <span class="info-label">Phone Number</span>
                    <span class="info-value">{{ $order->phone }}</span>
                </div>
                <div class="info-row">
                    <span class="info-label">Created At</span>
                    <span class="info-value">{{ $order->created_at?->format('Y-m-d H:i') }}</span>
                </div>
            </div>
        </div>

        <div class="panel-card">
            <h3 style="font-size: 15px; font-weight: 800;">Coupon & Reseller Details</h3>
            <div class="info-list">
                <div class="info-row">
                    <span class="info-label">Coupon Code</span>
                    <span class="info-value" style="font-family: monospace; color: var(--color-primary);">{{ $order->coupon_code }}</span>
                </div>
                <div class="info-row">
                    <span class="info-label">Reseller Name</span>
                    <span class="info-value">{{ $order->coupon?->user?->name ?? '—' }}</span>
                </div>
                <div class="info-row">
                    <span class="info-label">Reseller Email</span>
                    <span class="info-value">{{ $order->coupon?->user?->email ?? '—' }}</span>
                </div>
                <div class="info-row">
                    <span class="info-label">Reseller Phone</span>
                    <span class="info-value">{{ $order->coupon?->user?->phone ?? '—' }}</span>
                </div>
            </div>
        </div>
    </div>

    <!-- Status Confirmation Modal (Delivered / Cancelled) -->
    <div class="modal-backdrop" id="statusModal">
        <div class="modal-card">
            <div class="modal-header">
                <h3 class="modal-title" id="statusModalTitle">Confirm Status</h3>
                <button type="button" class="modal-close" data-close="statusModal">&times;</button>
            </div>

            <p id="statusModalDesc" style="font-size: 13px; color: var(--color-muted); line-height: 1.5; margin-bottom: 16px;"></p>

            <form id="statusModalForm" action="{{ route('admin.orders.status', $order) }}" method="POST">
                @csrf
                @method('PATCH')
                <input type="hidden" name="status" id="statusModalInput" value="">
                <input type="hidden" name="notify_mode" id="statusNotifyModeInput" value="notify">

                <div class="switch-row">
                    <span class="switch-label">Send Email Notification</span>
                    <label class="switch">
                        <input type="checkbox" name="notify_email" value="1" checked>
                        <span class="slider"></span>
                    </label>
                </div>

                <div class="switch-row">
                    <span class="switch-label">Send SMS Notification</span>
                    <label class="switch">
                        <input type="checkbox" name="notify_sms" value="1" checked>
                        <span class="slider"></span>
                    </label>
                </div>

                <div class="modal-footer">
                    <button type="submit" id="statusConfirmAnywayBtn" data-mode="anyway" class="btn-secondary">Confirm Anyway</button>
                    <button type="submit" id="statusConfirmNotifyBtn" data-mode="notify" class="btn-primary">Confirm &amp; Notify User</button>
                </div>
            </form>
        </div>
    </div>

    <!-- Edit Order Modal -->
    <div class="modal-backdrop" id="editModal">
        <div class="modal-card">
            <div class="modal-header">
                <h3 class="modal-title">Edit Order</h3>
                <button type="button" class="modal-close" data-close="editModal">&times;</button>
            </div>
            <form action="{{ route('admin.orders.update', $order) }}" method="POST">
                @csrf
                @method('PUT')
                <div class="form-group">
                    <label for="edit_name" class="form-label">Full Name</label>
                    <input type="text" id="edit_name" name="name" class="form-input" value="{{ $order->name }}" required>
                </div>
                <div class="form-group">
                    <label for="edit_email" class="form-label">Email Address</label>
                    <input type="email" id="edit_email" name="email" class="form-input" value="{{ $order->email }}" required>
                </div>
                <div class="form-group">
                    <label for="edit_phone" class="form-label">Phone Number</label>
                    <input type="text" id="edit_phone" name="phone" class="form-input" value="{{ $order->phone }}" placeholder="01712345678" maxlength="11" minlength="11" pattern="\d{11}" inputmode="numeric" oninput="this.value=this.value.replace(/\D/g,'').slice(0,11)" required>
                </div>
                <div class="form-group">
                    <label for="edit_coupon_code" class="form-label">Coupon Code (8–12 Digits)</label>
                    <input type="text" id="edit_coupon_code" name="coupon_code" class="form-input" value="{{ $order->coupon_code }}" maxlength="12" minlength="8" pattern="\d{8,12}" required>
                </div>
                <div class="form-group">
                    <label for="edit_status" class="form-label">Order Status</label>
                    <select id="edit_status" name="status" class="form-input" required>
                        <option value="processing" {{ $order->status === 'processing' ? 'selected' : '' }}>Processing</option>
                        <option value="delivered" {{ $order->status === 'delivered' ? 'selected' : '' }}>Delivered</option>
                        <option value="cancelled" {{ $order->status === 'cancelled' ? 'selected' : '' }}>Cancelled</option>
                    </select>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn-secondary" data-close="editModal">Cancel</button>
                    <button type="submit" class="btn-primary">Save Changes</button>
                </div>
            </form>
        </div>
    </div>

    <!-- Delete Confirmation Modal -->
    <div class="modal-backdrop" id="deleteModal">
        <div class="modal-card">
            <div class="modal-header">
                <h3 class="modal-title" style="color: #f87171;">Confirm Delete</h3>
                <button type="button" class="modal-close" data-close="deleteModal">&times;</button>
            </div>
            <p style="font-size: 13px; color: var(--color-muted); line-height: 1.5;">
                Are you sure you want to delete Order <strong style="color: var(--color-ink);">ORD-{{ str_pad($order->id, 4, '0', STR_PAD_LEFT) }}</strong>?
            </p>
            <form action="{{ route('admin.orders.destroy', $order) }}" method="POST">
                @csrf
                @method('DELETE')
                <div class="modal-footer">
                    <button type="button" class="btn-secondary" data-close="deleteModal">Cancel</button>
                    <button type="submit" class="btn-danger">Yes, Delete</button>
                </div>
            </form>
        </div>
    </div>

    <script>
        (function () {
            document.getElementById('openEditModal').addEventListener('click', function () {
                document.getElementById('editModal').classList.add('open');
            });
            document.getElementById('openDeleteModal').addEventListener('click', function () {
                document.getElementById('deleteModal').classList.add('open');
            });

            document.querySelectorAll('.open-status-modal').forEach(function (btn) {
                btn.addEventListener('click', function () {
                    const targetStatus = this.dataset.status;
                    const titleEl = document.getElementById('statusModalTitle');
                    const descEl = document.getElementById('statusModalDesc');
                    const inputEl = document.getElementById('statusModalInput');
                    const confirmBtn = document.getElementById('statusConfirmNotifyBtn');

                    inputEl.value = targetStatus;

                    if (targetStatus === 'delivered') {
                        titleEl.textContent = 'Mark Order as Delivered';
                        titleEl.style.color = '#4ade80';
                        descEl.textContent = 'Choose whether to notify the customer via Email or SMS before marking this order as delivered.';
                        confirmBtn.className = 'btn-primary';
                    } else {
                        titleEl.textContent = 'Mark Order as Cancelled';
                        titleEl.style.color = '#f87171';
                        descEl.textContent = 'Choose whether to notify the customer via Email or SMS before cancelling this order.';
                        confirmBtn.className = 'btn-danger';
                    }

                    document.getElementById('statusModal').classList.add('open');
                });
            });
            const statusForm = document.getElementById('statusModalForm');
            const anywayBtn = document.getElementById('statusConfirmAnywayBtn');
            const notifyBtn = document.getElementById('statusConfirmNotifyBtn');
            const modeInput = document.getElementById('statusNotifyModeInput');

            [anywayBtn, notifyBtn].forEach(function (btn) {
                if (!btn) return;
                btn.addEventListener('click', function () {
                    if (modeInput) modeInput.value = this.dataset.mode;
                    statusForm.dataset.clickedBtn = this.id;
                });
            });

            if (statusForm) {
                statusForm.addEventListener('submit', function () {
                    const clickedId = this.dataset.clickedBtn;
                    [anywayBtn, notifyBtn].forEach(function (b) {
                        if (!b) return;
                        b.disabled = true;
                        b.style.opacity = '0.65';
                        b.style.cursor = 'not-allowed';
                    });
                    if (clickedId === 'statusConfirmNotifyBtn' && notifyBtn) {
                        notifyBtn.textContent = 'Notifying...';
                    } else if (clickedId === 'statusConfirmAnywayBtn' && anywayBtn) {
                        anywayBtn.textContent = 'Confirming...';
                    }
                });
            }

            document.querySelectorAll('[data-close]').forEach(function (btn) {
                btn.addEventListener('click', function () {
                    document.getElementById(this.getAttribute('data-close')).classList.remove('open');
                });
            });
        })();
    </script>
@endsection
