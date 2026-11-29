<?php

namespace App\Http\Controllers;

use App\Models\Setting;
use App\Services\SmsService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;
use Illuminate\View\View;

class SettingController extends Controller
{
    /**
     * Display the General Settings page.
     */
    public function editGeneral(): View
    {
        $settings = [
            'notify_order_created_email' => (bool) Setting::getValue('notify_order_created_email', true),
            'notify_order_created_sms' => (bool) Setting::getValue('notify_order_created_sms', true),
            'notify_reseller_created_email' => (bool) Setting::getValue('notify_reseller_created_email', true),
            'notify_reseller_created_sms' => (bool) Setting::getValue('notify_reseller_created_sms', true),
            'site_email' => Setting::getValue('site_email', 'bd@primevideo.cards'),
            'site_phone' => Setting::getValue('site_phone', '+880 1748-123456'),
            'site_powered_by' => Setting::getValue('site_powered_by', 'Freelancer Digital Experts Team operate in Bangladesh'),
            'site_copyright' => Setting::getValue('site_copyright', '© 2026 Amazon Primevideo.com All rights reserved.'),
        ];

        return view('admin.settings.general', compact('settings'));
    }

    /**
     * Update the General Settings.
     */
    public function updateGeneral(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'site_email' => ['required', 'email', 'max:255'],
            'site_phone' => ['required', 'string', 'max:40'],
            'site_powered_by' => ['required', 'string', 'max:255'],
            'site_copyright' => ['required', 'string', 'max:255'],
        ]);

        Setting::setValue('notify_order_created_email', $request->boolean('notify_order_created_email') ? '1' : '0');
        Setting::setValue('notify_order_created_sms', $request->boolean('notify_order_created_sms') ? '1' : '0');
        Setting::setValue('notify_reseller_created_email', $request->boolean('notify_reseller_created_email') ? '1' : '0');
        Setting::setValue('notify_reseller_created_sms', $request->boolean('notify_reseller_created_sms') ? '1' : '0');

        Setting::setValue('site_email', $validated['site_email']);
        Setting::setValue('site_phone', $validated['site_phone']);
        Setting::setValue('site_powered_by', $validated['site_powered_by']);
        Setting::setValue('site_copyright', $validated['site_copyright']);

        return back()->with('status', 'General settings updated successfully.');
    }

    /**
     * Display the SMTP / Email settings page.
     */
    public function editEmail(): View
    {
        $settings = [
            'mail_mailer' => Setting::getValue('mail_mailer', config('mail.default')),
            'mail_host' => Setting::getValue('mail_host', config('mail.mailers.smtp.host')),
            'mail_port' => Setting::getValue('mail_port', config('mail.mailers.smtp.port')),
            'mail_username' => Setting::getValue('mail_username', config('mail.mailers.smtp.username')),
            'mail_password' => Setting::getValue('mail_password', config('mail.mailers.smtp.password')),
            'mail_encryption' => Setting::getValue('mail_encryption', config('mail.mailers.smtp.scheme')),
            'mail_from_address' => Setting::getValue('mail_from_address', config('mail.from.address')),
            'mail_from_name' => Setting::getValue('mail_from_name', config('mail.from.name')),
        ];

        return view('admin.settings.email', compact('settings'));
    }

    /**
     * Update the SMTP / Email settings.
     */
    public function updateEmail(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'mail_mailer' => ['required', 'string', 'in:smtp,log,sendmail'],
            'mail_host' => ['nullable', 'string', 'max:255'],
            'mail_port' => ['nullable', 'integer', 'min:1', 'max:65535'],
            'mail_username' => ['nullable', 'string', 'max:255'],
            'mail_password' => ['nullable', 'string', 'max:255'],
            'mail_encryption' => ['nullable', 'string', 'in:tls,ssl,'],
            'mail_from_address' => ['required', 'email', 'max:255'],
            'mail_from_name' => ['required', 'string', 'max:255'],
        ]);

        foreach ($validated as $key => $value) {
            if ($key === 'mail_password' && ($value === null || $value === '')) {
                continue;
            }
            Setting::setValue($key, $value);
        }

        return back()->with('status', 'SMTP / Email settings updated successfully.');
    }

    /**
     * Send a test email to verify the SMTP configuration.
     */
    public function sendTestEmail(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'test_email' => ['required', 'email', 'max:255'],
        ]);

        try {
            Mail::raw('This is a test email from Gift Access to verify your SMTP configuration.', function ($message) use ($validated) {
                $message->to($validated['test_email'])
                    ->subject('SMTP Configuration Test — Gift Access');
            });

            return back()->with('status', "Test email sent successfully to {$validated['test_email']}.");
        } catch (\Throwable $e) {
            return back()->withErrors([
                'test_email' => 'Failed to send test email: ' . $e->getMessage(),
            ]);
        }
    }

    /**
     * Display the SMS gateway settings page.
     */
    public function editSms(): View
    {
        $settings = [
            'sms_provider' => Setting::getValue('sms_provider', 'gennet'),
            'sms_base_url' => Setting::getValue('sms_base_url', 'https://mobilesms.store'),
            'sms_api_token' => Setting::getValue('sms_api_token', ''),
            'sms_sid' => Setting::getValue('sms_sid', ''),
            'sms_enabled' => (bool) Setting::getValue('sms_enabled', false),
        ];

        return view('admin.settings.sms', compact('settings'));
    }

    /**
     * Update the SMS gateway settings.
     */
    public function updateSms(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'sms_provider' => ['required', 'string', 'in:gennet'],
            'sms_base_url' => ['required', 'url', 'max:255'],
            'sms_api_token' => ['nullable', 'string', 'max:255'],
            'sms_sid' => ['required', 'string', 'max:50'],
            'sms_enabled' => ['nullable', 'boolean'],
        ]);

        Setting::setValue('sms_provider', $validated['sms_provider']);
        Setting::setValue('sms_base_url', rtrim($validated['sms_base_url'], '/'));
        if (! empty($validated['sms_api_token'])) {
            Setting::setValue('sms_api_token', $validated['sms_api_token']);
        }
        Setting::setValue('sms_sid', $validated['sms_sid']);
        Setting::setValue('sms_enabled', $request->boolean('sms_enabled') ? '1' : '0');

        return back()->with('status', 'SMS gateway settings updated successfully.');
    }

    /**
     * Send a test SMS to verify the configured SMS gateway.
     */
    public function sendTestSms(Request $request, SmsService $smsService): RedirectResponse
    {
        $validated = $request->validate([
            'test_phone' => ['required', 'string', 'max:20'],
            'test_message' => ['required', 'string', 'max:500'],
        ]);

        $result = $smsService->send($validated['test_phone'], $validated['test_message']);

        if ($result['success']) {
            return back()->with('status', "Test SMS sent successfully to {$validated['test_phone']}.");
        }

        return back()->withErrors(['test_phone' => $result['message']]);
    }
}
