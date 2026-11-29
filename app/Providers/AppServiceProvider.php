<?php

namespace App\Providers;

use App\Models\Setting;
use Illuminate\Auth\Notifications\ResetPassword;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        //
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        if (Schema::hasTable('settings')) {
            $mailSettings = Setting::where('key', 'like', 'mail_%')->pluck('value', 'key');

            if ($mailSettings->isNotEmpty()) {
                $encryption = $mailSettings->get('mail_encryption');
                $scheme = match ($encryption) {
                    'ssl', 'smtps' => 'smtps',
                    default => 'smtp',
                };

                config([
                    'mail.default' => $mailSettings->get('mail_mailer', config('mail.default')),
                    'mail.mailers.smtp.host' => $mailSettings->get('mail_host', config('mail.mailers.smtp.host')),
                    'mail.mailers.smtp.port' => $mailSettings->get('mail_port', config('mail.mailers.smtp.port')),
                    'mail.mailers.smtp.username' => $mailSettings->get('mail_username', config('mail.mailers.smtp.username')),
                    'mail.mailers.smtp.password' => $mailSettings->get('mail_password', config('mail.mailers.smtp.password')),
                    'mail.mailers.smtp.scheme' => $scheme,
                    'mail.from.address' => $mailSettings->get('mail_from_address', config('mail.from.address')),
                    'mail.from.name' => $mailSettings->get('mail_from_name', config('mail.from.name')),
                ]);
            }
        }

        ResetPassword::toMailUsing(function (object $notifiable, string $token) {
            $url = url(route('password.reset', [
                'token' => $token,
                'email' => $notifiable->getEmailForPasswordReset(),
            ], false));

            return (new MailMessage)
                ->subject('Reset Your Password — Gift Access')
                ->view('emails.reset-password', ['url' => $url]);
        });
    }
}
