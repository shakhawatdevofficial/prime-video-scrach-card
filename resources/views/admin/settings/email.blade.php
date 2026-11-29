@extends('layouts.admin')

@section('title', 'Email Settings')
@section('page_title', 'SMTP / Email Settings')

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
        <h2 class="form-heading">SMTP Configuration</h2>
        <p class="form-sub">Configure outgoing email settings. All system emails will be sent using these credentials.</p>

        @if (session('status'))
            <div class="alert-success">{{ session('status') }}</div>
        @endif

        @if ($errors->any())
            <div class="alert-error">{{ $errors->first() }}</div>
        @endif

        <form action="{{ route('admin.settings.email.update') }}" method="POST">
            @csrf
            @method('PUT')

            <div class="form-grid">
                <div class="form-group">
                    <label for="mail_mailer" class="form-label">Mail Driver (MAIL_MAILER)</label>
                    <select id="mail_mailer" name="mail_mailer" class="form-input" required>
                        <option value="smtp" {{ old('mail_mailer', $settings['mail_mailer']) === 'smtp' ? 'selected' : '' }}>SMTP</option>
                        <option value="sendmail" {{ old('mail_mailer', $settings['mail_mailer']) === 'sendmail' ? 'selected' : '' }}>Sendmail</option>
                        <option value="log" {{ old('mail_mailer', $settings['mail_mailer']) === 'log' ? 'selected' : '' }}>Log (Testing)</option>
                    </select>
                </div>

                <div class="form-group">
                    <label for="mail_host" class="form-label">SMTP Host (MAIL_HOST)</label>
                    <input type="text" id="mail_host" name="mail_host" class="form-input" value="{{ old('mail_host', $settings['mail_host']) }}" placeholder="smtp.gmail.com">
                </div>

                <div class="form-group">
                    <label for="mail_port" class="form-label">SMTP Port (MAIL_PORT)</label>
                    <input type="number" id="mail_port" name="mail_port" class="form-input" value="{{ old('mail_port', $settings['mail_port']) }}" placeholder="587">
                </div>

                <div class="form-group">
                    <label for="mail_encryption" class="form-label">Encryption (MAIL_ENCRYPTION)</label>
                    <select id="mail_encryption" name="mail_encryption" class="form-input">
                        <option value="tls" {{ old('mail_encryption', $settings['mail_encryption']) === 'tls' ? 'selected' : '' }}>TLS</option>
                        <option value="ssl" {{ old('mail_encryption', $settings['mail_encryption']) === 'ssl' ? 'selected' : '' }}>SSL</option>
                        <option value="" {{ empty(old('mail_encryption', $settings['mail_encryption'])) ? 'selected' : '' }}>None</option>
                    </select>
                </div>

                <div class="form-group">
                    <label for="mail_username" class="form-label">SMTP Username (MAIL_USERNAME)</label>
                    <input type="text" id="mail_username" name="mail_username" class="form-input" value="{{ old('mail_username', $settings['mail_username']) }}" placeholder="your-email@gmail.com">
                </div>

                <div class="form-group">
                    <label for="mail_password" class="form-label">SMTP Password (MAIL_PASSWORD)</label>
                    <input type="password" id="mail_password" name="mail_password" class="form-input" value="{{ old('mail_password', $settings['mail_password']) }}" placeholder="App password or SMTP secret">
                </div>

                <div class="form-group">
                    <label for="mail_from_address" class="form-label">From Address (MAIL_FROM_ADDRESS)</label>
                    <input type="email" id="mail_from_address" name="mail_from_address" class="form-input" value="{{ old('mail_from_address', $settings['mail_from_address']) }}" placeholder="noreply@primevideo.cards" required>
                </div>

                <div class="form-group">
                    <label for="mail_from_name" class="form-label">From Name (MAIL_FROM_NAME)</label>
                    <input type="text" id="mail_from_name" name="mail_from_name" class="form-input" value="{{ old('mail_from_name', $settings['mail_from_name']) }}" placeholder="Gift Access" required>
                </div>
            </div>

            <button type="submit" class="btn-save">Save Email Settings</button>
        </form>
    </div>
@endsection
