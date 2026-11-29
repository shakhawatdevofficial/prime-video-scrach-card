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
    .modal-footer { display: flex; justify-content: flex-end; gap: 10px; margin-top: 20px; }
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
                <form action="{{ route('admin.orders.status', $order) }}" method="POST">
                    @csrf
                    @method('PATCH')
                    <input type="hidden" name="status" value="delivered">
                    <button type="submit" class="btn-primary">Mark as Delivered</button>
                </form>
            @endif

            @if ($order->status !== 'cancelled')
                <form action="{{ route('admin.orders.status', $order) }}" method="POST">
                    @csrf
                    @method('PATCH')
                    <input type="hidden" name="status" value="cancelled">
                    <button type="submit" class="btn-secondary" style="color: #fbbf24;">Mark as Cancelled</button>
                </form>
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
                    <input type="text" id="edit_phone" name="phone" class="form-input" value="{{ $order->phone }}" required>
                </div>
                <div class="form-group">
                    <label for="edit_coupon_code" class="form-label">Coupon Code (11 Digits)</label>
                    <input type="text" id="edit_coupon_code" name="coupon_code" class="form-input" value="{{ $order->coupon_code }}" maxlength="11" minlength="11" pattern="\d{11}" required>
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
            document.querySelectorAll('[data-close]').forEach(function (btn) {
                btn.addEventListener('click', function () {
                    document.getElementById(this.getAttribute('data-close')).classList.remove('open');
                });
            });
        })();
    </script>
@endsection
