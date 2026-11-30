@extends('layouts.admin')

@section('title', 'General Settings')
@section('page_title', 'General Settings')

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

    .group-title {
        font-size: 12px;
        font-weight: 700;
        text-transform: uppercase;
        letter-spacing: 0.08em;
        color: var(--color-muted);
        margin: 20px 0 10px;
    }

    .switch-row {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 16px;
        padding: 14px 16px;
        border-radius: 12px;
        background-color: var(--color-surface);
        border: 1px solid var(--color-hairline);
        margin-bottom: 10px;
    }

    .switch-title {
        font-size: 14px;
        font-weight: 700;
        color: var(--color-ink);
        margin-bottom: 2px;
    }

    .switch-desc {
        font-size: 12px;
        color: var(--color-muted);
    }

    .switch {
        position: relative;
        display: inline-block;
        width: 44px;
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
        transform: translateX(20px);
    }

    .btn-save {
        margin-top: 14px;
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
        <h2 class="form-heading">Notification Controls</h2>
        <p class="form-sub">Control automated Email and SMS notifications for new orders and reseller accounts.</p>

        @if (session('status'))
            <div class="alert-success">{{ session('status') }}</div>
        @endif

        <form action="{{ route('admin.settings.general.update') }}" method="POST" enctype="multipart/form-data">
            @csrf
            @method('PUT')

            <div class="group-title">Order Confirmation Notifications</div>

            <div class="switch-row">
                <div>
                    <div class="switch-title">Order Confirmation Email</div>
                    <div class="switch-desc">Send a confirmation email to the customer when a new order is created.</div>
                </div>
                <label class="switch">
                    <input type="checkbox" name="notify_order_created_email" value="1" {{ $settings['notify_order_created_email'] ? 'checked' : '' }}>
                    <span class="slider"></span>
                </label>
            </div>

            <div class="switch-row">
                <div>
                    <div class="switch-title">Order Confirmation SMS</div>
                    <div class="switch-desc">Send a confirmation SMS to the customer's phone when a new order is created.</div>
                </div>
                <label class="switch">
                    <input type="checkbox" name="notify_order_created_sms" value="1" {{ $settings['notify_order_created_sms'] ? 'checked' : '' }}>
                    <span class="slider"></span>
                </label>
            </div>

            <div class="group-title">Reseller Account Credentials</div>

            <div class="switch-row">
                <div>
                    <div class="switch-title">Send Credentials via Email</div>
                    <div class="switch-desc">Email login credentials to a newly created reseller/user.</div>
                </div>
                <label class="switch">
                    <input type="checkbox" name="notify_reseller_created_email" value="1" {{ $settings['notify_reseller_created_email'] ? 'checked' : '' }}>
                    <span class="slider"></span>
                </label>
            </div>

            <div class="switch-row">
                <div>
                    <div class="switch-title">Send Credentials via SMS</div>
                    <div class="switch-desc">Send login credentials via SMS to a newly created reseller/user.</div>
                </div>
                <label class="switch">
                    <input type="checkbox" name="notify_reseller_created_sms" value="1" {{ $settings['notify_reseller_created_sms'] ? 'checked' : '' }}>
                    <span class="slider"></span>
                </label>
            </div>

            <div class="group-title">Homepage Footer Information</div>

            <div style="margin-bottom: 14px;">
                <label for="site_email" style="display: block; font-size: 13px; font-weight: 600; margin-bottom: 6px;">Contact Email</label>
                <input type="email" id="site_email" name="site_email" value="{{ old('site_email', $settings['site_email']) }}" required style="width: 100%; height: 42px; padding: 0 14px; border-radius: 10px; background: var(--color-surface); border: 1px solid var(--color-hairline); color: var(--color-ink); font-size: 14px; outline: none;">
            </div>

            <div style="margin-bottom: 14px;">
                <label for="site_phone" style="display: block; font-size: 13px; font-weight: 600; margin-bottom: 6px;">Contact Phone</label>
                <input type="text" id="site_phone" name="site_phone" value="{{ old('site_phone', $settings['site_phone']) }}" required style="width: 100%; height: 42px; padding: 0 14px; border-radius: 10px; background: var(--color-surface); border: 1px solid var(--color-hairline); color: var(--color-ink); font-size: 14px; outline: none;">
            </div>

            <div style="margin-bottom: 14px;">
                <label for="site_powered_by" style="display: block; font-size: 13px; font-weight: 600; margin-bottom: 6px;">Powered By Text</label>
                <input type="text" id="site_powered_by" name="site_powered_by" value="{{ old('site_powered_by', $settings['site_powered_by']) }}" required style="width: 100%; height: 42px; padding: 0 14px; border-radius: 10px; background: var(--color-surface); border: 1px solid var(--color-hairline); color: var(--color-ink); font-size: 14px; outline: none;">
            </div>

            <div style="margin-bottom: 14px;">
                <label for="site_copyright" style="display: block; font-size: 13px; font-weight: 600; margin-bottom: 6px;">Copyright Text</label>
                <input type="text" id="site_copyright" name="site_copyright" value="{{ old('site_copyright', $settings['site_copyright']) }}" required style="width: 100%; height: 42px; padding: 0 14px; border-radius: 10px; background: var(--color-surface); border: 1px solid var(--color-hairline); color: var(--color-ink); font-size: 14px; outline: none;">
            </div>

            <div class="group-title">Branding &amp; SEO Settings</div>

            <div style="margin-bottom: 14px;">
                <label for="site_title" style="display: block; font-size: 13px; font-weight: 600; margin-bottom: 6px;">Website Title</label>
                <input type="text" id="site_title" name="site_title" value="{{ old('site_title', $settings['site_title']) }}" required style="width: 100%; height: 42px; padding: 0 14px; border-radius: 10px; background: var(--color-surface); border: 1px solid var(--color-hairline); color: var(--color-ink); font-size: 14px; outline: none;">
            </div>

            <div style="margin-bottom: 14px;">
                <label for="seo_description" style="display: block; font-size: 13px; font-weight: 600; margin-bottom: 6px;">SEO Meta Description</label>
                <textarea id="seo_description" name="seo_description" rows="2" style="width: 100%; padding: 10px 14px; border-radius: 10px; background: var(--color-surface); border: 1px solid var(--color-hairline); color: var(--color-ink); font-size: 13px; outline: none;">{{ old('seo_description', $settings['seo_description']) }}</textarea>
            </div>

            <div style="margin-bottom: 14px;">
                <label for="seo_keywords" style="display: block; font-size: 13px; font-weight: 600; margin-bottom: 6px;">SEO Meta Keywords</label>
                <input type="text" id="seo_keywords" name="seo_keywords" value="{{ old('seo_keywords', $settings['seo_keywords']) }}" placeholder="prime video, coupon, gift card" style="width: 100%; height: 42px; padding: 0 14px; border-radius: 10px; background: var(--color-surface); border: 1px solid var(--color-hairline); color: var(--color-ink); font-size: 14px; outline: none;">
            </div>

            <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(220px, 1fr)); gap: 14px; margin-bottom: 14px;">
                <div>
                    <label for="site_logo" style="display: block; font-size: 13px; font-weight: 600; margin-bottom: 6px;">Website Logo</label>
                    <input type="file" id="site_logo" name="site_logo" accept="image/*" style="width: 100%; font-size: 12px; color: var(--color-muted);">
                    @if (!empty($settings['site_logo']))
                        <img src="{{ asset($settings['site_logo']) }}" alt="Logo" style="margin-top: 8px; max-height: 36px; border-radius: 6px;">
                    @endif
                </div>
                <div>
                    <label for="site_favicon" style="display: block; font-size: 13px; font-weight: 600; margin-bottom: 6px;">Favicon</label>
                    <input type="file" id="site_favicon" name="site_favicon" accept="image/*,.ico" style="width: 100%; font-size: 12px; color: var(--color-muted);">
                    @if (!empty($settings['site_favicon']))
                        <img src="{{ asset($settings['site_favicon']) }}" alt="Favicon" style="margin-top: 8px; max-height: 28px; border-radius: 6px;">
                    @endif
                </div>
                <div>
                    <label for="invoice_logo" style="display: block; font-size: 13px; font-weight: 600; margin-bottom: 6px;">Invoice Logo</label>
                    <input type="file" id="invoice_logo" name="invoice_logo" accept="image/*" style="width: 100%; font-size: 12px; color: var(--color-muted);">
                    @if (!empty($settings['invoice_logo']))
                        <img src="{{ asset($settings['invoice_logo']) }}" alt="Invoice Logo" style="margin-top: 8px; max-height: 36px; border-radius: 6px;">
                    @endif
                </div>
            </div>

            <div style="margin-bottom: 14px;">
                <label for="site_url" style="display: block; font-size: 13px; font-weight: 600; margin-bottom: 6px;">Website URL (Shown on Invoice)</label>
                <input type="url" id="site_url" name="site_url" value="{{ old('site_url', $settings['site_url']) }}" placeholder="https://primevideo.cards" style="width: 100%; height: 42px; padding: 0 14px; border-radius: 10px; background: var(--color-surface); border: 1px solid var(--color-hairline); color: var(--color-ink); font-size: 14px; outline: none;">
            </div>

            <button type="submit" class="btn-save">Save General Settings</button>
        </form>
    </div>
@endsection
