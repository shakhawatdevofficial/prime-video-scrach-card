@extends('layouts.admin')

@section('title', 'Users')
@section('page_title', 'Users Management')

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
        transition: background-color 0.15s ease;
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

    .badge {
        display: inline-flex;
        align-items: center;
        padding: 3px 9px;
        border-radius: 999px;
        font-size: 11px;
        font-weight: 700;
        text-transform: capitalize;
    }

    .badge-admin {
        background-color: rgba(0, 117, 255, 0.16);
        color: #60a5fa;
    }

    .badge-reseller {
        background-color: rgba(154, 161, 177, 0.14);
        color: var(--color-ink);
    }

    .badge-active {
        background-color: rgba(0, 178, 75, 0.16);
        color: #4ade80;
    }

    .badge-inactive {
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
    }

    .btn-danger:hover {
        background-color: #ef4444;
    }

    .checkbox-row {
        display: inline-flex;
        align-items: center;
        gap: 8px;
        font-size: 13px;
        font-weight: 600;
        cursor: pointer;
    }

    .checkbox-row input {
        width: 16px;
        height: 16px;
        accent-color: var(--color-primary);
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
            <form action="{{ route('admin.users.index') }}" method="GET" class="search-form">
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
                        placeholder="Search name, email or phone..."
                    >
                </div>

                <select name="role" class="filter-select" onchange="this.form.submit()">
                    <option value="">All Roles</option>
                    <option value="admin" {{ $role === 'admin' ? 'selected' : '' }}>Admin</option>
                    <option value="reseller" {{ $role === 'reseller' ? 'selected' : '' }}>Reseller</option>
                </select>

                <button type="submit" class="btn-secondary">Search</button>

                @if ($search !== '' || $role !== '')
                    <a href="{{ route('admin.users.index') }}" class="btn-secondary">Reset</a>
                @endif
            </form>

            <div style="display: flex; flex-wrap: wrap; gap: 10px; align-items: center;">
                <a href="{{ route('admin.users.export', request()->only(['search', 'role'])) }}" class="btn-secondary">
                    Export CSV
                </a>

                <button type="button" class="btn-primary" id="openAddModal">
                    <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M5 12h14" />
                        <path d="M12 5v14" />
                    </svg>
                    <span>Add User</span>
                </button>
            </div>
        </div>

        <div class="table-wrap">
            <table class="data-table">
                <thead>
                    <tr>
                        <th>Name</th>
                        <th>Email</th>
                        <th>Phone</th>
                        <th>Role</th>
                        <th>Status</th>
                        <th style="text-align: right;">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($users as $user)
                        <tr>
                            <td style="font-weight: 700;">{{ $user->name }}</td>
                            <td style="color: var(--color-muted);">{{ $user->email }}</td>
                            <td style="color: var(--color-muted);">{{ $user->phone ?: '—' }}</td>
                            <td>
                                <span class="badge {{ $user->role === 'admin' ? 'badge-admin' : 'badge-reseller' }}">
                                    {{ $user->role }}
                                </span>
                            </td>
                            <td>
                                <span class="badge {{ $user->is_active ? 'badge-active' : 'badge-inactive' }}">
                                    {{ $user->is_active ? 'Active' : 'Inactive' }}
                                </span>
                            </td>
                            <td style="text-align: right;">
                                <div class="action-group">
                                    <button
                                        type="button"
                                        class="btn-icon edit-user-btn"
                                        data-id="{{ $user->id }}"
                                        data-name="{{ $user->name }}"
                                        data-email="{{ $user->email }}"
                                        data-phone="{{ $user->phone }}"
                                        data-role="{{ $user->role }}"
                                        data-active="{{ $user->is_active ? '1' : '0' }}"
                                    >
                                        Edit
                                    </button>
                                    @if (auth()->id() !== $user->id)
                                        <button
                                            type="button"
                                            class="btn-icon danger delete-user-btn"
                                            data-id="{{ $user->id }}"
                                            data-name="{{ $user->name }}"
                                        >
                                            Delete
                                        </button>
                                    @endif
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" style="text-align: center; color: var(--color-muted); padding: 28px;">
                                No users found.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if ($users->hasPages())
            <div class="pagination-bar">
                <span>Showing {{ $users->firstItem() }}–{{ $users->lastItem() }} of {{ $users->total() }}</span>
                <div class="pagination-links">
                    <a href="{{ $users->previousPageUrl() ?? '#' }}" class="page-btn {{ $users->onFirstPage() ? 'disabled' : '' }}">Prev</a>
                    <a href="{{ $users->nextPageUrl() ?? '#' }}" class="page-btn {{ $users->hasMorePages() ? '' : 'disabled' }}">Next</a>
                </div>
            </div>
        @endif
    </div>

    <!-- Add / Edit User Modal -->
    <div class="modal-backdrop" id="userModal">
        <div class="modal-card">
            <div class="modal-header">
                <h3 class="modal-title" id="userModalTitle">Add User</h3>
                <button type="button" class="modal-close" data-close="userModal">&times;</button>
            </div>

            <form id="userForm" action="{{ route('admin.users.store') }}" method="POST">
                @csrf
                <input type="hidden" name="_method" id="userFormMethod" value="POST">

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
                    <input type="text" id="modal_phone" name="phone" class="form-input" placeholder="01712345678" maxlength="11" minlength="11" pattern="\d{11}" inputmode="numeric" oninput="this.value=this.value.replace(/\D/g,'').slice(0,11)">
                </div>

                <div class="form-group">
                    <label for="modal_role" class="form-label">Role</label>
                    <select id="modal_role" name="role" class="form-input" required>
                        <option value="reseller">Reseller</option>
                        <option value="admin">Admin</option>
                    </select>
                </div>

                <div class="form-group">
                    <label for="modal_password" class="form-label" id="modalPasswordLabel">Password</label>
                    <input type="password" id="modal_password" name="password" class="form-input" placeholder="Minimum 8 characters">
                </div>

                <div class="form-group">
                    <label class="checkbox-row">
                        <input type="checkbox" id="modal_active" name="is_active" value="1" checked>
                        <span>Active Account</span>
                    </label>
                </div>

                <div class="modal-footer">
                    <button type="button" class="btn-secondary" data-close="userModal">Cancel</button>
                    <button type="submit" class="btn-primary" id="userModalSubmit">Save User</button>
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
                Are you sure you want to delete <strong id="deleteUserName" style="color: var(--color-ink);"></strong>? This action cannot be undone.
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

    <script>
        (function () {
            const userModal = document.getElementById('userModal');
            const deleteModal = document.getElementById('deleteModal');
            const userForm = document.getElementById('userForm');
            const userFormMethod = document.getElementById('userFormMethod');
            const userModalTitle = document.getElementById('userModalTitle');
            const modalPassword = document.getElementById('modal_password');
            const modalPasswordLabel = document.getElementById('modalPasswordLabel');

            const storeUrl = @json(route('admin.users.store'));
            const baseUrl = @json(url('/admin/users'));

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

            document.getElementById('openAddModal').addEventListener('click', function () {
                userModalTitle.textContent = 'Add User';
                userForm.action = storeUrl;
                userFormMethod.value = 'POST';
                userForm.reset();
                document.getElementById('modal_active').checked = true;
                modalPassword.required = true;
                modalPasswordLabel.textContent = 'Password';
                modalPassword.placeholder = 'Minimum 8 characters';
                openModal(userModal);
            });

            document.querySelectorAll('.edit-user-btn').forEach(function (btn) {
                btn.addEventListener('click', function () {
                    const id = this.dataset.id;
                    userModalTitle.textContent = 'Edit User';
                    userForm.action = baseUrl + '/' + id;
                    userFormMethod.value = 'PUT';

                    document.getElementById('modal_name').value = this.dataset.name || '';
                    document.getElementById('modal_email').value = this.dataset.email || '';
                    document.getElementById('modal_phone').value = this.dataset.phone || '';
                    document.getElementById('modal_role').value = this.dataset.role || 'reseller';
                    document.getElementById('modal_active').checked = this.dataset.active === '1';

                    modalPassword.value = '';
                    modalPassword.required = false;
                    modalPasswordLabel.textContent = 'New Password (optional)';
                    modalPassword.placeholder = 'Leave blank to keep current';
                    openModal(userModal);
                });
            });

            document.querySelectorAll('.delete-user-btn').forEach(function (btn) {
                btn.addEventListener('click', function () {
                    const id = this.dataset.id;
                    const name = this.dataset.name;
                    document.getElementById('deleteUserName').textContent = name;
                    document.getElementById('deleteForm').action = baseUrl + '/' + id;
                    openModal(deleteModal);
                });
            });
        })();
    </script>
@endsection
