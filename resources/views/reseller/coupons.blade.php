@extends('layouts.reseller')

@section('title', 'My Coupons')
@section('page_title', 'My Assigned Coupons')

@push('styles')
<style>
    .toolbar { display: flex; flex-wrap: wrap; gap: 10px; margin-bottom: 18px; }
    .search-input {
        height: 40px;
        padding: 0 14px;
        border-radius: 10px;
        background-color: var(--color-surface);
        border: 1px solid var(--color-hairline);
        color: var(--color-ink);
        font-size: 13px;
        outline: none;
        min-width: 220px;
    }
    .btn-secondary {
        height: 40px;
        padding: 0 14px;
        border: 1px solid var(--color-hairline);
        border-radius: 10px;
        background-color: var(--color-surface);
        color: var(--color-ink);
        font-size: 13px;
        font-weight: 600;
        cursor: pointer;
        text-decoration: none;
        display: inline-flex;
        align-items: center;
    }
    .data-table { width: 100%; border-collapse: collapse; text-align: left; }
    .data-table th { font-size: 11px; font-weight: 700; text-transform: uppercase; color: var(--color-muted); padding: 12px 14px; border-bottom: 1px solid var(--color-hairline); }
    .data-table td { padding: 13px 14px; font-size: 13px; border-bottom: 1px solid var(--color-hairline); }
    .data-table tbody tr:last-child td { border-bottom: none; }
    .badge { display: inline-flex; padding: 3px 9px; border-radius: 999px; font-size: 11px; font-weight: 700; text-transform: capitalize; }
    .badge-active { background-color: rgba(139, 92, 246, 0.16); color: #c4b5fd; }
    .badge-used { background-color: rgba(0, 178, 75, 0.16); color: #4ade80; }
    .badge-inactive { background-color: rgba(239, 68, 68, 0.16); color: #fca5a5; }
    .badge-expired { background-color: rgba(245, 158, 11, 0.16); color: #fbbf24; }
    .pagination-bar { margin-top: 16px; display: flex; align-items: center; justify-content: space-between; font-size: 12px; color: var(--color-muted); }
    .pagination-links { display: flex; gap: 8px; }
    .page-btn { padding: 6px 12px; border-radius: 8px; background-color: var(--color-surface); border: 1px solid var(--color-hairline); color: var(--color-ink); text-decoration: none; font-weight: 600; }
    .page-btn.disabled { opacity: 0.45; pointer-events: none; }
    .copy-wrap { position: relative; display: inline-flex; align-items: center; }
    .copy-icon-btn {
        width: 26px; height: 26px; border-radius: 6px;
        border: 1px solid var(--color-hairline); background-color: var(--color-surface);
        color: var(--color-muted); display: inline-flex; align-items: center; justify-content: center;
        cursor: pointer; transition: color 0.15s ease, background-color 0.15s ease;
    }
    .copy-icon-btn:hover { color: var(--color-ink); background-color: #383b42; }
    .copy-tooltip {
        position: absolute; bottom: calc(100% + 6px); left: 50%;
        transform: translateX(-50%) translateY(4px);
        background-color: var(--color-primary); color: var(--color-on-primary);
        font-size: 10px; font-weight: 700; padding: 3px 7px; border-radius: 6px;
        white-space: nowrap; opacity: 0; pointer-events: none;
        transition: opacity 0.15s ease, transform 0.15s ease; z-index: 20;
    }
    .copy-tooltip.show { opacity: 1; transform: translateX(-50%) translateY(0); }
</style>
@endpush

@section('content')
    <div class="panel-card">
        <form action="{{ route('reseller.coupons') }}" method="GET" class="toolbar">
            <input type="text" name="search" value="{{ $search }}" class="search-input" placeholder="Search 11-digit code...">
            <select name="status" class="search-input" style="min-width: 140px;" onchange="this.form.submit()">
                <option value="">All Status</option>
                <option value="active" {{ $status === 'active' ? 'selected' : '' }}>Active</option>
                <option value="used" {{ $status === 'used' ? 'selected' : '' }}>Used</option>
                <option value="inactive" {{ $status === 'inactive' ? 'selected' : '' }}>Inactive</option>
                <option value="expired" {{ $status === 'expired' ? 'selected' : '' }}>Expired</option>
            </select>
            <button type="submit" class="btn-secondary">Search</button>
            @if ($search !== '' || $status !== '')
                <a href="{{ route('reseller.coupons') }}" class="btn-secondary">Reset</a>
            @endif
        </form>

        <div style="overflow-x: auto;">
            <table class="data-table">
                <thead>
                    <tr>
                        <th>Coupon Code</th>
                        <th>Expiry Date</th>
                        <th>Status</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($coupons as $coupon)
                        <tr>
                            <td>
                                <div style="display: inline-flex; align-items: center; gap: 8px;">
                                    <span style="font-family: monospace; font-size: 14px; font-weight: 700;">{{ $coupon->code }}</span>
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
                            <td style="color: var(--color-muted);">{{ $coupon->expires_at?->format('Y-m-d') ?? '—' }}</td>
                            <td><span class="badge badge-{{ $coupon->status }}">{{ $coupon->status }}</span></td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="3" style="text-align: center; color: var(--color-muted); padding: 24px;">No coupons assigned yet.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if ($coupons->hasPages())
            <div class="pagination-bar">
                <span>Showing {{ $coupons->count() }} item(s) on this page</span>
                <div class="pagination-links">
                    <a href="{{ $coupons->previousPageUrl() ?? '#' }}" class="page-btn {{ $coupons->onFirstPage() ? 'disabled' : '' }}">Prev</a>
                    <a href="{{ $coupons->nextPageUrl() ?? '#' }}" class="page-btn {{ $coupons->hasMorePages() ? '' : 'disabled' }}">Next</a>
                </div>
            </div>
        @endif
    </div>

    <script>
        (function () {
            document.querySelectorAll('.copy-coupon-btn').forEach(function (btn) {
                btn.addEventListener('click', function () {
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
        })();
    </script>
@endsection
