@extends('layouts.admin')

@section('title', 'Statistics')
@section('page_title', 'Reseller Statistics')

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

    .stat-label {
        font-size: 12px;
        font-weight: 600;
        color: var(--color-muted);
        margin-bottom: 8px;
    }

    .stat-value {
        font-size: 26px;
        font-weight: 800;
        color: var(--color-ink);
    }

    .toolbar {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 12px;
        margin-bottom: 18px;
    }

    .section-heading {
        font-size: 16px;
        font-weight: 800;
        color: var(--color-ink);
    }

    .btn-primary {
        height: 40px;
        padding: 0 16px;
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
        gap: 7px;
    }

    .btn-primary:hover {
        background-color: var(--color-primary-hover);
    }

    .btn-secondary {
        height: 40px;
        padding: 0 14px;
        border: 1px solid var(--color-hairline);
        border-radius: 10px;
        background-color: var(--color-surface);
        color: var(--color-ink);
        font-family: 'Inter', sans-serif;
        font-size: 13px;
        font-weight: 600;
        cursor: pointer;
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

    .badge {
        display: inline-flex;
        align-items: center;
        padding: 3px 9px;
        border-radius: 999px;
        font-size: 11px;
        font-weight: 700;
    }

    .badge-active {
        background-color: rgba(0, 178, 75, 0.16);
        color: #4ade80;
    }

    .badge-inactive {
        background-color: rgba(239, 68, 68, 0.16);
        color: #fca5a5;
    }

    /* Modal */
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
</style>
@endpush

@section('content')
    @if (session('status'))
        <div class="alert-success">{{ session('status') }}</div>
    @endif

    @if ($errors->any())
        <div class="alert-error">{{ $errors->first() }}</div>
    @endif

    <div class="stats-grid">
        <div class="stat-card">
            <div class="stat-label">Total Resellers</div>
            <div class="stat-value">{{ $resellers->count() }}</div>
        </div>
        <div class="stat-card">
            <div class="stat-label">Total Assigned Coupons</div>
            <div class="stat-value" style="color: var(--color-secondary);">{{ $resellers->sum('total_coupons_count') }}</div>
        </div>
        <div class="stat-card">
            <div class="stat-label">Used Coupons</div>
            <div class="stat-value" style="color: var(--color-primary);">{{ $resellers->sum('used_coupons_count') }}</div>
        </div>
        <div class="stat-card">
            <div class="stat-label">Unused Coupons</div>
            <div class="stat-value">{{ $resellers->sum('unused_coupons_count') }}</div>
        </div>
    </div>

    <div class="panel-card">
        <div class="toolbar">
            <h2 class="section-heading">Resellers Overview</h2>
            <button type="button" class="btn-primary" id="openAddResellerModal">
                <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round">
                    <path d="M5 12h14" />
                    <path d="M12 5v14" />
                </svg>
                <span>Add Reseller</span>
            </button>
        </div>

        <div class="table-wrap">
            <table class="data-table">
                <thead>
                    <tr>
                        <th>Reseller</th>
                        <th>Phone</th>
                        <th>Assigned Coupons</th>
                        <th>Used</th>
                        <th>Unused</th>
                        <th>Status</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($resellers as $reseller)
                        <tr>
                            <td>
                                <div style="font-weight: 700;">{{ $reseller->name }}</div>
                                <div style="font-size: 12px; color: var(--color-muted);">{{ $reseller->email }}</div>
                            </td>
                            <td style="color: var(--color-muted);">{{ $reseller->phone ?: '—' }}</td>
                            <td style="font-weight: 700;">{{ $reseller->total_coupons_count }}</td>
                            <td style="font-weight: 700; color: var(--color-primary);">{{ $reseller->used_coupons_count }}</td>
                            <td style="font-weight: 700; color: var(--color-secondary);">{{ $reseller->unused_coupons_count }}</td>
                            <td>
                                <span class="badge {{ $reseller->is_active ? 'badge-active' : 'badge-inactive' }}">
                                    {{ $reseller->is_active ? 'Active' : 'Inactive' }}
                                </span>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" style="text-align: center; color: var(--color-muted); padding: 28px;">
                                No resellers found.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <!-- Add Reseller Modal -->
    <div class="modal-backdrop" id="resellerModal">
        <div class="modal-card">
            <div class="modal-header">
                <h3 class="modal-title">Add Reseller</h3>
                <button type="button" class="modal-close" id="closeResellerModal">&times;</button>
            </div>

            <form action="{{ route('admin.users.store') }}" method="POST">
                @csrf
                <input type="hidden" name="role" value="reseller">
                <input type="hidden" name="is_active" value="1">

                <div class="form-group">
                    <label for="reseller_name" class="form-label">Full Name</label>
                    <input type="text" id="reseller_name" name="name" class="form-input" required>
                </div>

                <div class="form-group">
                    <label for="reseller_email" class="form-label">Email Address</label>
                    <input type="email" id="reseller_email" name="email" class="form-input" required>
                </div>

                <div class="form-group">
                    <label for="reseller_phone" class="form-label">Phone Number</label>
                    <input type="text" id="reseller_phone" name="phone" class="form-input" placeholder="01712345678" maxlength="11" minlength="11" pattern="\d{11}" inputmode="numeric" oninput="this.value=this.value.replace(/\D/g,'').slice(0,11)">
                </div>

                <div class="form-group">
                    <label for="reseller_password" class="form-label">Password</label>
                    <input type="password" id="reseller_password" name="password" class="form-input" placeholder="Minimum 8 characters" required>
                </div>

                <div class="modal-footer">
                    <button type="button" class="btn-secondary" id="cancelResellerModal">Cancel</button>
                    <button type="submit" class="btn-primary">Create Reseller</button>
                </div>
            </form>
        </div>
    </div>

    <script>
        (function () {
            const modal = document.getElementById('resellerModal');
            const openBtn = document.getElementById('openAddResellerModal');
            const closeBtn = document.getElementById('closeResellerModal');
            const cancelBtn = document.getElementById('cancelResellerModal');

            if (openBtn && modal) {
                openBtn.addEventListener('click', function () {
                    modal.classList.add('open');
                });
            }

            [closeBtn, cancelBtn].forEach(function (btn) {
                if (btn && modal) {
                    btn.addEventListener('click', function () {
                        modal.classList.remove('open');
                    });
                }
            });
        })();
    </script>
@endsection
