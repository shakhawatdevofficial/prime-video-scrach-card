<?php

namespace App\Jobs;

use App\Models\User;
use App\Services\SmsService;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Queue\Queueable;
use Illuminate\Support\Facades\Mail;

class SendResellerCredentialsJob implements ShouldQueue
{
    use Queueable;

    /**
     * Create a new job instance.
     */
    public function __construct(
        public User $user,
        public string $plainPassword,
        public bool $sendEmail = false,
        public bool $sendSms = false,
    ) {}

    /**
     * Execute the job.
     */
    public function handle(SmsService $smsService): void
    {
        $loginUrl = url('/login');
        $body = "Hello {$this->user->name}, your Gift Access account has been created.\nLogin URL: {$loginUrl}\nEmail: {$this->user->email}\nPassword: {$this->plainPassword}";

        if ($this->sendEmail && $this->user->email) {
            Mail::raw($body, function ($message) {
                $message->to($this->user->email)
                    ->subject('Your Gift Access Account Credentials');
            });
        }

        if ($this->sendSms && $this->user->phone) {
            $smsService->send($this->user->phone, $body);
        }
    }
}
