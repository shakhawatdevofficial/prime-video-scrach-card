@extends('layouts.admin')

@section('title', 'SMS Settings')
@section('page_title', 'SMS Gateway Settings')

@push('styles')
<style>
    .settings-card {
        max-width: 680px;
    }

    .form-heading {
        font-size: 18px;
        font-weight: 800;
        margin-bottom: 6px;
    }

    .form-sub {
        font-size: 13px;
        color: var(--color-muted);
        margin-bottom: 22px;
    }

    .form-grid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(240px, 1fr));
        gap: 16px;
    }

    .form-group {
        margin-bottom: 16px;
    }

    .form-label {
        display: block;
        font-size: 13px;
        font-weight: 600;
        color: var(--color-ink);
        margin-bottom: 7px;
    }

    .form-input {
        width: 100%;
        height: 44px;
        padding: 0 14px;
        border-radius: 10px;
        background-color: var(--color-surface);
        border: 1px solid var(--color-hairline);
        color: var(--color-ink);
        font-family: 'Inter', sans-serif;
        font-size: 14px;
        font-weight: 500;
        outline: none;
    }

    .form-input:focus {
        border-color: var(--color-primary);
        box-shadow: 0 0 0 3px rgba(0, 178, 75, 0.16);
    }

    .checkbox-row {
        display: inline-flex;
        align-items: center;
        gap: 8px;
        font-size: 13px;
        font-weight: 600;
        cursor: pointer;
        margin-bottom: 18px;
    }

    .checkbox-row input {
        width: 16px;
        height: 16px;
        accent-color: var(--color-primary);
    }

    .btn-save {
        height: 42px;
        padding: 0 22px;
        border: none;
        border-radius: 10px;
        background-color: var(--color-primary);
        color: var(--color-on-primary);
        font-family: 'Inter', sans-serif;
        font-size: 13px;
        font-weight: 700;
        cursor: pointer;
    }

    .btn-save:hover {
        background-color: var(--color-primary-hover);
    }
</style>
@endpush

@section('content')
    <div class="panel-card settings-card">
        <h2 class="form-heading">SMS API Configuration</h2>
        <p class="form-sub">Configure your SMS gateway credentials. Built for GenNet Push SMS v3.0 and extensible for future providers.</p>

        @if (session('status'))
            <div class="alert-success">{{ session('status') }}</div>
        @endif

        @if ($errors->any())
            <div class="alert-error">{{ $errors->first() }}</div>
        @endif

        <form action="{{ route('admin.settings.sms.update') }}" method="POST">
            @csrf
            @method('PUT')

            <div class="form-grid">
                <div class="form-group">
                    <label for="sms_provider" class="form-label">SMS Provider</label>
                    <select id="sms_provider" name="sms_provider" class="form-input" required>
                        <option value="gennet" {{ old('sms_provider', $settings['sms_provider']) === 'gennet' ? 'selected' : '' }}>GenNet Push SMS (v3.0.0)</option>
                    </select>
                </div>

                <div class="form-group">
                    <label for="sms_base_url" class="form-label">API Base URL</label>
                    <input type="url" id="sms_base_url" name="sms_base_url" class="form-input" value="{{ old('sms_base_url', $settings['sms_base_url']) }}" placeholder="https://mobilesms.store" required>
                </div>

                <div class="form-group">
                    <label for="sms_sid" class="form-label">Sender ID (SID)</label>
                    <input type="text" id="sms_sid" name="sms_sid" class="form-input" value="{{ old('sms_sid', $settings['sms_sid']) }}" placeholder="Fdet team" required>
                </div>

                <div class="form-group">
                    <label for="sms_api_token" class="form-label">API Token (api_token)</label>
                    <input type="password" id="sms_api_token" name="sms_api_token" class="form-input" value="" placeholder="Leave blank to keep current token" autocomplete="new-password">
                </div>
            </div>

            <label class="checkbox-row">
                <input type="checkbox" name="sms_enabled" value="1" {{ old('sms_enabled', $settings['sms_enabled']) ? 'checked' : '' }}>
                <span>Enable SMS Gateway</span>
            </label>

            <div>
                <button type="submit" class="btn-save">Save SMS Settings</button>
            </div>
        </form>
    </div>

    <div class="panel-card settings-card" style="margin-top: 20px;">
        <h2 class="form-heading">Send Test SMS</h2>
        <p class="form-sub">Send a test SMS using your saved gateway credentials to verify connectivity.</p>

        <form id="testSmsForm" action="{{ route('admin.settings.sms.test') }}" method="POST">
            @csrf
            <div class="form-grid">
                <div class="form-group">
                    <label for="test_phone" class="form-label">Recipient Phone (MSISDN)</label>
                    <input type="text" id="test_phone" name="test_phone" class="form-input" value="{{ old('test_phone') }}" placeholder="88017XXXXXXXX" required>
                </div>
                <div class="form-group">
                    <label for="test_message" class="form-label">Test Message</label>
                    <input type="text" id="test_message" name="test_message" class="form-input" value="{{ old('test_message', 'Test SMS from Gift Access.') }}" required>
                </div>
            </div>
            <button type="submit" id="testSmsBtn" class="btn-save" style="background-color: var(--color-secondary);">Send Test SMS</button>
        </form>
    </div>

    <script>
        (function () {
            const form = document.getElementById('testSmsForm');
            const btn = document.getElementById('testSmsBtn');
            if (form && btn) {
                form.addEventListener('submit', function () {
                    btn.disabled = true;
                    btn.style.opacity = '0.65';
                    btn.style.cursor = 'not-allowed';
                    btn.textContent = 'Sending...';
                });
            }
        })();
    </script>
@endsection
